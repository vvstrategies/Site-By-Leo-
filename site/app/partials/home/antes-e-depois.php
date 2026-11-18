<?php
/**
 * Seção: Antes e depois (comparador Herbo 01) — dono: B1. Logo abaixo da faixa rolante (D5).
 * Textos: textos-home.php['antes-e-depois'] (beneficios, objecao e cta opcionais); par: midia.php['pares'].
 * JS: modulos/comparador.js (genérico, [data-comparador]). CSS: secoes/antes-e-depois.css.
 */
$t = data('textos-home')['antes-e-depois'];
$par = null;
foreach (data('midia')['pares'] as $p) {
    if ($p['id'] === $t['par']) { $par = $p; break; }
}
if (!$par) { return; }
$real = ($par['origem'] ?? '') === 'pj';
$beneficios = $t['beneficios'] ?? [];
$objecao = $t['objecao'] ?? null;
$cta = $t['cta'] ?? null;
// recorte vertical por foto (object-position) para alinhar o colchão do par12; outros pares usam 40%
$pos = ['par12' => ['antes' => '15%', 'depois' => '55%']][$par['id']] ?? ['antes' => '40%', 'depois' => '40%'];
$legenda = $real ? $t['legenda'] : $t['legenda_banco'];
$partes = $t['destaque'] !== '' && str_contains($t['titulo'], $t['destaque']) ? explode($t['destaque'], $t['titulo'], 2) : null;
?>
<section class="antes-e-depois bg-white">
  <div class="wrap section-y antes-e-depois__grade">
    <div class="antes-e-depois__intro m-centro">
      <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="h-[5px] w-[169px]">
      <p class="antes-e-depois__kicker"><?= e($t['kicker']) ?></p>
      <h2 class="t-h2 text-navy">
        <?php if ($partes): ?><?= e($partes[0]) ?><strong class="font-bold"><?= e($t['destaque']) ?></strong><?= e($partes[1]) ?>
        <?php else: ?><?= e($t['titulo']) ?><?php endif; ?>
      </h2>
      <p class="antes-e-depois__p"><?= e($t['texto']) ?></p>
      <?php if ($beneficios): ?>
        <ul class="antes-e-depois__lista">
          <?php foreach ($beneficios as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

    <figure class="antes-e-depois__figura" data-reveal>
      <div class="comparador" data-comparador style="--pct:50%; --pos-antes:<?= e($pos['antes']) ?>; --pos-depois:<?= e($pos['depois']) ?>">
        <img class="comparador__img comparador__depois" src="<?= e(asset(ltrim($par['depois']['src'], '/'))) ?>" alt="<?= e($par['depois']['alt']) ?>"
             width="<?= (int) $par['depois']['w'] ?>" height="<?= (int) $par['depois']['h'] ?>" loading="lazy" decoding="async" draggable="false">
        <img class="comparador__img comparador__antes" src="<?= e(asset(ltrim($par['antes']['src'], '/'))) ?>" alt="<?= e($par['antes']['alt']) ?>"
             width="<?= (int) $par['antes']['w'] ?>" height="<?= (int) $par['antes']['h'] ?>" loading="lazy" decoding="async" draggable="false">
        <div class="comparador__rotulos" aria-hidden="true">
          <span class="comparador__rotulo"><?= e($t['rotulos']['antes']) ?></span>
          <span class="comparador__rotulo"><?= e($t['rotulos']['depois']) ?></span>
        </div>
        <input class="comparador__range" type="range" min="0" max="100" step="any" value="50" aria-label="<?= e($t['aria']) ?>">
        <span class="comparador__fio" aria-hidden="true">
          <span class="comparador__punho">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8.4 6.2 4.9 10l3.5 3.8M11.6 6.2l3.5 3.8-3.5 3.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </span>
      </div>
      <figcaption class="antes-e-depois__legenda"><?= e($legenda) ?></figcaption>
    </figure>

    <?php if ($objecao || $cta): ?>
      <div class="antes-e-depois__fecho m-centro">
        <?php if ($objecao): ?>
          <div class="antes-e-depois__objecao">
            <p class="antes-e-depois__pergunta"><?= e($objecao['pergunta']) ?></p>
            <p><?= e($objecao['resposta']) ?></p>
          </div>
        <?php endif; ?>
        <?php if ($cta): ?>
          <div class="antes-e-depois__cta"><?= btn_sms($cta['texto'], ['msg' => $cta['mensagem'] ?? '']) ?></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
