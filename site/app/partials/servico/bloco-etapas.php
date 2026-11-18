<?php
/** Bloco 'etapas': itens [titulo, texto, midia?, quando?], numeradas. */
require_once __DIR__ . '/_util.php';
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <div class="sv-head"><?= sv_cabeca($b) ?><?= sv_paras($b) ?></div>
  <div class="sv-etapas-wrap">
    <div>
      <ol class="sv-etapas" data-stagger="0.08">
        <?php foreach (array_values((array) ($b['itens'] ?? [])) as $i => $it): $mid = $it['midia'] ?? ''; ?>
          <li class="sv-etapa">
            <span class="sv-etapa__n" aria-hidden="true"><?= $i + 1 ?></span>
            <div class="sv-etapa__corpo<?= ($mid && midia($mid)) ? ' sv-etapa__corpo--fig' : '' ?>"><div class="sv-etapa__txt">
              <?php if (!empty($it['quando'])): ?><span class="sv-etapa__quando"><?= e($it['quando']) ?></span><?php endif; ?>
              <h3 class="t-h3 text-navy"><?= e($it['titulo'] ?? '') ?></h3>
              <p><?= e($it['texto'] ?? '') ?></p></div>
              <?php if ($mid && midia($mid)): ?><?= sv_fig($mid, 'sv-fig--etapa') ?><?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
      <?= sv_rodape($b) ?>
    </div>
  </div>
</section>
