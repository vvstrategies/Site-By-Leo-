<?php
/** Bloco 'camadas' (assinatura do colchão): itens de cima para baixo, desenhados como pilha. */
require_once __DIR__ . '/_util.php';
$itens = array_values((array) ($b['itens'] ?? []));
$n = max(1, count($itens));
$mid = array_values((array) ($b['midia'] ?? []));
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <div class="sv-head"><?= sv_cabeca($b) ?><?= sv_paras($b) ?></div>
  <div class="sv-camadas-grade<?= $mid ? ' sv-camadas-grade--fig' : '' ?>">
    <?php if ($mid): ?><div data-reveal><?= sv_fig($mid[0], 'sv-fig--lado') ?></div><?php endif; ?>
    <div>
      <p class="sv-camadas__eixo" aria-hidden="true">De cima para baixo</p>
      <ol class="sv-camadas" data-stagger="0.12">
        <?php foreach ($itens as $i => $it): ?>
          <li class="sv-camada" style="--i:<?= $i ?>;--n:<?= $n ?>">
            <span class="sv-camada__n" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <div><h3 class="t-h3"><?= e($it['titulo'] ?? '') ?></h3><p><?= e($it['texto'] ?? '') ?></p></div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
  <div class="sv-rodape-centro"><?= sv_rodape($b) ?></div>
</section>
