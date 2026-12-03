<?php
declare(strict_types=1);

// fuso de Orlando/FL (Eastern Time)
date_default_timezone_set('America/New_York');

define('ROOT', dirname(__DIR__));
define('APP', ROOT . '/app');
// pasta pública: "public" localmente; em hospedagens que exigem "public_html", o deploy a renomeia
define('PUB', is_dir(ROOT . '/public_html') ? ROOT . '/public_html' : ROOT . '/public');

/** Esquema + host do acesso atual (fallback do APP_URL quando não há .env). */
function url_do_acesso(): string
{
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
    if ($host === '' || !preg_match('/^[a-z0-9.-]+(:\d+)?$/i', $host)) {
        return 'http://localhost:8080';
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    return ($https ? 'https://' : 'http://') . $host;
}

$env = [];
if (is_file(ROOT . '/.env')) {
    $env = parse_ini_file(ROOT . '/.env', false, INI_SCANNER_RAW) ?: [];
    // .env.example tem comentários na mesma linha ("APP_NOINDEX=1   # ..."): corta o comentário
    $env = array_map(static fn ($v) => trim((string) preg_replace('/\s+#.*$/', '', (string) $v)), $env);
}

/**
 * Dados da empresa (fonte: cliente/FICHA.md). SÓ FATOS CONFIRMADOS.
 * Canais: SOMENTE SMS e ligação (só canais oficiais). Sem horário, endereço completo, nota, nº de
 * avaliações, anos de experiência, seguro, licença ou preço até o Leo confirmar (FICHA > pendências).
 */
define('SITE', [
    'name'        => 'BY LEO',
    'nome_completo' => 'BY LEO — Carpet & Upholstery Care',
    'slogan'      => 'Carpet & Upholstery Care',
    // PENDENTE (cliente): domínio definitivo. Defina APP_URL no .env; vazio = o domínio do próprio acesso
    // (prévia da Hostinger, localhost), e aí o site também fica noindex (ver APP_NOINDEX abaixo).
    'url'         => rtrim((string) (($env['APP_URL'] ?? '') ?: (getenv('APP_URL') ?: url_do_acesso())), '/'),
    'responsavel' => 'Leonardo Barros Guimaraes',
    'responsavel_curto' => 'Leo',
    // telefone único: ligação e SMS
    'telefone'    => '+14074738876',
    'telefone_label' => '(407) 473-8876',
    // e-mail legado da Mint; PENDENTE confirmar e-mail BY LEO. Só na página Contact.
    'email'       => 'carpetcleaning.mint@gmail.com',
    'instagram'   => '',                              // PENDENTE: perfis atuais da BY LEO
    'facebook'    => '',
    'area'        => 'Orlando, Kissimmee and Greater Orlando, FL',
    'cidade_base' => 'Kissimmee',   // cadastro do GBP (só cidade/estado/CEP; sem rua; ver FICHA)
    'cep'         => '34741',
    'estado'      => 'FL',
    'pais'        => 'US',
    // não confirmados: não publicar enquanto estiverem vazios
    'horario'     => '',
    'desde'       => null,
    'nota_google' => '',
    'total_avaliacoes' => 0,
    'mensagem_sms' => "Hi Leo! I found you on your website and I'd like a free quote.",
    'cta_sms'     => 'Text Leo for a Quote',
    'cta_tel'     => 'Call (407) 473-8876',
]);

/** Medição (GTM/GA4) pelo .env/ambiente. Vazio = desligado. */
$gtm = (string) (($env['GTM_ID'] ?? '') ?: (getenv('GTM_ID') ?: ''));
$ga4 = (string) (($env['GA4_ID'] ?? '') ?: (getenv('GA4_ID') ?: ''));
define('ANALYTICS', [
    'gtm' => preg_match('/^GTM-[A-Z0-9]+$/', $gtm) ? $gtm : '',
    'ga4' => preg_match('/^G-[A-Z0-9]+$/', $ga4) ? $ga4 : '',
]);

/** Homologação/desenvolvimento: nada é indexado (meta robots, X-Robots-Tag e robots.txt).
 *  Sem APP_URL configurado (prévia, domínio temporário) também não indexa, mesmo sem .env. */
$noindex = (string) (($env['APP_NOINDEX'] ?? '') ?: (getenv('APP_NOINDEX') ?: ''));
$temUrl = (($env['APP_URL'] ?? '') ?: (getenv('APP_URL') ?: '')) !== '';
define('APP_NOINDEX', $noindex === '1' || !$temUrl);

/**
 * Navegação principal (header e menu mobile): [rota, rótulo, chave $page].
 * A chave deve ser igual ao $page da página para marcar o item atual.
 * (Os arquivos de app/pages mantêm nomes internos em português; só as URLs são em inglês.)
 */
const NAV = [
    ['/', 'Home', 'home'],
    ['/services', 'Services', 'servicos'],
    ['/service-areas', 'Service Areas', 'areas-atendidas'],
    ['/about', 'About', 'sobre'],
    ['/how-we-work', 'How We Work', 'como-trabalhamos'],
    ['/contact', 'Contact', 'contato'],
];

require APP . '/helpers.php';
require APP . '/rotas.php';

// Pré-carrega as avaliações para que as funções avaliacoes_*() existam em qualquer página (home e Fase 3).
data('avaliacoes');
