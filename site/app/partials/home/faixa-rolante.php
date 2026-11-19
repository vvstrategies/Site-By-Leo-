<?php
/**
 * Seção: Faixa rolante — dono: B1.
 * Itens: textos-home.php['faixa-rolante']. CSS: secoes/faixa-rolante.css · JS: data-marquee (app.js, makeLoop).
 * PROTÓTIPO (ajustes 19/11): /?faixa=a (preto + brilho branco sutil, letras douradas) e /?faixa=b (preto + brilho
 * dourado sutil, letras brancas). Sem parâmetro = versão atual (off-white).
 */
$t = data('textos-home')['faixa-rolante'];
$variante = in_array($_GET['faixa'] ?? '', ['a', 'b'], true) ? $_GET['faixa'] : '';
?>
<div class="faixa-rolante<?= $variante ? ' faixa-rolante--escura faixa-rolante--' . $variante : '' ?>">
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
