<?php /** Links para as outras regiões atendidas. Vars: $slug, $todas. */ ?>
<section class="rg-secao rg-secao--curta" data-light aria-labelledby="rg-outras">
  <div class="wrap">
    <header class="rg-cabeca rg-cabeca--centro" data-reveal>
      <h2 id="rg-outras" class="t-h3 text-navy">Other areas we serve</h2>
    </header>
    <ul class="rg-pilulas" data-reveal>
      <?php foreach ($todas as $s => $o): if ($s === $slug) { continue; } ?>
        <li><a href="<?= e(url_regiao($s)) ?>"><?= e($o['nome']) ?></a></li>
      <?php endforeach; ?>
      <li><a href="/service-areas" class="rg-pilulas__todas">All service areas</a></li>
    </ul>
  </div>
</section>
