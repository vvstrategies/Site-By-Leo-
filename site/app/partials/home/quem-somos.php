<?php
/**
 * Seção: Quem somos (no lugar de "Quatro décadas" da Riveliny) — B3b.
 * Texto gigante vazado "BY LEO" + retrato do Leo (F22, logo BY LEO na polo) e F15 (sectional em extração) + cartão branco.
 * Sem selo de nota Google (pendente: Leo confirmar). Fotos vêm de textos-home['quem-somos']['midia'].
 * Textos: app/data/textos-home.php['quem-somos']. CSS: assets/src/css/secoes/quem-somos.css.
 */
$t = data('textos-home')['quem-somos'] ?? [];
$vazado = $t['vazado'] ?? 'BY LEO';
$titulo = $t['titulo'] ?? 'Carpet and upholstery care, done personally by Leo';
$dest = $t['destaque'] ?? '';
$tituloHtml = e($titulo);
if ($dest !== '' && str_contains($titulo, $dest)) {
    $tituloHtml = str_replace(e($dest), '<strong class="font-bold text-azul">' . e($dest) . '</strong>', $tituloHtml);
}
$texto = $t['texto'] ?? 'BY LEO is Leo Barros Guimaraes, who cleans carpet and upholstery at your home in Orlando, Kissimmee and Greater Orlando, FL.';
$selos = $t['selos'] ?? [];
$botao = $t['botao'] ?? ['texto' => 'Meet Leo', 'href' => '/about'];
$ids = $t['midia'] ?? ['F22', 'F15'];
$f6 = midia($ids[0] ?? 'F22');
$f2 = midia($ids[1] ?? 'F15');
$semExt = static fn (array $m): string => preg_replace('/\.webp$/', '', ltrim($m['src'], '/'));
$partes = preg_split('/\s+/', trim($vazado)) ?: [$vazado];
?>
<section class="quem-somos relative isolate overflow-hidden bg-white" data-parallax-root>
  <div class="wrap relative py-[72px] xl:grid xl:min-h-[820px] xl:grid-cols-[1fr_620px] xl:items-center xl:gap-10 xl:py-[100px]">
    <div class="quem-somos__palco relative mx-auto w-full max-w-[560px] xl:mx-0 xl:max-w-none">
      <p class="quem-somos__vazado" aria-hidden="true">
        <?php foreach ($partes as $p): ?><span><?= e($p) ?></span><?php endforeach; ?>
      </p>
      <?php if ($f6): ?>
        <div class="quem-somos__foto quem-somos__foto--f6" data-reveal="scale">
          <?= img($semExt($f6), $f6['alt'], 'h-full w-full object-cover object-[50%_22%]', ['sizes' => '(min-width: 1024px) 440px, 78vw']) ?>
        </div>
      <?php endif; ?>
      <?php if ($f2): ?>
        <div class="quem-somos__foto quem-somos__foto--f2" data-reveal="scale">
          <?= img($semExt($f2), $f2['alt'], 'h-full w-full object-cover object-[50%_45%]', ['sizes' => '(min-width: 1024px) 240px, 44vw']) ?>
        </div>
      <?php endif; ?>
      <img src="<?= asset('assets/img/marca/by-leo-quadrada.svg') ?>" alt="" aria-hidden="true" class="quem-somos__selo" width="120" height="120" loading="lazy">
    </div>
    <div class="quem-somos__cartao relative rounded-[32px] bg-white px-6 pb-10 pt-10 shadow-[0_4px_24px_color-mix(in_srgb,var(--color-navy-950)_14%,transparent)] md:px-[64px] md:pb-12 md:pt-14 xl:rounded-xl3" data-reveal="scale">
      <span class="mb-5 block h-[3px] w-10 bg-vermelho max-xl:mx-auto" aria-hidden="true"></span>
      <h2 class="t-h2 text-ink max-xl:text-center" data-reveal="lines"><?= $tituloHtml ?></h2>
      <p class="mt-6 max-w-[520px] text-ink/72 max-xl:mx-auto max-xl:text-center"><?= e($texto) ?></p>
      <ul class="mt-8 flex max-w-[507px] flex-col gap-3 max-xl:mx-auto" data-stagger>
        <?php foreach ($selos as $i => $selo): ?>
          <li class="flex h-[72px] items-center gap-5 rounded-card border border-azul px-6 text-azul md:pl-10">
            <?= $i === 0 ? icon('sms', 'size-[30px] flex-none') : icon('selo-excelencia', 'size-[34px] flex-none') ?><span class="t-h3"><?= e($selo) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="mt-10 flex justify-center"><?= btn($botao['texto'], $botao['href']) ?></div>
    </div>
  </div>
</section>
