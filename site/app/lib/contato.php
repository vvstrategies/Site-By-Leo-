<?php
declare(strict_types=1);

/**
 * Formulário de contato (EN): CSRF por sessão, honeypot, limite por IP, validação,
 * gravação (MySQL ou fallback em storage/contato/mensagens.jsonl) e aviso por e-mail.
 */
const CONTATO_ASSUNTOS = ['Carpet cleaning', 'Upholstery cleaning', 'Couch or sectional cleaning', 'Area rug cleaning', 'Mattress cleaning', 'Pet stain and odor treatment', 'Something else'];

function contato_sessao(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
        session_name('bl_sess');
        session_start();
    }
}

function contato_csrf(): string
{
    contato_sessao();
    return $_SESSION['csrf_contato'] ??= bin2hex(random_bytes(32));
}

/** Limite simples: 5 envios por IP a cada 10 minutos. */
function contato_rate_ok(string $ip): bool
{
    $dir = ROOT . '/storage/contato';
    @mkdir($dir, 0775, true);
    $file = $dir . '/rate.json';
    $now = time();
    $data = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
    $key = hash('sha256', $ip);
    $hits = array_values(array_filter($data[$key] ?? [], fn ($t) => $t > $now - 600));
    if (count($hits) >= 5) {
        return false;
    }
    $hits[] = $now;
    $data[$key] = $hits;
    foreach ($data as $k => $v) {
        if (max($v) < $now - 600) {
            unset($data[$k]);
        }
    }
    file_put_contents($file, json_encode($data), LOCK_EX);
    return true;
}

/**
 * Processa o POST. Retorna ['ok' => bool, 'erros' => [campo => msg], 'dados' => [...]].
 */
function contato_processar(array $post): array
{
    contato_sessao();
    $d = [
        'nome' => trim((string) ($post['nome'] ?? '')),
        'email' => trim((string) ($post['email'] ?? '')),
        'telefone' => trim((string) ($post['telefone'] ?? '')),
        'assunto' => trim((string) ($post['assunto'] ?? '')),
        'mensagem' => trim((string) ($post['mensagem'] ?? '')),
        'consentimento' => !empty($post['consentimento']),
    ];
    $erros = [];

    if (!hash_equals($_SESSION['csrf_contato'] ?? '', (string) ($post['_csrf'] ?? ''))) {
        $erros['_form'] = 'Your session expired. Please refresh the page and send your message again.';
        return ['ok' => false, 'erros' => $erros, 'dados' => $d];
    }
    // Honeypot: robôs preenchem o campo escondido; fingimos sucesso.
    if (!empty($post['website'])) {
        return ['ok' => true, 'erros' => [], 'dados' => []];
    }
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (!contato_rate_ok($ip)) {
        $erros['_form'] = 'We received too many messages from this address. Please try again in a few minutes, or text or call Leo.';
        return ['ok' => false, 'erros' => $erros, 'dados' => $d];
    }

    if (mb_strlen($d['nome']) < 3 || mb_strlen($d['nome']) > 120) {
        $erros['nome'] = 'Please enter your full name.';
    }
    if ($d['email'] === '' && $d['telefone'] === '') {
        $erros['email'] = 'Please enter an email or a phone number so we can reach you.';
    }
    if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'This email address does not look valid.';
    }
    $digitos = preg_replace('/\D/', '', $d['telefone']);
    if ($d['telefone'] !== '' && (strlen($digitos) < 10 || strlen($digitos) > 11)) {
        $erros['telefone'] = 'Please enter a 10-digit US phone number, including the area code.';
    }
    if (!in_array($d['assunto'], CONTATO_ASSUNTOS, true)) {
        $erros['assunto'] = 'Please choose a topic.';
    }
    if (mb_strlen($d['mensagem']) < 10) {
        $erros['mensagem'] = 'Please write your message (at least 10 characters).';
    } elseif (mb_strlen($d['mensagem']) > 4000) {
        $erros['mensagem'] = 'Your message can be up to 4,000 characters.';
    }
    if (!$d['consentimento']) {
        $erros['consentimento'] = 'We need your permission to reply.';
    }
    if ($erros) {
        return ['ok' => false, 'erros' => $erros, 'dados' => $d];
    }

    $registro = [
        'nome' => $d['nome'],
        'email' => $d['email'] ?: null,
        'telefone' => $d['telefone'] ?: null,
        'assunto' => $d['assunto'],
        'mensagem' => $d['mensagem'],
        'consentiu' => 1,
        'ip_hash' => hash('sha256', $ip),
        'user_agent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
    ];
    require_once APP . '/db.php';
    $salvo = false;
    if ($pdo = db()) {
        try {
            $st = $pdo->prepare('INSERT INTO contact_messages (nome, email, telefone, assunto, mensagem, consentiu, ip_hash, user_agent) VALUES (:nome, :email, :telefone, :assunto, :mensagem, :consentiu, :ip_hash, :user_agent)');
            $salvo = $st->execute($registro);
        } catch (PDOException $e) {
            error_log('[bl] contact form: ' . $e->getMessage());
        }
    }
    if (!$salvo) {
        $dir = ROOT . '/storage/contato';
        @mkdir($dir, 0775, true);
        $salvo = (bool) file_put_contents($dir . '/mensagens.jsonl', json_encode($registro + ['created_at' => date('c')], JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);
    }
    if (!$salvo) {
        return ['ok' => false, 'erros' => ['_form' => 'We could not send your message right now. Please text or call Leo instead.'], 'dados' => $d];
    }

    global $env;
    if (!empty($env['MAIL_TO']) && ($env['APP_ENV'] ?? '') !== 'local') {
        $corpo = "New message from the website\n\nName: {$d['nome']}\nEmail: {$d['email']}\nPhone: {$d['telefone']}\nTopic: {$d['assunto']}\n\n{$d['mensagem']}\n";
        $headers = 'Content-Type: text/plain; charset=UTF-8' . "\r\n" . 'From: BY LEO website <no-reply@' . parse_url(SITE['url'], PHP_URL_HOST) . '>';
        if ($d['email'] !== '') {
            $headers .= "\r\nReply-To: " . str_replace(["\r", "\n"], '', $d['email']);
        }
        @mail($env['MAIL_TO'], '=?UTF-8?B?' . base64_encode('Website contact: ' . $d['assunto']) . '?=', $corpo, $headers);
    }
    unset($_SESSION['csrf_contato']);
    return ['ok' => true, 'erros' => [], 'dados' => []];
}
