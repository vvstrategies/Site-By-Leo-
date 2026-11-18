<?php
declare(strict_types=1);

/**
 * Formulário de contato: CSRF por sessão, honeypot, limite por IP, validação,
 * gravação (MySQL ou fallback em storage/contato/mensagens.jsonl) e aviso por e-mail.
 */
const CONTATO_ASSUNTOS = ['Orçamento de sofá', 'Higienização de colchão', 'Impermeabilização', 'Cadeiras e poltronas', 'Tapetes e carpetes', 'Persianas e cortinas', 'Atendimento a empresas', 'Outro assunto'];

function contato_sessao(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
        session_name('pj_sess');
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
        $erros['_form'] = 'Sua sessão expirou. Atualize a página e envie novamente.';
        return ['ok' => false, 'erros' => $erros, 'dados' => $d];
    }
    // Honeypot: robôs preenchem o campo escondido; fingimos sucesso.
    if (!empty($post['website'])) {
        return ['ok' => true, 'erros' => [], 'dados' => []];
    }
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (!contato_rate_ok($ip)) {
        $erros['_form'] = 'Recebemos muitas mensagens deste endereço. Tente de novo em alguns minutos ou fale pelo WhatsApp.';
        return ['ok' => false, 'erros' => $erros, 'dados' => $d];
    }

    if (mb_strlen($d['nome']) < 3 || mb_strlen($d['nome']) > 120) {
        $erros['nome'] = 'Informe seu nome completo.';
    }
    if ($d['email'] === '' && $d['telefone'] === '') {
        $erros['email'] = 'Informe um e-mail ou um telefone para retornarmos.';
    }
    if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Este e-mail não parece válido.';
    }
    $digitos = preg_replace('/\D/', '', $d['telefone']);
    if ($d['telefone'] !== '' && (strlen($digitos) < 10 || strlen($digitos) > 13)) {
        $erros['telefone'] = 'Informe o telefone com DDD.';
    }
    if (!in_array($d['assunto'], CONTATO_ASSUNTOS, true)) {
        $erros['assunto'] = 'Escolha um assunto.';
    }
    if (mb_strlen($d['mensagem']) < 10) {
        $erros['mensagem'] = 'Escreva sua mensagem (mínimo de 10 caracteres).';
    } elseif (mb_strlen($d['mensagem']) > 4000) {
        $erros['mensagem'] = 'A mensagem pode ter até 4.000 caracteres.';
    }
    if (!$d['consentimento']) {
        $erros['consentimento'] = 'Precisamos da sua autorização para responder.';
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
            error_log('[pj] contato: ' . $e->getMessage());
        }
    }
    if (!$salvo) {
        $dir = ROOT . '/storage/contato';
        @mkdir($dir, 0775, true);
        $salvo = (bool) file_put_contents($dir . '/mensagens.jsonl', json_encode($registro + ['created_at' => date('c')], JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);
    }
    if (!$salvo) {
        return ['ok' => false, 'erros' => ['_form' => 'Não foi possível enviar agora. Por favor, fale com a gente pelo WhatsApp.'], 'dados' => $d];
    }

    global $env;
    if (!empty($env['MAIL_TO']) && ($env['APP_ENV'] ?? '') !== 'local') {
        $corpo = "Nova mensagem pelo site\n\nNome: {$d['nome']}\nE-mail: {$d['email']}\nTelefone: {$d['telefone']}\nAssunto: {$d['assunto']}\n\n{$d['mensagem']}\n";
        $headers = 'Content-Type: text/plain; charset=UTF-8' . "\r\n" . 'From: Site PJ Higienização <no-reply@' . parse_url(SITE['url'], PHP_URL_HOST) . '>';
        if ($d['email'] !== '') {
            $headers .= "\r\nReply-To: " . str_replace(["\r", "\n"], '', $d['email']);
        }
        @mail($env['MAIL_TO'], '=?UTF-8?B?' . base64_encode('Contato pelo site: ' . $d['assunto']) . '?=', $corpo, $headers);
    }
    unset($_SESSION['csrf_contato']);
    return ['ok' => true, 'erros' => [], 'dados' => []];
}
