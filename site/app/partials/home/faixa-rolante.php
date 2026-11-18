<?php
/**
 * Seção: Faixa rolante (no lugar das marcas da Riveliny) — dono: B1.
 * Itens: textos-home.php['faixa-rolante']. CSS: secoes/faixa-rolante.css · JS: data-marquee (app.js, makeLoop).
 */
$t = data('textos-home')['faixa-rolante'];
?>
<div class="faixa-rolante">
  <div class="marquee" data-marquee="40" role="region" aria-label="<?= e($t['rotulo']) ?>">
    <div class="marquee__track">
      <ul class="marquee__group">
        <?php foreach ($t['itens'] as $item): ?>
          <li class="faixa-rolante__item"><?= e($item) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
