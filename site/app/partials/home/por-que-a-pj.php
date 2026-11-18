<?php
/**
 * Seção: Por que a PJ (no lugar do "Laboratório" da Riveliny) — dono: B2 (Fase 2).
 * Fundo: imagem nítida G4 (gerada, decorativa, <img> lazy com srcset, sem desfoque/escala) + véu azul-marinho (mais denso à esquerda).
 * Textos: textos-home.php['por-que-a-pj']. CSS: assets/src/css/secoes/por-que-a-pj.css.
 * Faixa de contraste azul-marinho da home (a única deste grupo de seções).
 */
$t = data('textos-home')['por-que-a-pj'];
$v = midia('G4');
$destaque = $t['destaque'] ?? '';
$titulo = e($t['titulo']);
if ($destaque !== '' && str_contains($t['titulo'], $destaque)) {
    $titulo = str_replace(e($destaque), '<strong class="font-bold">' . e($destaque) . '</strong><br class="max-lg:hidden">', $titulo);
}
$svg = static fn (string $d): string => '<svg class="hc-icon size-[52px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
$icones = [
    $svg('<circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c.6-3.8 3.6-6 7.5-6s6.9 2.2 7.5 6"/>'), // dono / pessoa
    $svg('<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>'),                                                                              // pontual
    $svg('<path d="M5 19c0-8 4-13 14-14 0 9-4.5 14-12 14"/><path d="M5 19c2.5-4 5.5-7 9-9"/>'),                                                         // folha
];
?>
<section class="por-que-a-pj relative isolate overflow-hidden bg-navy-950 text-white" data-parallax-root>
  <div class="absolute inset-0 -z-10" aria-hidden="true">
    <?php if ($v): ?>
      <img class="por-que-a-pj__img max-lg:hidden" src="<?= e(asset(ltrim($v['src'], '/'))) ?>" srcset="<?= e(asset(ltrim($v['sm'], '/'))) ?> 800w, <?= e(asset(ltrim($v['src'], '/'))) ?> <?= (int) $v['w'] ?>w" sizes="100vw" alt="" width="<?= (int) $v['w'] ?>" height="<?= (int) $v['h'] ?>" loading="lazy" decoding="async">
      <picture class="por-que-a-pj__faixa lg:hidden">
        <source media="(max-width: 640px)" srcset="<?= e(asset('assets/img/pj/gerada/g4-sala-sofa-azul-noite-recorte-sm.webp')) ?>">
        <img src="<?= e(asset('assets/img/pj/gerada/g4-sala-sofa-azul-noite-recorte.webp')) ?>" alt="" width="1200" height="974" loading="lazy" decoding="async">
      </picture>
    <?php endif; ?>
    <div class="por-que-a-pj__veu absolute inset-0 max-lg:hidden"></div>
  </div>
  <div class="wrap grid items-center gap-12 pb-[72px] pt-[300px] lg:min-h-[889px] lg:grid-cols-[1fr_679px] lg:gap-6 lg:py-[100px]">
    <div class="m-centro max-w-[620px]">
      <?php if (!empty($t['kicker'])): ?><p class="t-eyebrow text-white/80"><?= e($t['kicker']) ?></p><?php endif; ?>
      <h2 class="t-h2 <?= !empty($t['kicker']) ? 'mt-3' : '' ?>" data-reveal="lines"><?= $titulo ?></h2>
      <p class="mt-6 max-w-[580px] text-white/90" data-reveal><?= e($t['texto']) ?></p>
      <div class="mt-10 flex flex-col items-center gap-3 sm:flex-row sm:flex-wrap lg:items-start" data-reveal>
        <?php $cta = $t['cta'] ?? null; if ($cta): ?><?= btn_sms($cta['texto'], ['msg' => $cta['mensagem'] ?? '', 'tipo' => 'claro']) ?><?php endif; ?>
        <?= btn($t['botao']['texto'], $t['botao']['href'], ['tipo' => $cta ? 'secundario' : 'primario']) ?>
      </div>
    </div>
    <ul class="flex flex-col gap-4" data-stagger="0.12">
      <?php foreach ($t['cartoes'] as $i => $c): ?>
        <li class="hcard hcard--vidro rounded-card px-6 py-8 md:px-16">
          <?= $icones[$i] ?? '' ?>
          <h3 class="hc-title t-h3 mt-4"><?= e($c['titulo']) ?></h3>
          <p class="hc-muted mt-2 max-w-[520px]"><?= e($c['texto']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
