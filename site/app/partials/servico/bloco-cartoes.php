<?php
/** Bloco 'cartoes': itens [titulo, texto, sujeira?, cuidado?, midia?]. */
require_once __DIR__ . '/_util.php';
$itensC = (array) ($b['itens'] ?? []);
$comMid = count(array_filter($itensC, fn ($x) => !empty($x['midia']) && midia($x['midia'])));
$mix = $comMid > 0 && $comMid < count($itensC);
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <div class="sv-head"><?= sv_cabeca($b) ?><?= sv_paras($b) ?></div>
  <ul class="sv-cards sv-cards--n<?= count($itensC) ?><?= $mix ? ' sv-cards--mix' : '' ?>" data-stagger="0.07">
    <?php foreach ((array) ($b['itens'] ?? []) as $it): $mid = $it['midia'] ?? ''; ?>
      <li class="sv-card">
        <?php if (!$mix && $mid && midia($mid)): ?><div class="sv-card__fig"><?= sv_midia($mid, ['pos' => $mid === 'F11' ? '50% 88%' : '50% 45%', 'class' => 'sv-card__m', 'sizes' => '(min-width: 1024px) 30vw, 90vw']) ?></div><?php endif; ?>
        <div class="sv-card__corpo">
          <h3 class="t-h3 text-navy"><?= e($it['titulo'] ?? '') ?></h3>
          <?php if (!empty($it['texto'])): ?><p><?= e($it['texto']) ?></p><?php endif; ?>
          <?php if (!empty($it['sujeira']) || !empty($it['cuidado'])): ?>
            <dl class="sv-card__dl">
              <?php if (!empty($it['sujeira'])): ?><div><dt>What shows up</dt><dd><?= e($it['sujeira']) ?></dd></div><?php endif; ?>
              <?php if (!empty($it['cuidado'])): ?><div><dt>The care</dt><dd><?= e($it['cuidado']) ?></dd></div><?php endif; ?>
            </dl>
          <?php endif; ?>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="sv-rodape-centro"><?= sv_rodape($b) ?></div>
</section>
