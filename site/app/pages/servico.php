<?php
/** /services/<slug> — página de cada serviço (dados em app/data/servicos.php). Recebe $slug do roteador. Dono: P1 (Fase 3).
 *
 *  CONTRATO: cada bloco de $sv['secoes'] é renderizado por app/partials/servico/bloco-<tipo>.php,
 *  que recebe ['b' => bloco, 'sv' => serviço, 'slug' => slug]. P1: texto, lista, cartoes, etapas, tabela, camadas,
 *  teste, comparativo, comparador. P2: perguntas e familias. Tipo sem partial: com 'itens' cai em bloco-lista, senão bloco-texto.
 *  Campos que o template não conhece são ignorados (o copywriter pode acrescentar: beneficios etc.).
 *  Ordem: hero · bloco 1 · avaliações do serviço · demais blocos · FAQ · outros serviços · CTA. CSS: pages/servico.css. */
require_once APP . '/partials/servico/_util.php';
data('avaliacoes'); // carrega as funções avaliacoes_*()
$sv = data('servicos')[$slug];
$todos = data('servicos');
$page = 'servicos';
$headerTema = 'escuro';
$meta = [
    'title' => $sv['meta']['title'] ?? $sv['titulo'],
    'description' => $sv['meta']['description'] ?? ($sv['resumo'] . ' Orlando, Kissimmee and Greater Orlando, FL.'),
];
$heroId = $sv['midia']['hero'] ?? ($sv['card']['midia'] ?? '');
$hero = $heroId ? midia($heroId) : null;
$heroVideo = $hero && str_starts_with($heroId, 'V');
$cta = $sv['cta'] ?? [];
$msgSms = $cta['mensagem'] ?? SITE['mensagem_sms'];
$secoes = array_values((array) ($sv['secoes'] ?? []));
$irComo = '';
foreach ($secoes as $b) { if (($b['papel'] ?? '') === 'como-funciona' && !empty($b['id'])) { $irComo = '#' . $b['id']; break; } }
$resumo = avaliacoes_resumo();
$faq = array_values((array) ($sv['faq'] ?? []));

// avaliações do serviço: só cartões curtos (cabem sem corte); se faltar, completa com os destaques
// Linha persuasiva por serviço, só com trechos literais das avaliações do Google (avaliacoes.php).
$avalSub = [
    'carpet-cleaning' => 'Customers write that Leo was "informative throughout the entire process" and that the carpet "was done thoroughly, efficiently, and in a timely manner."',
    'upholstery-cleaning' => 'Customers write that Leo "took the time to explain the process and was careful with the fabric."',
    'couch-sectional-cleaning' => 'Customers book Leo for their sectional twice and say "the sofa looks and feels like new again."',
    'area-rug-cleaning' => 'One customer says Leo "fully restored" an 8x10 carpet in bad shape: "the areas that were most walked on look new!"',
    'mattress-cleaning' => 'Customers add mattresses to the visit and say "it was very worth it."',
    'pet-stain-odor-treatment' => 'Customers write about pet hair they "thought would never come out", and about carpets Leo treated for it.',
];
$cartoes = array_values(array_filter(avaliacoes_por_servico($slug), fn ($a) => mb_strlen($a['texto']) <= 260));
$avalPropria = count($cartoes) >= 4;
if (!$avalPropria) {
    foreach (avaliacoes_destaques() as $a) {
        if (mb_strlen($a['texto']) <= 260 && !in_array($a['id'], array_column($cartoes, 'id'), true)) { $cartoes[] = $a; }
        if (count($cartoes) >= 6) { break; }
    }
}
$fitas = count($cartoes) >= 8 ? [[], []] : [[]];
foreach ($cartoes as $i => $a) { $fitas[$i % count($fitas)][] = $a; }
$estrela = '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>';

// JSON-LD: @graph com Service + BreadcrumbList + FAQPage (o LocalBusiness sai no layout)
$urlPagina = SITE['url'] . url_servico($slug);
$grafo = [
    [
        '@type' => 'Service',
        '@id' => $urlPagina . '#servico',
        'name' => $sv['titulo'],
        'serviceType' => $sv['nome'],
        'description' => $sv['resumo'],
        'provider' => ['@id' => SITE['url'] . '/#business'],
        'areaServed' => schema_negocio()['areaServed'],
        'url' => $urlPagina,
    ],
    [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => SITE['url'] . '/services'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $sv['nome'], 'item' => $urlPagina],
        ],
    ],
];
$grafo[0]['image'] = SITE['url'] . '/assets/img/og.jpg';
if ($faq) {
    $grafo[] = [
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn (array $q): array => [
            '@type' => 'Question',
            'name' => $q['pergunta'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q['resposta']],
        ], $faq),
    ];
}
$schema = [['@context' => 'https://schema.org', '@graph' => $grafo]];
$posCard = ['F06' => '50% 55%', 'F17' => '50% 50%', 'F14' => '50% 45%', 'F07' => '50% 88%', 'F23' => '50% 58%'];
require APP . '/partials/layout-start.php';
?>
<div class="servico servico--<?= e($slug) ?>">

  <!-- ============================================================ HERO -->
  <section class="sv-hero" data-hero>
    <div class="wrap sv-hero__grade">
      <div class="sv-hero__texto">
        <nav aria-label="You are here" class="sv-crumbs" data-hero-item>
          <ol>
            <li><a href="/">Home</a></li>
            <li><a href="/services">Services</a></li>
            <li><span aria-current="page"><?= e($sv['nome']) ?></span></li>
          </ol>
        </nav>
        <span class="sv-filete" aria-hidden="true" data-hero-item></span>
        <?php if (!empty($sv['kicker'])): ?><p class="t-eyebrow sv-kicker" data-hero-item><?= e($sv['kicker']) ?></p><?php endif; ?>
        <h1 class="t-h1 text-navy" data-hero-item><?= e($sv['titulo']) ?></h1>
        <p class="sv-hero__intro" data-hero-item><?= e($sv['intro'] ?? $sv['resumo']) ?></p>
        <?php if (!empty($sv['beneficios']) && is_array($sv['beneficios'])): ?>
          <ul class="sv-beneficios" data-hero-item>
            <?php foreach ($sv['beneficios'] as $x): $t = is_array($x) ? trim(($x['titulo'] ?? '') . ' ' . ($x['texto'] ?? '')) : (string) $x; if ($t === '') { continue; } ?>
              <li><?= sv_ico('check') ?><span><?= e($t) ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <div class="sv-hero__acoes" data-hero-item>
          <?= btn_sms($cta['botao'] ?? SITE['cta_sms'], ['msg' => $msgSms]) ?>
          <?php if ($irComo): ?><?= btn('See how it works', $irComo, ['tipo' => 'claro', 'class' => 'btn--contorno']) ?><?php endif; ?>
        </div>
        <?php if (!empty($sv['apoio'])): ?><p class="sv-hero__apoio" data-hero-item><?= e($sv['apoio']) ?></p><?php endif; ?>
        <?= nota_gerada([$heroId]) ?>
        <?php if (!empty($resumo['nota']) && !empty($resumo['total'])): ?>
        <p class="sv-hero__selo" data-hero-item>
          <span class="sv-hero__estrelas" aria-hidden="true"><?= str_repeat($estrela, 5) ?></span>
          <span><strong><?= e($resumo['nota']) ?></strong> on Google · <?= (int) $resumo['total'] ?> reviews</span>
        </p>
        <?php endif; ?>
      </div>
      <?php if ($hero): ?>
        <div class="sv-hero__midia" data-hero-item="media">
          <div class="sv-quadro">
            <?php if ($heroVideo): ?>
              <video class="sv-quadro__m" data-video-preguicoso muted loop playsinline preload="none" poster="<?= e(asset(ltrim($hero['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($hero['src'], '/'))) ?>" aria-label="<?= e($hero['alt']) ?>" width="<?= (int) $hero['w'] ?>" height="<?= (int) $hero['h'] ?>"></video>
            <?php else: ?>
              <?= img(ltrim(preg_replace('/\.webp$/', '', $hero['src']), '/'), $hero['alt'], 'sv-quadro__m', ['eager' => true, 'sizes' => '(min-width: 1024px) 400px, 80vw', 'attrs' => ['style' => 'object-position:' . ($posCard[$heroId] ?? '50% 45%')]]) ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <?php
  $alt = true; // fundo alternado: azul-50 / branco (o hero é branco)
  $renderAval = static function () use (&$alt, $fitas, $estrela, $resumo, $cartoes, $avalPropria): void {
      if (!$cartoes) { return; }
      ?>
  <div class="sv-bloco <?= $alt ? 'sv-bloco--alt' : '' ?>">
    <section class="sv-aval" aria-labelledby="sv-aval-t">
      <div class="wrap sv-aval__topo">
        <div class="sv-cabeca sv-cabeca--centro" data-reveal>
          <span class="sv-filete" aria-hidden="true"></span>
          <p class="t-eyebrow sv-kicker">Google reviews</p>
          <h2 id="sv-aval-t" class="t-h2 text-navy">What customers say <strong class="font-bold text-azul">about our work</strong></h2>
          <p class="sv-aval__sub"><?= e($avalSub[$slug] ?? 'Customers write that Leo explains the process, arrives when scheduled and pays attention to detail.') ?></p>
        </div>
      </div>
      <div class="sv-aval__fitas" data-reveal="fade">
        <?php foreach ($fitas as $n => $itens): ?>
          <div class="fita" data-fita="<?= $n === 0 ? 'esquerda' : 'direita' ?>" data-velocidade="<?= $n === 0 ? 30 : 34 ?>" tabindex="0" role="group" aria-label="Customer reviews on Google, row <?= $n + 1 ?>">
            <div class="fita__pista"><div class="fita__trilho" data-fita-trilho>
              <?php foreach ($itens as $a): ?>
                <article class="avaliacao-card">
                  <header class="avaliacao-card__topo">
                    <span class="avaliacao-card__avatar av-<?= avaliacao_cor($a['nome']) ?>" aria-hidden="true"><?= e($a['iniciais']) ?></span>
                    <span class="avaliacao-card__nome"><?= e($a['nome']) ?></span>
                  </header>
                  <div class="avaliacao-card__meta">
                    <span class="avaliacao-card__estrelas" role="img" aria-label="<?= (int) $a['estrelas'] ?> out of 5 stars"><?= str_repeat($estrela, (int) $a['estrelas']) ?></span>
                    <span class="avaliacao-card__data"><?= e($a['mesAno']) ?></span>
                  </div>
                  <p class="avaliacao-card__texto"><?= e($a['texto']) ?></p>
                </article>
              <?php endforeach; ?>
            </div></div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="wrap sv-aval__fim" data-reveal><?= btn('See all on Google', avaliacoes_perfil_url(), ['external' => true, 'tipo' => 'primario']) ?></div>
    </section>
  </div>
      <?php
      $alt = !$alt;
  };

  foreach ($secoes as $i => $b):
      $tipo = preg_replace('/[^a-z-]/', '', (string) ($b['tipo'] ?? 'texto'));
      $arq = is_file(APP . "/partials/servico/bloco-$tipo.php") ? "servico/bloco-$tipo"
           : (!empty($b['itens']) ? 'servico/bloco-lista' : 'servico/bloco-texto');
      ?>
  <div class="sv-bloco sv-bloco--<?= e($tipo) ?> sv-papel--<?= e(preg_replace('/[^a-z-]/', '', (string) ($b['papel'] ?? 'extra'))) ?> <?= $alt ? 'sv-bloco--alt' : '' ?>">
    <?php partial($arq, ['b' => $b, 'sv' => $sv, 'slug' => $slug]); ?>
  </div>
      <?php
      $alt = !$alt;
      if ($i === 0) { $renderAval(); }
  endforeach;
  if (!$secoes) { $renderAval(); }
  ?>

  <?php if ($faq): ?>
  <!-- ============================================================ FAQ -->
  <div class="sv-bloco <?= $alt ? 'sv-bloco--alt' : '' ?>">
    <?php partial('faq-painel', [
        'faq_id' => 'duvidas',
        'faq_itens' => $faq,
        'faq_kicker' => 'FAQ',
        'faq_h2' => 'Questions about <strong class="font-bold text-azul">' . e(mb_strtolower($sv['nome'])) . '</strong>',
        'faq_sms_msg' => $msgSms,
        'faq_schema' => false,
    ]); ?>
  </div>
  <?php $alt = !$alt; endif; ?>

  <?php $rel = array_values(array_filter((array) ($sv['relacionados'] ?? []), fn ($s) => isset($todos[$s]['card']))); ?>
  <?php if ($rel): ?>
  <!-- ============================================================ OTHER SERVICES -->
  <div class="sv-bloco <?= $alt ? 'sv-bloco--alt' : '' ?>">
    <section class="wrap section-y" aria-labelledby="sv-outros-t">
      <div class="sv-head">
        <div class="sv-cabeca sv-cabeca--centro" data-reveal>
          <span class="sv-filete" aria-hidden="true"></span>
          <p class="t-eyebrow sv-kicker">Same visit</p>
          <h2 id="sv-outros-t" class="t-h2 text-navy">Other BY LEO services</h2>
        </div>
      </div>
      <ul class="grade-servicos__grade sv-outros" data-stagger="0.08">
        <?php foreach ($rel as $rs): $c = $todos[$rs]['card']; $m = midia($c['midia']); $video = str_starts_with($c['midia'], 'V'); ?>
          <li>
            <a href="<?= e(url_servico($rs)) ?>" class="grade-servicos__card group">
              <?php if ($m && $video): ?>
                <video class="grade-servicos__midia" data-video-preguicoso muted loop playsinline preload="none" poster="<?= e(asset(ltrim($m['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($m['src'], '/'))) ?>" aria-hidden="true" tabindex="-1" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"></video>
              <?php elseif ($m): ?>
                <?= img(ltrim(preg_replace('/\.webp$/', '', $m['src']), '/'), '', 'grade-servicos__midia', ['sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw', 'attrs' => ['style' => 'object-position:' . ($posCard[$c['midia']] ?? '50% 50%'), 'aria-hidden' => 'true']]) ?>
              <?php endif; ?>
              <span class="grade-servicos__corpo">
                <span class="t-h3 grade-servicos__titulo"><?= e($c['titulo']) ?></span>
                <span class="grade-servicos__frase"><?= e($c['frase']) ?></span>
                <span class="grade-servicos__link">Learn more<?= icon('chevron', 'grade-servicos__seta h-[10px] w-[17px]') ?></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <?= nota_gerada(array_map(fn ($rs) => $todos[$rs]['card']['midia'] ?? '', $rel)) ?>
    </section>
  </div>
  <?php $alt = !$alt; endif; ?>

  <?php
  $ids = array_merge([$sv['card']['midia'] ?? ''], (array) ($sv['midia']['fotos'] ?? []), [$heroId]);
  foreach (array_unique(array_filter($ids)) as $idm) { if ((midia($idm)['origem'] ?? '') === 'gerada-ia') { $notaGerada = true; } }
  ?>
  <?php if (!empty($notaGerada)): ?><p class="wrap sv-nota-img">Note: the mattress photos on this page are illustrations, not a BY LEO job.</p><?php endif; ?>

  <!-- ============================================================ CTA -->
  <section class="sv-cta wrap<?= $alt ? '' : ' sv-cta--pad' ?>" aria-labelledby="sv-cta-t">
    <div class="sv-cta__caixa" data-reveal>
      <span class="sv-filete" aria-hidden="true"></span>
      <h2 id="sv-cta-t" class="t-h2"><?= e($cta['titulo'] ?? 'Text Leo for your free quote') ?></h2>
      <?php if (!empty($cta['texto'])): ?><p><?= e($cta['texto']) ?></p><?php endif; ?>
      <div class="sv-cta__btn"><?= btn_sms($cta['botao'] ?? SITE['cta_sms'], ['msg' => $msgSms, 'tipo' => 'claro']) ?></div>
    </div>
  </section>
</div>
<?php
require APP . '/partials/layout-end.php';
