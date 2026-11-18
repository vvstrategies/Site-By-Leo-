<?php
/** /areas-atendidas — hub das regiões (base: página "Lojas" da Riveliny, sem o mapa do Nordeste). Dono: P3 (Fase 3).
 *  Texto: data('areas-atendidas'). CSS: assets/src/css/pages/areas-atendidas.css (prefixo .aa-). */
require_once APP . '/partials/regiao/_helpers.php';
$t = data('areas-atendidas');
$regioes = data('regioes');
$page = 'areas-atendidas';
$headerTema = 'escuro';
$meta = $t['meta'];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => SITE['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Áreas atendidas', 'item' => SITE['url'] . '/areas-atendidas'],
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'Regiões atendidas pela PJ Higienização',
        'itemListElement' => array_map(static fn (string $s, int $i): array => [
            '@type' => 'ListItem', 'position' => $i + 1, 'name' => 'Limpeza de sofá ' . $regioes[$s]['prep'] . ' ' . $regioes[$s]['nome'],
            'url' => SITE['url'] . url_regiao($s),
        ], array_keys($regioes), array_keys(array_keys($regioes))),
    ],
];
if (!empty($t['faq']['itens'])) {
    $schema[] = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn (array $q): array => [
            '@type' => 'Question',
            'name' => $q['pergunta'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q['resposta']],
        ], $t['faq']['itens']),
    ];
}
require APP . '/partials/layout-start.php';
$cm = $t['como_funciona'] ?? null;
$rg = $t['regioes'] ?? [];
$dm = $t['demais'] ?? null;
$cta = ($t['cta'] ?? []) + ['h2' => 'Fale com a PJ', 'texto' => '', 'whatsapp' => SITE['mensagem_wa']];
?>
<div class="aa">
  <section class="rg-hero aa-hero" data-hero>
    <div class="wrap aa-hero__corpo">
      <nav class="rg-crumbs" aria-label="Você está em" data-hero-item>
        <ol><li><a href="/">Início</a></li><li aria-current="page">Áreas atendidas</li></ol>
      </nav>
      <span class="rg-filete" aria-hidden="true" data-hero-item></span>
      <p class="t-eyebrow rg-kicker" data-hero-item><?= e($t['kicker'] ?? '') ?></p>
      <h1 class="t-h1 text-navy" data-hero-item data-split="lines"><?= e($t['titulo']) ?></h1>
      <?php foreach (($t['intro'] ?? []) as $p): ?><p class="rg-hero__intro aa-hero__intro" data-hero-item><?= e($p) ?></p><?php endforeach; ?>
      <?php if (!empty($t['beneficios'])): ?>
      <ul class="rg-beneficios" data-hero-item>
        <?php foreach ($t['beneficios'] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <div class="rg-hero__acoes" data-hero-item>
        <?php $hb = $t['hero_botao'] ?? null; ?>
        <?= $hb ? btn_wa($hb['texto'], ['msg' => $hb['whatsapp']]) : btn_wa('Pedir orçamento', ['msg' => $cta['whatsapp']]) ?>
        <?= btn('Ver as regiões', '#regioes', ['tipo' => 'claro', 'class' => 'btn--contorno']) ?>
      </div>
    </div>
  </section>

  <?php if ($rg): ?>
  <section class="rg-secao rg-secao--tom" id="regioes" data-light aria-labelledby="aa-regioes">
    <div class="wrap">
      <header class="rg-cabeca rg-cabeca--centro" data-reveal>
        <span class="rg-filete" aria-hidden="true"></span>
        <h2 id="aa-regioes" class="t-h2 text-navy"><?= e($rg['h2']) ?></h2>
        <?php if (!empty($rg['intro'])): ?><p><?= e($rg['intro']) ?></p><?php endif; ?>
      </header>
      <ul class="aa-grade" data-stagger="0.06">
        <?php foreach ($regioes as $s => $o): ?>
          <li>
            <a href="<?= e(url_regiao($s)) ?>" class="aa-card">
              <span class="aa-card__foto"><?= rg_img($o['midia']['hero'] ?? 'F8', '', ['sizes' => '(min-width: 1024px) 28vw, (min-width: 640px) 45vw, 92vw', 'alt' => '', 'attrs' => ['aria-hidden' => 'true']]) ?></span>
              <span class="aa-card__corpo">
                <span class="aa-card__local"><?= e($o['municipio']) ?></span>
                <span class="t-h3 text-navy"><?= e($o['nome']) ?></span>
                <span class="aa-card__texto"><?= e($rg['linhas'][$s] ?? ($o['kicker'] ?? '')) ?></span>
                <span class="aa-card__link">Limpeza de sofá <?= e($o['prep'] . ' ' . $o['nome']) ?><?= icon('chevron', 'aa-card__seta h-[10px] w-[17px]') ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($cm): ?>
  <section class="rg-secao" data-light aria-labelledby="aa-como">
    <div class="wrap">
      <header class="rg-cabeca rg-cabeca--centro" data-reveal>
        <span class="rg-filete" aria-hidden="true"></span>
        <h2 id="aa-como" class="t-h2 text-navy"><?= e($cm['h2']) ?></h2>
        <?php if (!empty($cm['intro'])): ?><p><?= e($cm['intro']) ?></p><?php endif; ?>
      </header>
      <ol class="rg-cards aa-passos" data-stagger="0.07">
        <?php foreach ($cm['passos'] as $n => $p): ?>
          <li class="rg-card">
            <span class="rg-num" aria-hidden="true"><?= str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <h3 class="t-h3 text-navy"><?= e($p['titulo']) ?></h3>
            <p><?= e($p['texto']) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($dm): ?>
  <section class="rg-secao rg-secao--tom rg-secao--curta" data-light aria-labelledby="aa-demais">
    <div class="wrap">
      <header class="rg-cabeca rg-cabeca--centro" data-reveal>
        <h2 id="aa-demais" class="t-h2 text-navy"><?= e($dm['h2']) ?></h2>
        <?php foreach (($dm['paragrafos'] ?? []) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </header>
      <ul class="rg-pilulas" data-reveal>
        <?php foreach (array_merge($dm['cidades'] ?? [], $dm['bairros_sp'] ?? []) as $c): ?><li><span><?= e($c) ?></span></li><?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <?php if (!empty($t['faq']['itens'])): ?>
  <?php partial('regiao/faq', ['r' => ['faq' => $t['faq']['itens']], 'faq_h2' => $t['faq']['h2'], 'faq_itens' => $t['faq']['itens']]); ?>
  <?php endif; ?>

  <section class="rg-cta relative isolate overflow-hidden bg-navy text-white">
    <div class="wrap rg-cta__grade rg-cta__grade--centro">
      <div class="rg-cta__texto">
        <span class="mb-6 block h-[3px] w-10 bg-vermelho" aria-hidden="true"></span>
        <h2 class="t-h2" data-reveal="lines"><?= e($cta['h2']) ?></h2>
        <p class="mt-5 max-w-[560px] text-white/85" data-reveal><?= e($cta['texto']) ?></p>
        <div class="mt-9 flex" data-reveal><?= btn_wa($cta['botao'] ?? 'Pedir orçamento no WhatsApp', ['msg' => $cta['whatsapp'], 'tipo' => 'claro']) ?></div>
      </div>
    </div>
  </section>
</div>
<?php
require APP . '/partials/layout-end.php';
