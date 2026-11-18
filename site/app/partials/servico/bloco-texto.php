<?php
/** Bloco 'texto' (também fallback). Com mídia: texto à esquerda, mídia à direita na mesma altura (sv-topo). Sem mídia: cabeça sticky + parágrafos. */
require_once __DIR__ . '/_util.php';
$mid = array_values(array_filter((array) ($b['midia'] ?? []), fn ($id) => sv_midia($id) !== ''));
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <?php if ($mid): ?>
    <div class="sv-topo sv-topo--texto">
      <div class="sv-topo__texto">
        <?= sv_cabeca($b) ?>
        <div class="sv-paras-side"><?= sv_paras($b) ?></div>
        <?= sv_rodape($b) ?>
      </div>
      <div class="sv-topo__midia" data-reveal><?= sv_fig($mid[0], 'sv-fig--topo') ?></div>
    </div>
  <?php else: ?>
    <div class="sv-texto-centro<?= ($b['id'] ?? '') === 'empresas' ? ' sv-texto-centro--card' : '' ?>">
      <div class="sv-head"><?= sv_cabeca($b) ?></div>
      <div class="sv-texto-centro__corpo">
        <?= sv_paras($b) ?>
        <?= sv_rodape($b) ?>
      </div>
    </div>
  <?php endif; ?>
</section>
