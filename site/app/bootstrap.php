<?php
declare(strict_types=1);

// fuso de São Paulo (UTC-3)
date_default_timezone_set('America/Sao_Paulo');

define('ROOT', dirname(__DIR__));
define('APP', ROOT . '/app');
// pasta pública: "public" localmente; em hospedagens que exigem "public_html", o deploy a renomeia
define('PUB', is_dir(ROOT . '/public_html') ? ROOT . '/public_html' : ROOT . '/public');

$env = [];
if (is_file(ROOT . '/.env')) {
    $env = parse_ini_file(ROOT . '/.env', false, INI_SCANNER_RAW) ?: [];
    // .env.example tem comentários na mesma linha ("APP_NOINDEX=1   # ..."): corta o comentário
    $env = array_map(static fn ($v) => trim((string) preg_replace('/\s+#.*$/', '', (string) $v)), $env);
}

/**
 * Dados da empresa (fonte: _handoff/analise/cliente.md; perfil do Google + site antigo).
 * SÓ FATOS REAIS. Números permitidos: nota 5,0 no Google, 52 avaliações, desde 2020.
 */
define('SITE', [
    'name'        => 'PJ Higienização',
    'nome_google' => 'PJ Higienização - Limpeza e Impermeabilização de Estofados',
    'slogan'      => 'Limpeza e impermeabilização de estofados',
    // PENDENTE (cliente): domínio definitivo. Defina APP_URL no .env; o padrão abaixo é provisório.
    'url'         => rtrim((string) (($env['APP_URL'] ?? '') ?: (getenv('APP_URL') ?: 'https://www.pjhigienizacao.com.br')), '/'),
    'email'       => '',                              // a PJ não informou e-mail: o site usa WhatsApp e formulário
    'whatsapp'    => '5511994024408',
    'whatsapp_label' => '(11) 99402-4408',
    'telefone'    => '+55 11 99402-4408',
    'instagram'   => 'https://www.instagram.com/pjhigienizacaosp/',
    'instagram_label' => '@pjhigienizacaosp',
    'facebook'    => '',                              // não tem
    // controlador dos dados (páginas legais): MEI
    'razao_social' => '65.900.368 Paulo Jorge Freitas de Lima',
    'cnpj'        => '65.900.368/0001-51',
    'responsavel' => 'Paulo Jorge Freitas de Lima',
    'endereco'    => 'Rua Manaus, 139, Rochdale, Osasco-SP, CEP 06226-030',
    'endereco_partes' => [
        'rua' => 'Rua Manaus, 139',
        'bairro' => 'Rochdale',
        'cidade' => 'Osasco',
        'uf' => 'SP',
        'cep' => '06226-030',
    ],
    'geo'         => ['lat' => -23.5049361, 'lng' => -46.7781934],
    'horario'     => 'Segunda a sábado, das 8h às 19h', // pendência: o Google diz 24h; usar este (site antigo)
    'horario_schema' => ['dias' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], 'abre' => '08:00', 'fecha' => '19:00'],
    'desde'       => 2020,
    'nota_google' => '5,0',
    'total_avaliacoes' => 52,
    'area'        => 'Osasco e toda a Zona Oeste de São Paulo',
    'mensagem_wa' => 'Olá! Vim pelo site e gostaria de um orçamento.',
]);

/** Medição (GTM/GA4) pelo .env/ambiente. Vazio = desligado. */
$gtm = (string) (($env['GTM_ID'] ?? '') ?: (getenv('GTM_ID') ?: ''));
$ga4 = (string) (($env['GA4_ID'] ?? '') ?: (getenv('GA4_ID') ?: ''));
define('ANALYTICS', [
    'gtm' => preg_match('/^GTM-[A-Z0-9]+$/', $gtm) ? $gtm : '',
    'ga4' => preg_match('/^G-[A-Z0-9]+$/', $ga4) ? $ga4 : '',
]);

/** Homologação/desenvolvimento: nada é indexado (meta robots, X-Robots-Tag e robots.txt). */
define('APP_NOINDEX', (($env['APP_NOINDEX'] ?? '') ?: (getenv('APP_NOINDEX') ?: '')) === '1');

/**
 * Navegação principal (header e menu mobile): [rota, rótulo, chave $page].
 * A chave deve ser igual ao $page da página para marcar o item atual.
 */
const NAV = [
    ['/', 'Início', 'home'],
    ['/servicos', 'Serviços', 'servicos'],
    ['/areas-atendidas', 'Áreas atendidas', 'areas-atendidas'],
    ['/sobre', 'Sobre', 'sobre'],
    ['/como-trabalhamos', 'Como trabalhamos', 'como-trabalhamos'],
    ['/contato', 'Contato', 'contato'],
];

require APP . '/helpers.php';
require APP . '/rotas.php';

// Pré-carrega as avaliações para que as funções avaliacoes_*() existam em qualquer página (home e Fase 3).
data('avaliacoes');
