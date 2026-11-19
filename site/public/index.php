<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$path = '/' . trim($path, '/');

/* URLs antigas (site Mint, variantes) → novas, com 301 (chave = caminho exato). */
const REDIRECTS = [
    '/index.php' => '/',
    '/home' => '/',
    '/carpetcleaningfl' => '/services/carpet-cleaning',
    '/upholsterycleaningfl' => '/services/upholstery-cleaning',
    '/couchcleaningfl' => '/services/couch-sectional-cleaning',
    '/rugcleaningfl' => '/services/area-rug-cleaning',
    '/mattresscleaningfl' => '/services/mattress-cleaning',
    '/about-us' => '/about',
    '/gallery' => '/',
    '/service' => '/services',
    '/areas' => '/service-areas',
    '/privacy' => '/privacy-policy',
    '/how-it-works' => '/how-we-work',
];
if (isset(REDIRECTS[$path])) {
    header('Location: ' . REDIRECTS[$path], true, 301);
    exit;
}

/* Rotas fixas: caminho → arquivo em app/pages (nomes internos em português, URLs em inglês) */
$routes = [
    '/' => 'home',
    '/services' => 'servicos',
    '/service-areas' => 'areas-atendidas',
    '/about' => 'sobre',
    '/how-we-work' => 'como-trabalhamos',
    '/contact' => 'contato',
    '/privacy-policy' => 'politica-de-privacidade',
];

/* robots.txt e sitemap.xml dinâmicos */
if ($path === '/robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo APP_NOINDEX
        ? "User-agent: *\nDisallow: /\n"
        : "User-agent: *\nAllow: /\n\nSitemap: " . SITE['url'] . "/sitemap.xml\n";
    exit;
}
if ($path === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach (rotas_site() as $u) {
        echo '  <url><loc>' . e(SITE['url'] . ($u === '/' ? '/' : $u)) . "</loc></url>\n";
    }
    echo "</urlset>\n";
    exit;
}
if (APP_NOINDEX) {
    header('X-Robots-Tag: noindex, nofollow');
}

/* Ferramenta LOCAL de ajuste dos cartões do "Why BY LEO": só responde para quem acessa da própria máquina. */
if ($path === '/ajustes/cards' && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    header('X-Robots-Tag: noindex, nofollow');
    require APP . '/pages/ajuste-cards.php';
    exit;
}

$params = [];
if (isset($routes[$path])) {
    $view = $routes[$path];
} elseif (preg_match('#^/services/([a-z0-9-]+)$#', $path, $m) && isset(data('servicos')[$m[1]])) {
    $view = 'servico';
    $params['slug'] = $m[1];
} elseif (preg_match('#^/carpet-cleaning-([a-z0-9-]+)$#', $path, $m) && isset(data('regioes')[$m[1]])) {
    $view = 'regiao';
    $params['slug'] = $m[1];
} else {
    $view = '404';
}

$file = APP . "/pages/$view.php";
if (!is_file($file)) {
    $view = '404';
    $file = APP . '/pages/404.php';
}
if ($view === '404') {
    http_response_code(404);
}
(static function (string $__file, array $params): void {
    extract($params, EXTR_SKIP);
    require $__file;
})($file, $params);
