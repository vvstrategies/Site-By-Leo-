<?php /** Bairros e cidades próximos (link quando a vizinha tem página própria). Vars: $r. */
$mapa = rg_nomes_para_slug();
?>
<section class="rg-secao rg-secao--tom rg-secao--curta" data-light aria-labelledby="rg-proximos">
  <div class="wrap">
    <header class="rg-cabeca rg-cabeca--centro" data-reveal>
      <h2 id="rg-proximos" class="t-h3 text-navy">Também atendemos perto <?= e(rg_de($r)) ?></h2>
    </header>
    <ul class="rg-pilulas" data-reveal>
      <?php foreach ($r['bairros_proximos'] as $b): ?>
        <li><?php if (isset($mapa[$b])): ?><a href="<?= e(url_regiao($mapa[$b])) ?>"><?= e($b) ?></a><?php else: ?><span><?= e($b) ?></span><?php endif; ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
