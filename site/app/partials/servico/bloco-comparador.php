<?php
/** Bloco 'comparador': par (id em midia.php) + legenda. Usa modulos/comparador.js e .comparador* da home. */
require_once __DIR__ . '/_util.php';
$par = null;
foreach (data('midia')['pares'] as $p) { if ($p['id'] === ($b['par'] ?? '')) { $par = $p; break; } }
if (!$par) { return; }
$real = ($par['origem'] ?? '') === 'pj';
$leg = (string) ($b['legenda'] ?? '');
$src = static fn (array $x): string => e(asset(ltrim($x['src'], '/')));
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <div class="sv-split sv-split--fig sv-split--comp">
    <div class="sv-side">
      <?= sv_cabeca($b) ?>
      <?= sv_paras($b) ?>
      <?= sv_rodape($b) ?>
    </div>
    <figure class="sv-comparador" data-reveal>
      <div class="comparador" data-comparador style="--pct:50%">
        <img class="comparador__img comparador__depois" src="<?= $src($par['depois']) ?>" alt="<?= e($par['depois']['alt']) ?>" width="<?= (int) $par['depois']['w'] ?>" height="<?= (int) $par['depois']['h'] ?>" loading="lazy" decoding="async" draggable="false">
        <img class="comparador__img comparador__antes" src="<?= $src($par['antes']) ?>" alt="<?= e($par['antes']['alt']) ?>" width="<?= (int) $par['antes']['w'] ?>" height="<?= (int) $par['antes']['h'] ?>" loading="lazy" decoding="async" draggable="false">
        <div class="comparador__rotulos" aria-hidden="true"><span class="comparador__rotulo">Antes</span><span class="comparador__rotulo">Depois</span></div>
        <input class="comparador__range" type="range" min="0" max="100" step="any" value="50" aria-label="Arraste para comparar o antes e o depois">
        <span class="comparador__fio" aria-hidden="true"><span class="comparador__punho"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8.4 6.2 4.9 10l3.5 3.8M11.6 6.2l3.5 3.8-3.5 3.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span>
      </div>
      <?php if ($leg !== ''): ?><figcaption class="sv-comparador__leg"><?= e($leg) ?></figcaption><?php endif; ?>
    </figure>
  </div>
</section>
