<?php /** Service cards (home grid look) with the region-specific blurb. Vars: $r. */
$servicos = data('servicos');
?>
<section class="rg-secao rg-secao--tom rg-servicos" data-light aria-labelledby="rg-servicos">
  <div class="wrap">
    <header class="rg-cabeca rg-cabeca--centro" data-reveal>
      <span class="rg-filete" aria-hidden="true"></span>
      <h2 id="rg-servicos" class="t-h2 text-navy"><?= e($r['servicos_h2'] ?? 'What neighbors ask for most ' . rg_com_prep($r)) ?></h2>
      <p><?= e($r['servicos_intro'] ?? 'Services that matter most in this area. All done at your home.') ?></p>
    </header>
    <ul class="grade-servicos__grade rg-servicos__grade" data-stagger="0.08">
      <?php foreach ($r['servicos_destaque'] as $d):
          $sv = $servicos[$d['slug']] ?? null;
          $c = $sv['card'] ?? null;
          if (!$c) { continue; }
          $m = midia($c['midia']);
          $video = str_starts_with($c['midia'], 'V');
      ?>
        <li>
          <a href="<?= e(url_servico($d['slug'])) ?>" class="grade-servicos__card group">
            <?php if ($m && $video): ?>
              <video class="grade-servicos__midia" data-video-preguicoso muted loop playsinline preload="none" poster="<?= e(asset(ltrim($m['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($m['src'], '/'))) ?>" aria-hidden="true" tabindex="-1" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"></video>
            <?php elseif ($m): ?>
              <?= img(ltrim(preg_replace('/\.webp$/', '', $m['src']), '/'), '', 'grade-servicos__midia', ['sizes' => '(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw', 'attrs' => ['aria-hidden' => 'true']]) ?>
            <?php endif; ?>
            <span class="grade-servicos__corpo">
              <span class="t-h3 grade-servicos__titulo"><?= e($c['titulo']) ?></span>
              <span class="grade-servicos__frase"><?= e($d['texto'] ?? $c['frase']) ?></span>
              <span class="grade-servicos__link">View service<?= icon('chevron', 'grade-servicos__seta h-[10px] w-[17px]') ?></span>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <?= nota_gerada(array_map(fn ($d) => $servicos[$d['slug']]['card']['midia'] ?? '', $r['servicos_destaque'])) ?>
  </div>
</section>
