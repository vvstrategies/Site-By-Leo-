<?php
/** Bloco "perguntas" (roteiro de decisão): ex. tapetes, "4 perguntas antes de molhar". Dono: P2.
 *  Recebe $b (bloco), $sv, $slug. Campos: id, kicker, titulo, paragrafos[], itens[[pergunta, texto]], nota, midia[ids].
 *  Tolerante a campos a mais/menos. CSS: pages/servico-p2.css (.perg-*). */
$itens = $b['itens'] ?? [];
$bid = $b['id'] ?? 'perguntas';
$m = !empty($b['midia'][0]) ? midia((string) $b['midia'][0]) : null;
$arq = $m && !empty($m['src']) ? ltrim(preg_replace('/\.webp$/', '', $m['src']), '/') : null;
?>
<section class="perg" id="<?= e($bid) ?>" aria-labelledby="<?= e($bid) ?>-t">
  <div class="wrap section-y">
    <header class="m-centro perg__topo" data-reveal>
      <span class="sv-filete" aria-hidden="true"></span>
      <?php if (!empty($b['kicker'])): ?><p class="t-eyebrow text-azul"><?= e($b['kicker']) ?></p><?php endif; ?>
      <h2 id="<?= e($bid) ?>-t" class="t-h2 mt-3 text-navy"><?= e($b['titulo'] ?? '') ?></h2>
      <?php foreach (($b['paragrafos'] ?? []) as $p): ?><p class="mt-5 text-ink/72"><?= e($p) ?></p><?php endforeach; ?>
    </header>

    <div class="perg__corpo<?= $arq ? ' perg__corpo--foto' : '' ?>">
      <?php if ($arq): ?>
      <figure class="perg__foto" data-reveal>
        <?= img($arq, $m['alt'] ?? '', 'perg__img', ['sizes' => '(min-width: 1024px) 40vw, 100vw']) ?>
        <figcaption class="perg__chip">Text Leo a photo of the back</figcaption>
      </figure>
      <?php endif; ?>
      <ol class="perg__lista" data-stagger="0.1">
        <?php foreach ($itens as $i => $it): ?>
        <li class="perg__item">
          <span class="perg__num" aria-hidden="true"><?= $i + 1 ?></span>
          <div class="perg__txt">
            <h3 class="t-h3 text-navy"><?= e($it['pergunta'] ?? $it['titulo'] ?? '') ?></h3>
            <p><?= e($it['texto'] ?? '') ?></p>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>

    <?php if (!empty($b['nota'])): ?><p class="perg__nota" data-reveal><?= e($b['nota']) ?></p><?php endif; ?>
    <?php if (!empty($b['link']['href'])): ?><p class="mt-6 text-center"><a class="font-semibold text-azul underline underline-offset-4" href="<?= e($b['link']['href']) ?>"><?= e($b['link']['texto'] ?? '') ?></a></p><?php endif; ?>
  </div>
</section>
