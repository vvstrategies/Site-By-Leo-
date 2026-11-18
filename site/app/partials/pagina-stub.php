<?php
/**
 * Página provisória (esqueleto da Fundação, F0). Hero azul-marinho + bloco branco com links.
 * As páginas reais (Fase 3) substituem o uso deste partial.
 * Variáveis: $eyebrow, $titulo (HTML permitido: <strong>), $resumo, $links ([[href, rótulo], ...]),
 * $conteudo (HTML opcional dentro do bloco branco).
 */
$links = $links ?? [];
?>
<section class="pagina-hero relative isolate overflow-hidden bg-navy text-white" data-hero>
  <div class="pagina-hero__fundo absolute inset-0 -z-10" aria-hidden="true"></div>
  <div class="wrap pb-16 pt-36 lg:pb-[100px] lg:pt-[180px]">
    <div class="max-w-[760px]">
      <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="h-[5px] w-[120px] max-lg:mx-auto" data-hero-item>
      <p class="t-eyebrow mt-6 text-white/75" data-hero-item><?= e($eyebrow ?? '') ?></p>
      <h1 class="t-h1 mt-4" data-hero-item data-split="lines"><?= $titulo ?></h1>
      <?php if (!empty($resumo)): ?><p class="mt-6 max-w-[560px] text-white/90" data-hero-item><?= e($resumo) ?></p><?php endif; ?>
      <div class="mt-10 flex flex-wrap gap-4" data-hero-item><?= btn_wa('Pedir orçamento') ?></div>
    </div>
  </div>
</section>

<section class="bg-white" data-light>
  <div class="wrap section-y">
    <?php if (!empty($conteudo)): ?><div class="max-w-[760px] text-ink/80"><?= $conteudo ?></div><?php endif; ?>
    <?php if ($links): ?>
      <ul class="pagina-links mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($links as [$href, $rotulo]): ?>
          <li><a href="<?= e($href) ?>" class="pagina-links__item"><span><?= e($rotulo) ?></span><?= icon('chevron-sm', 'h-3 w-3 rotate-90 flex-none') ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>
