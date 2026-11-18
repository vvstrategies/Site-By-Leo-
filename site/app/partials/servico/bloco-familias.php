<?php
/** Bloco "familias" (persianas: lâmina, tela, tecido). Dono: P2.
 *  Recebe $b, $sv, $slug. Campos: id, kicker, titulo, paragrafos[], itens[[titulo, exemplos, acumula, limpeza]], nota, midia[ids].
 *  Tolerante a campos a mais/menos. CSS: pages/servico-p2.css (.fam-*). */
$itens = $b['itens'] ?? [];
$bid = $b['id'] ?? 'familias';
$m = !empty($b['midia'][0]) ? midia((string) $b['midia'][0]) : null;
$arq = $m && !empty($m['src']) ? ltrim(preg_replace('/\.webp$/', '', $m['src']), '/') : null;
$rotulos = ['exemplos' => 'Examples', 'acumula' => 'What builds up', 'limpeza' => 'How it is cleaned'];
// glifo de cada família (por posição): lâminas, tela, tecido
$glifos = [
    '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" d="M8 12h32M8 20h32M8 28h32M8 36h32"/></svg>',
    '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" d="M8 8h32M8 8v32M16 8v32M24 8v32M32 8v32M40 8v32M8 16h32M8 24h32M8 32h32"/></svg>',
    '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" d="M10 8c4 8-4 16 0 24s-4 8 0 8M20 8c4 8-4 16 0 24s-4 8 0 8M30 8c4 8-4 16 0 24s-4 8 0 8M40 8c4 8-4 16 0 24s-4 8 0 8"/></svg>',
];
?>
<section class="fam" id="<?= e($bid) ?>" aria-labelledby="<?= e($bid) ?>-t">
  <div class="wrap section-y">
    <div class="fam__topo<?= $arq ? ' fam__topo--foto' : '' ?>">
      <header class="fam__intro" data-reveal>
        <span class="sv-filete" aria-hidden="true"></span>
        <?php if (!empty($b['kicker'])): ?><p class="t-eyebrow text-azul"><?= e($b['kicker']) ?></p><?php endif; ?>
        <h2 id="<?= e($bid) ?>-t" class="t-h2 mt-3 text-navy"><?= e($b['titulo'] ?? '') ?></h2>
        <?php foreach (($b['paragrafos'] ?? []) as $p): ?><p class="mt-5 text-ink/72"><?= e($p) ?></p><?php endforeach; ?>
      </header>
      <?php if ($arq): ?>
      <figure class="fam__foto" data-reveal>
        <?= img($arq, $m['alt'] ?? '', 'fam__img', ['sizes' => '(min-width: 1024px) 40vw, 100vw']) ?>
      </figure>
      <?php endif; ?>
    </div>

    <ul class="fam__grade" data-stagger="0.1">
      <?php foreach ($itens as $i => $it): ?>
      <li class="fam__card">
        <span class="fam__glifo"><?= $glifos[$i % 3] ?></span>
        <h3 class="t-h3 text-navy"><?= e($it['titulo'] ?? '') ?></h3>
        <dl class="fam__dl">
          <?php foreach ($rotulos as $campo => $rot): if (empty($it[$campo])) { continue; } ?>
          <div class="fam__linha fam__linha--<?= $campo ?>">
            <dt><?= e($rot) ?></dt>
            <dd><?= e($it[$campo]) ?></dd>
          </div>
          <?php endforeach; ?>
        </dl>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php if (!empty($b['nota'])): ?><p class="fam__nota" data-reveal><?= e($b['nota']) ?></p><?php endif; ?>
  </div>
</section>
