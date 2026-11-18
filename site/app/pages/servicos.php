<?php
/** /servicos — hub dos serviços (base: página "Lentes" da Riveliny). Dono: P2 (Fase 3).
 *  Dados: app/data/servicos.php (nome, resumo, card, midia). CSS: assets/src/css/pages/servicos-hub.css (.hub-*). */
$page = 'servicos';
$headerTema = 'escuro'; // abre com fundo branco
$servicos = data('servicos');
$meta = [
    'title' => 'Serviços de limpeza de estofados em Osasco',
    'description' => 'Sofá, colchão, cadeiras, tapetes, persianas e impermeabilização em Osasco e Zona Oeste de SP. Nota 5,0 no Google. Orçamento sem custo pelo WhatsApp.',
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
        'name' => 'Serviços da PJ Higienização',
        'itemListElement' => $itens,
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => SITE['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Serviços', 'item' => SITE['url'] . '/servicos'],
        ],
    ],
];
$posicao = ['F8' => '50% 62%', 'F10' => '50% 60%', 'F11' => '50% 88%', 'F7' => '50% 50%', 'F5' => '50% 15%', 'V15' => '50% 75%'];
$fatos = ['Produtos biodegradáveis e não tóxicos', 'Atendimento no seu endereço', 'Segunda a sábado, das 8h às 19h'];
require APP . '/partials/layout-start.php';
?>
<div class="hub">
  <section class="hub-hero bg-white">
    <div class="wrap">
      <nav aria-label="Você está em" class="hub-trilha"><a href="/">Início</a><span aria-hidden="true">/</span><span aria-current="page">Serviços</span></nav>
      <header class="m-centro hub-hero__texto" data-stagger>
        <span class="sv-filete" aria-hidden="true"></span>
        <p class="t-eyebrow text-azul">Serviços</p>
        <h1 class="t-h1 mt-3 text-navy">Limpeza e proteção para os <strong class="font-bold">estofados da sua casa</strong></h1>
        <p class="mx-auto mt-5 max-w-[560px] text-ink/72">Seis serviços feitos no seu endereço, em Osasco e na Zona Oeste de São Paulo. Escolha o que você precisa ou mande uma foto e a gente indica.</p>
        <p class="hub-selo"><span class="hub-selo__nota"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>5,0 no Google</span><span aria-hidden="true">·</span><span>52 avaliações</span><span aria-hidden="true">·</span><span>desde 2020</span></p>
      </header>
    </div>
  </section>

  <section class="bg-white pb-[72px] lg:pb-[120px]" aria-label="Lista de serviços">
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
              <?php if ($video): ?><span class="hub-card__video">Em vídeo</span><?php endif; ?>
            </span>
            <span class="hub-card__corpo">
              <span class="t-h3 text-navy"><?= e($sv['nome']) ?></span>
              <span class="hub-card__resumo"><?= e($sv['resumo']) ?></span>
              <span class="hub-card__link">Ver o serviço <?= icon('chevron', 'hub-card__seta h-[10px] w-[17px]') ?></span>
            </span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="hub-fatos bg-azul-50" aria-label="Em todo atendimento">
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
        <h2 class="t-h2 text-navy">Não sabe qual serviço <strong class="font-bold">é o seu?</strong></h2>
        <p class="mx-auto mt-5 max-w-[520px] text-ink/72">Mande uma foto da peça pelo WhatsApp. Dizemos o que dá para fazer e você recebe o orçamento sem custo.</p>
        <div class="mt-8"><?= btn_wa('Mandar a foto da peça', ['msg' => 'Olá! Vi os serviços no site e quero saber qual serve para a minha peça. Posso mandar uma foto para o orçamento?']) ?></div>
      </div>
    </div>
  </section>
</div>
<?php
require APP . '/partials/layout-end.php';
