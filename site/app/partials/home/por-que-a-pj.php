<?php
/**
 * Seção: Por que o BY LEO (no lugar do "Laboratório" da Riveliny).
 * Fundo: .secao-preta (components.css; gradiente preto nítido, sem imagem). É a ÚNICA faixa preta do grupo de seções.
 * Textos: textos-home.php['por-que-a-pj'] (chave mantida). CSS: assets/src/css/secoes/por-que-a-pj.css.
 */
$t = data('textos-home')['por-que-a-pj'];
$destaque = $t['destaque'] ?? '';
$titulo = e($t['titulo']);
if ($destaque !== '' && str_contains($t['titulo'], $destaque)) {
    $titulo = str_replace(e($destaque), '<strong class="font-bold">' . e($destaque) . '</strong><br class="max-lg:hidden">', $titulo);
}
$svg = static fn (string $d): string => '<svg class="por-que-a-pj__ico size-[48px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
$icones = [
    $svg('<circle cx="12" cy="8" r="3.6"/><path d="M4.5 20c.6-3.8 3.6-6 7.5-6s6.9 2.2 7.5 6"/>'), // dono / pessoa
    $svg('<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>'),                                                                              // pontual
    $svg('<path d="M3.5 12.2V4.5a1 1 0 0 1 1-1h7.7a1 1 0 0 1 .7.3l7.6 7.6a1 1 0 0 1 0 1.4l-7.4 7.4a1 1 0 0 1-1.4 0l-7.6-7.6a1 1 0 0 1-.3-.7z"/><circle cx="8.2" cy="8.2" r="1.2"/>'),                  // preço claro
];
?>
<section class="por-que-a-pj secao-preta" aria-labelledby="por-que-titulo">
  <div class="wrap grid items-center gap-12 py-[72px] lg:grid-cols-[1fr_620px] lg:gap-16 lg:py-[110px]">
    <div class="m-centro max-w-[620px]">
      <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="mb-6 h-[5px] w-[169px] max-lg:mx-auto">
      <?php if (!empty($t['kicker'])): ?><p class="t-eyebrow kicker"><?= e($t['kicker']) ?></p><?php endif; ?>
      <h2 id="por-que-titulo" class="t-h2 <?= !empty($t['kicker']) ? 'mt-3' : '' ?>" data-reveal="lines"><?= $titulo ?></h2>
      <p class="mt-6 max-w-[580px]" data-reveal><?= e($t['texto']) ?></p>
      <div class="mt-10 flex flex-col items-center gap-3 sm:flex-row sm:flex-wrap lg:items-start" data-reveal>
        <?php $cta = $t['cta'] ?? null; if ($cta): ?><?= btn_sms($cta['texto'], ['msg' => $cta['mensagem'] ?? '']) ?><?php endif; ?>
        <?= btn($t['botao']['texto'], $t['botao']['href'], ['tipo' => 'secundario']) ?>
      </div>
    </div>
    <ul class="flex flex-col gap-4" data-stagger="0.12">
      <?php foreach ($t['cartoes'] as $i => $c): ?>
        <li class="por-que-a-pj__cartao rounded-card px-6 py-7 md:px-10">
          <?= $icones[$i] ?? '' ?>
          <h3 class="t-h3 mt-4"><?= e($c['titulo']) ?></h3>
          <p class="mt-2 max-w-[520px]"><?= e($c['texto']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
