<?php
/**
 * Seção: Faixa rolante — dono: B1.
 * Itens: textos-home.php['faixa-rolante']. CSS: secoes/faixa-rolante.css · JS: data-marquee (app.js, makeLoop).
 * Versão escolhida pelo João em 19/11 (protótipo B): fundo preto com brilho dourado sutil, letras brancas, pontos dourados.
 */
$t = data('textos-home')['faixa-rolante'];
?>
<div class="faixa-rolante faixa-rolante--escura faixa-rolante--b">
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
