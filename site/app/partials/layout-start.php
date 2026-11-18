<?php
/**
 * Abre o documento. Variáveis: $page (slug da nav), $meta['title'|'description'|'image'|'canonical'|'type'|'noindex'],
 * $schema (array JSON-LD opcional), $bodyClass, $headerTema ('claro' = texto branco, padrão, para hero escura;
 * 'escuro' = texto preto, para página que abre com fundo claro).
 */
$meta = ($meta ?? []) + [
    'title' => SITE['name'],
    'description' => 'Carpet, upholstery, sectional, area rug and mattress cleaning at your home in Orlando, Kissimmee and Greater Orlando, FL. Text or call Leo for a free quote.',
    'image' => '/assets/img/og.jpg', // gerado por tools/og.mjs (Fase 5)
    'canonical' => strtok($_SERVER['REQUEST_URI'] ?? '/', '?'),
    'type' => 'website',
];
$fullTitle = $meta['title'] === SITE['name'] ? SITE['nome_completo'] . ' in Orlando, FL' : preg_replace('/\s*\|\s*' . preg_quote(SITE['name'], '/') . '\s*$/', '', $meta['title']) . ' | ' . SITE['name'];
$canonical = SITE['url'] . $meta['canonical'];
$noindex = !empty($meta['noindex']) || APP_NOINDEX;
?><!doctype html>
<html lang="en-US"<?= getenv('APP_VIDRO') === 'fosco' ? ' data-vidro="fosco"' : '' ?><?= ANALYTICS['gtm'] ? ' data-gtm="' . e(ANALYTICS['gtm']) . '"' : '' ?><?= ANALYTICS['ga4'] ? ' data-ga4="' . e(ANALYTICS['ga4']) . '"' : '' ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if ($noindex): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<meta property="og:type" content="<?= e($meta['type']) ?>">
<meta property="og:site_name" content="<?= e(SITE['name']) ?>">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(SITE['url'] . $meta['image']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="BY LEO, carpet and upholstery cleaning in Orlando, FL">
<meta name="twitter:title" content="<?= e($fullTitle) ?>">
<meta name="twitter:description" content="<?= e($meta['description']) ?>">
<meta name="twitter:image" content="<?= e(SITE['url'] . $meta['image']) ?>">
<meta name="theme-color" content="#000000">
<link rel="icon" href="<?= asset('favicon.ico') ?>" sizes="any">
<link rel="icon" type="image/svg+xml" href="<?= asset('favicon.svg') ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?= asset('favicon-32.png') ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= asset('favicon-192.png') ?>">
<link rel="apple-touch-icon" href="<?= asset('apple-touch-icon.png') ?>">
<link rel="preload" href="/assets/fonts/montserrat-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/playfair-display-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('assets/dist/app.css') ?>">
<script>
(function (d) {
  var h = d.documentElement; h.classList.add('js');
  /* veio de um clique no site: a página já abre coberta pela cortina preta */
  try { if (sessionStorage.getItem('bl-tr')) { h.classList.add('tr-entrada'); sessionStorage.removeItem('bl-tr'); } } catch (e) {}
  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    h.classList.add('anim');
    /* Garantia: se o JS de animação falhar, o conteúdo aparece em 3s. */
    setTimeout(function () { if (!window.__blReady) h.classList.remove('anim'); }, 3000);
  }
})(document);
</script>
<?php
/* Medição (herdado): o GTM/GA4 só existe se houver id no .env; quem recusa no aviso de
   cookies (bl_consent=v1.a0) não recebe o script e o Consent Mode fica negado. */
$recusou = ($_COOKIE['bl_consent'] ?? '') === 'v1.a0';
if ((ANALYTICS['gtm'] || ANALYTICS['ga4']) && !$recusou): ?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }
gtag('consent', 'default', { ad_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted', analytics_storage: 'granted' });
<?php if (ANALYTICS['gtm']): ?>
(function (w, d, s, l, i) { w[l] = w[l] || []; w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' }); var f = d.getElementsByTagName(s)[0], j = d.createElement(s); j.async = true; j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i; f.parentNode.insertBefore(j, f); })(window, document, 'script', 'dataLayer', <?= json_encode(ANALYTICS['gtm']) ?>);
<?php else: ?>
gtag('js', new Date()); gtag('config', <?= json_encode(ANALYTICS['ga4']) ?>);
<?php endif; ?>
</script>
<?php if (!ANALYTICS['gtm']): ?><script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(ANALYTICS['ga4']) ?>"></script>
<?php endif; ?>
<?php endif; ?>
<script type="application/ld+json"><?= json_encode(schema_negocio(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php foreach ($schema ?? [] as $s): ?>
<script type="application/ld+json"><?= json_encode($s, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endforeach; ?>
</head>
<body class="<?= e($bodyClass ?? '') ?>" data-page="<?= e($page ?? '') ?>">
<?php if (ANALYTICS['gtm'] && !$recusou): ?><noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= e(ANALYTICS['gtm']) ?>" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>
<?php endif; ?>
<div class="page-curtain" aria-hidden="true"><img src="<?= asset('assets/img/marca/by-leo-quadrada.svg') ?>" alt="" width="150" height="112"></div>
<a href="#conteudo" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:text-ink">Skip to content</a>
<?php partial('header', ['page' => $page ?? '', 'headerTema' => $headerTema ?? 'claro']); ?>
<main id="conteudo">
