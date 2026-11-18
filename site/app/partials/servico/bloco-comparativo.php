<?php
/** Bloco 'comparativo': colunas [situação, sem, com]; linhas [[situação, sem, com]]. */
require_once __DIR__ . '/_util.php';
$col = array_values((array) ($b['colunas'] ?? ['', '', '']));
$mid = array_values((array) ($b['midia'] ?? []));
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <div class="sv-head"><?= sv_cabeca($b) ?><?= sv_paras($b) ?></div>
  <div class="sv-comp-grade<?= $mid ? ' sv-comp-grade--fig' : '' ?>">
    <div class="sv-comp" data-reveal>
      <table class="sv-comp__t">
        <thead><tr><th scope="col"><?= e($col[0] ?? '') ?></th><th scope="col" class="sv-sem"><?= sv_ico('x') ?><?= e($col[1] ?? '') ?></th><th scope="col" class="sv-com"><?= sv_ico('check') ?><?= e($col[2] ?? '') ?></th></tr></thead>
        <tbody>
          <?php foreach ((array) ($b['linhas'] ?? []) as $l): ?>
            <tr>
              <th scope="row"><?= e($l[0] ?? '') ?></th>
              <td class="sv-sem" data-label="<?= e($col[1] ?? '') ?>"><?= e($l[1] ?? '') ?></td>
              <td class="sv-com" data-label="<?= e($col[2] ?? '') ?>"><?= e($l[2] ?? '') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ($mid): ?><div class="sv-comp-grade__midia" data-reveal><?= sv_fig($mid[0], 'sv-fig--topo') ?></div><?php endif; ?>
  </div>
  <div class="sv-rodape-centro"><?= sv_rodape($b) ?></div>
</section>
