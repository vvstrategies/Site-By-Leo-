<?php
/** Bloco 'tabela' (assinatura do sofá): colunas [3], linhas [[c1,c2,c3]]. Cada linha ganha uma "amostra" de tecido em CSS. */
require_once __DIR__ . '/_util.php';
$col = array_values((array) ($b['colunas'] ?? ['', '', '']));
$mid = array_values((array) ($b['midia'] ?? []));
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <div class="sv-head"><?= sv_cabeca($b) ?><?= sv_paras($b) ?></div>
  <div class="sv-tabela-wrap" data-reveal>
    <table class="sv-tabela">
      <thead><tr><?php foreach ($col as $c): ?><th scope="col"><?= e($c) ?></th><?php endforeach; ?></tr></thead>
      <tbody>
        <?php foreach (array_values((array) ($b['linhas'] ?? [])) as $i => $l): ?>
          <tr>
            <th scope="row"><span class="sv-amostra sv-amostra--<?= $i % 6 ?>" aria-hidden="true"></span><span class="sv-tabela__nome"><?= e($l[0] ?? '') ?></span></th>
            <td data-label="<?= e($col[1] ?? '') ?>"><?= e($l[1] ?? '') ?></td>
            <td data-label="<?= e($col[2] ?? '') ?>"><?= e($l[2] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="sv-rodape-centro"><?= sv_rodape($b) ?></div>
  <?php if ($mid): ?>
    <div class="sv-par-fig" data-reveal><?php foreach (array_slice($mid, 0, 2) as $id): ?><?= sv_fig($id, 'sv-fig--par') ?><?php endforeach; ?></div>
  <?php endif; ?>
</section>
