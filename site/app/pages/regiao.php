<?php
/** /limpeza-de-sofa-<slug> — página de cada região (dados em app/data/regioes.php). Recebe $slug do roteador.
 *  Dono: P3 (Fase 3). Partials em app/partials/regiao/. CSS: assets/src/css/pages/regiao.css (prefixo .rg-).
 *  Tolerante a campos a mais e a campos opcionais ausentes (kicker, contexto, assinatura, bairros, midia, cta). */
require_once APP . '/partials/regiao/_helpers.php';
data('avaliacoes'); // carrega as funções avaliacoes_*()
$todas = data('regioes');
$r = $todas[$slug];
$r['kicker'] = $r['kicker'] ?? '';
$r['intro'] = $r['intro'] ?? '';
$r['faq'] = $r['faq'] ?? [];
$r['midia'] = ($r['midia'] ?? []) + ['hero' => 'F8', 'contexto' => 'F11', 'video' => 'V15'];
$r['cta'] = ($r['cta'] ?? []) + [
    'h2' => 'Peça seu orçamento ' . rg_com_prep($r),
    'texto' => 'Fale com a PJ pelo WhatsApp, de segunda a sábado, das 8h às 19h.',
    'whatsapp' => 'Olá! Quero um orçamento de limpeza de sofá ' . rg_com_prep($r) . '.',
];
$page = 'areas-atendidas';
$headerTema = 'escuro';
$meta = $r['meta'];
$url = SITE['url'] . url_regiao($slug);
$lugar = $r['tipo'] === 'cidade'
    ? ['@type' => 'City', 'name' => $r['nome']]
    : ['@type' => 'Place', 'name' => $r['nome'] . ', ' . $r['municipio'] . ' - SP'];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        '@id' => $url . '#servico',
        'name' => 'Limpeza de sofá ' . rg_com_prep($r),
        'serviceType' => 'Limpeza e impermeabilização de sofás e estofados',
        'description' => $r['meta']['description'],
        'provider' => ['@id' => SITE['url'] . '/#negocio'],
        'areaServed' => $lugar,
        'url' => $url,
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => SITE['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Áreas atendidas', 'item' => SITE['url'] . '/areas-atendidas'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $r['nome'], 'item' => $url],
        ],
    ],
];
if ($r['faq']) {
    $schema[] = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn (array $q): array => [
            '@type' => 'Question',
            'name' => $q['pergunta'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q['resposta']],
        ], $r['faq']),
    ];
}
require APP . '/partials/layout-start.php';
$v = ['r' => $r, 'slug' => $slug, 'todas' => $todas];
?>
<div class="rg rg--<?= e($slug) ?>">
<?php
partial('regiao/hero', $v);
if (!empty($r['contexto']['paragrafos'])) { partial('regiao/contexto', $v); }
if (!empty($r['assinatura']['itens'])) { partial('regiao/assinatura', $v); }
if (!empty($r['servicos_destaque'])) { partial('regiao/servicos', $v); }
partial('regiao/avaliacoes', $v);
if (!empty($r['bairros_proximos'])) { partial('regiao/bairros', $v); }
if ($r['faq']) { partial('regiao/faq', $v); }
partial('regiao/cta', $v);
partial('regiao/outras', $v);
?>
</div>
<?php
require APP . '/partials/layout-end.php';
