<?php
/** /servicos — hub dos serviços. Dono: P2 (Fase 3).
 *  Dados: app/data/servicos.php (nome, resumo, card, midia). CSS: assets/src/css/pages/servicos-hub.css (.hub-*). */
$page = 'servicos';
$headerTema = 'escuro'; // abre com fundo branco
$servicos = data('servicos');
$meta = [
    'title' => 'Carpet & Upholstery Cleaning Services in Orlando',
    'description' => 'Carpet, upholstery, sectional, area rug and mattress cleaning, plus pet stain and odor treatment, at your home in Orlando and Kissimmee. Free quote by text.',
];
$itens = [];
$pos = 1;
foreach ($servicos as $slug => $sv) {
    $itens[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $sv['nome'], 'url' => SITE['url'] . url_servico($slug)];
}
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'BY LEO services',
        'itemListElement' => $itens,
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => SITE['url'] . '/services'],
        ],
    ],
];
$posicao = ['F06' => '50% 55%', 'F17' => '50% 50%', 'F14' => '50% 45%', 'F07' => '50% 88%', 'F23' => '50% 58%', 'V12' => '50% 55%'];
$fatos = ['We come to your home', 'Free quote by text, call or photo', 'Final price confirmed before we start'];
require APP . '/partials/layout-start.php';
?>
<div class="hub">
  <section class="hub-hero bg-white">
    <div class="wrap">
      <nav aria-label="You are here" class="hub-trilha"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Services</span></nav>
      <header class="m-centro hub-hero__texto" data-stagger>
        <span class="sv-filete" aria-hidden="true"></span>
        <p class="t-eyebrow text-azul">Services</p>
        <h1 class="t-h1 mt-3 text-navy">Cleaning for the <strong class="font-bold">carpet and furniture in your home</strong></h1>
        <p class="mx-auto mt-5 max-w-[560px] text-ink/72">Six services, done at your home in Orlando, Kissimmee and Greater Orlando. Pick what you need, or text Leo a photo and he will point you to the right one.</p>
      </header>
    </div>
  </section>

  <section class="bg-white pb-[72px] lg:pb-[120px]" aria-label="List of services">
    <div class="wrap">
      <ul class="hub-grade" data-stagger="0.08">
        <?php $n = 0; foreach ($servicos as $slug => $sv): $n++;
            $c = $sv['card'] ?? ['titulo' => $sv['nome'], 'frase' => $sv['resumo'], 'midia' => $sv['midia']['hero'] ?? 'F1'];
            $m = midia($c['midia']);
            $video = str_starts_with($c['midia'], 'V');
            $arq = $m ? ltrim(preg_replace('/\.webp$/', '', $video ? $m['poster'] : $m['src']), '/') : null;
        ?>
        <li>
          <a href="<?= e(url_servico($slug)) ?>" class="hub-card group">
            <span class="hub-card__foto">
              <?php if ($arq): ?><?= img($arq, '', 'hub-card__img', ['sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw', 'attrs' => ['style' => 'object-position:' . ($posicao[$c['midia']] ?? '50% 50%'), 'aria-hidden' => 'true']]) ?><?php endif; ?>
              <span class="hub-card__num" aria-hidden="true"><?= sprintf('%02d', $n) ?></span>
              <?php if ($video): ?><span class="hub-card__video">Video</span><?php endif; ?>
            </span>
            <span class="hub-card__corpo">
              <span class="t-h3 text-navy"><?= e($sv['nome']) ?></span>
              <span class="hub-card__resumo"><?= e($sv['resumo']) ?></span>
              <span class="hub-card__link">View service <?= icon('chevron', 'hub-card__seta h-[10px] w-[17px]') ?></span>
            </span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
      <?= nota_gerada(array_map(fn ($sv) => ($sv['card']['midia'] ?? ''), $servicos)) ?>
    </div>
  </section>

  <section class="hub-fatos bg-azul-50" aria-label="With every visit">
    <div class="wrap">
      <ul class="hub-fatos__lista" data-stagger="0.08">
        <?php foreach ($fatos as $f): ?><li><?= icon('chevron-sm', 'h-3 w-3 flex-none rotate-90 text-azul') ?><span><?= e($f) ?></span></li><?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="hub-cta bg-white">
    <div class="wrap section-y">
      <div class="m-centro mx-auto max-w-[640px] text-center" data-reveal>
        <span class="sv-filete" aria-hidden="true"></span>
        <h2 class="t-h2 text-navy">Not sure which service <strong class="font-bold">you need?</strong></h2>
        <p class="mx-auto mt-5 max-w-[520px] text-ink/72">Text Leo a photo of the carpet or furniture. He will tell you what can be done, and your quote is free.</p>
        <div class="mt-8"><?= btn_sms('Text Leo a photo', ['msg' => 'Hi Leo! I saw your services on the website and I am not sure which one fits. Can I send you a photo for a quote?']) ?></div>
      </div>
    </div>
  </section>
</div>
<?php
require APP . '/partials/layout-end.php';
