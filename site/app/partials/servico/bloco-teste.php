<?php
/** Bloco 'teste' (assinatura da impermeabilização): itens [titulo, texto, midia]. Itens seguidos com a mesma mídia
 *  dividem um único vídeo (sem repetir V15 duas vezes); numeração corrida 1..N. */
require_once __DIR__ . '/_util.php';
$grupos = [];
foreach (array_values((array) ($b['itens'] ?? [])) as $i => $it) {
    $m = $it['midia'] ?? '';
    $k = count($grupos) - 1;
    if ($k >= 0 && $grupos[$k]['m'] === $m) { $grupos[$k]['itens'][$i] = $it; } else { $grupos[] = ['m' => $m, 'itens' => [$i => $it]]; }
}
?>
<section class="wrap section-y" id="<?= e($b['id'] ?? '') ?>">
  <div class="sv-head"><?= sv_cabeca($b) ?><?= sv_paras($b) ?></div>
  <div class="sv-teste" data-stagger="0.15">
    <?php foreach ($grupos as $g): ?>
      <article class="sv-teste__grupo">
        <?php if ($g['m'] && midia($g['m'])): ?><?= sv_fig($g['m'], 'sv-fig--teste') ?><?php endif; ?>
        <ol class="sv-teste__passos">
          <?php foreach ($g['itens'] as $i => $it): ?>
            <li><span class="sv-teste__n" aria-hidden="true"><?= $i + 1 ?></span><div><h3 class="t-h3 text-navy"><?= e($it['titulo'] ?? '') ?></h3><p><?= e($it['texto'] ?? '') ?></p></div></li>
          <?php endforeach; ?>
        </ol>
      </article>
    <?php endforeach; ?>
  </div>
  <div class="sv-rodape-centro"><?= sv_rodape($b) ?></div>
</section>
