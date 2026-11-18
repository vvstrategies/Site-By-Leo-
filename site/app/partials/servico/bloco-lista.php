<?php
/** Bloco 'lista': itens [titulo, texto]. Com mídia: topo em 2 colunas (texto | mídia) + lista em grade abaixo; sem mídia: cabeça
 *  centralizada + lista em grade. Assim nenhuma coluna termina muito antes da outra (D6). */
require_once __DIR__ . '/_util.php';
$mid = array_values(array_filter((array) ($b['midia'] ?? []), fn ($id) => sv_midia($id) !== ''));
$itens = (array) ($b['itens'] ?? []);
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <?php if ($mid): ?>
    <div class="sv-topo">
      <div class="sv-topo__texto"><?= sv_cabeca($b) ?><div class="sv-paras-side"><?= sv_paras($b) ?></div></div>
      <div class="sv-topo__midia" data-reveal><?= sv_fig($mid[0], 'sv-fig--topo') ?></div>
    </div>
  <?php else: ?>
    <div class="sv-head"><?= sv_cabeca($b) ?><?= sv_paras($b) ?></div>
  <?php endif; ?>
  <ul class="sv-lista sv-lista--grade" data-stagger="0.07">
    <?php foreach ($itens as $it): ?>
      <li class="sv-lista__item">
        <span class="sv-lista__marca"><?= sv_ico('check') ?></span>
        <div><h3 class="sv-lista__t"><?= e($it['titulo'] ?? '') ?></h3><p><?= e($it['texto'] ?? '') ?></p></div>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="sv-rodape-centro"><?= sv_rodape($b) ?></div>
</section>
