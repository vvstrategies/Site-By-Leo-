<?php
/**
 * Seção: Hero — dono: H (Fase 1). CSS: assets/src/css/secoes/hero.css.
 * Fundo branco, texto azul-marinho (variante escolhida, D4); o header usa data-header-tema="escuro".
 * Colunas verticais em loop (marquee): fotos F1..F11 e vídeos V9/V11 (mudos, poster, carregados por
 * modulos/video-preguicoso.js). Fotos decorativas: o grupo inteiro é aria-hidden.
 */
$t = data('textos-home')['hero'] ?? [];
$titulo = e($t['titulo'] ?? 'Carpet and upholstery cleaning at your home');
$dest = e($t['destaque'] ?? '');
$h1 = ($dest !== '' && str_contains($titulo, $dest)) ? str_replace($dest, '<strong class="font-bold">' . $dest . '</strong>', $titulo) : $titulo;
$colunas = [
    ['col' => '', 'itens' => [['F02', 'tall'], ['V03', 'tall'], ['F15', 'tall'], ['F04', 'tall'], ['F10', 'tall'], ['F12', 'tall'], ['F14', 'tall']]],
    ['col' => 'home-hero__col--b', 'itens' => [['F21', 'tall'], ['F22', 'tall'], ['V18', 'tall'], ['F03', 'tall'], ['F17', 'tall'], ['F06', 'tall'], ['F16', 'tall'], ['F09', 'tall'], ['F07', 'tall']]],
];
$semExt = static fn (string $p): string => preg_replace('/\.webp$/', '', ltrim($p, '/'));
?>
<section class="home-hero home-hero--<?= $heroVariante ?? 'branco' ?> relative isolate overflow-hidden" data-hero>
  <div class="home-hero__fundo absolute inset-0 -z-10" aria-hidden="true"></div>
  <div class="home-hero__veu pointer-events-none absolute inset-x-0 top-10 -z-10 h-[520px]" aria-hidden="true"></div>

  <div class="wrap relative flex min-h-[inherit] flex-col lg:flex-row lg:items-center">
    <div class="home-hero__texto relative z-10 max-w-[520px] max-lg:mx-auto lg:max-w-[600px] pt-32 max-lg:text-center lg:pt-16">
      <?php if (!empty($t['kicker'])): ?><p class="t-eyebrow home-hero__kicker mb-4" data-hero-item><?= e($t['kicker']) ?></p><?php endif; ?>
      <h1 class="t-h1 home-hero__h1" data-hero-item data-split="lines"><?= $h1 ?></h1>
      <p class="home-hero__sub mt-6 max-w-[460px] max-lg:mx-auto" data-hero-item><?= e($t['subtitulo'] ?? '') ?></p>
      <?php $bt = $t['botao'] ?? []; ?>
      <div class="home-hero__botoes mt-8 flex flex-wrap items-center gap-3 max-lg:justify-center" data-hero-item><?= btn_sms($bt['texto'] ?? SITE['cta_sms'], ['msg' => $bt['mensagem'] ?? SITE['mensagem_sms'], 'curto' => $bt['curto'] ?? 'Text Leo']) ?><?= btn_tel('', ['tipo' => 'secundario', 'curto' => 'Call Leo']) ?></div>
      <?php if (!empty($t['apoio'])): ?><p class="home-hero__apoio mt-4 max-w-[420px] max-lg:mx-auto" data-hero-item><?= e($t['apoio']) ?></p><?php endif; ?>
      <?php if (!empty($t['selo'])): ?><p class="home-hero__selo mt-6 max-lg:justify-center" data-hero-item><?= e($t['selo']) ?></p><?php endif; ?>
    </div>
  </div>

  <!-- Colunas de mídia: 2 trilhos verticais em loop (um sobe, outro desce), esmaecidos nas pontas -->
  <div class="home-hero__grid" aria-hidden="true" data-hero-item="media">
    <?php foreach ($colunas as $c): ?>
      <div class="home-hero__col <?= $c['col'] ?>">
        <div class="home-hero__track">
          <?php for ($rep = 0; $rep < 2; $rep++): ?>
            <?php foreach ($c['itens'] as $n => [$id, $tam]): $m = midia($id); if (!$m) continue; ?>
              <div class="home-hero__ph home-hero__ph--<?= $tam ?>">
                <?php if ($id[0] === 'V'): ?>
                  <video muted loop playsinline preload="none" tabindex="-1" disablepictureinpicture data-video-preguicoso poster="<?= e(asset($semExt($m['poster']) . '.webp')) ?>" data-src="<?= e(asset(ltrim($m['src'], '/'))) ?>" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"></video>
                <?php else: ?>
                  <?= img($semExt($m['src']), '', '', [
                      'eager' => $rep === 0 && $n < 2,
                      'alta' => $rep === 0 && $n === 0,
                      'sizes' => '(min-width: 1024px) 299px, 50vw',
                  ]) ?>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php endfor; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="home-hero__topo pointer-events-none absolute inset-x-0 top-0 h-[457px] max-lg:hidden" aria-hidden="true"></div>
</section>
