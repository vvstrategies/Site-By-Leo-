<?php
/**
 * Seção: Regiões atendidas — B3b.
 * Pílulas com link para a página de cada cidade (app/data/regioes.php) + link para /service-areas + CTA SMS (ZIP).
 * Textos: app/data/textos-home.php['regioes']. CSS: assets/src/css/secoes/regioes.css.
 */
$t = data('textos-home')['regioes'] ?? [];
$titulo = $t['titulo'] ?? 'Orlando, Kissimmee and Greater Orlando';
$dest = $t['destaque'] ?? '';
$tituloHtml = e($titulo);
if ($dest !== '' && str_contains($titulo, $dest)) {
    $tituloHtml = str_replace(e($dest), '<strong class="font-bold text-azul">' . e($dest) . '</strong>', $tituloHtml);
}
$paragrafos = $t['paragrafos'] ?? ['We come to you. Not sure we cover your neighborhood? Text Leo and ask.'];
$caixa = $t['caixa'] ?? ['titulo' => 'Service area', 'texto' => SITE['area'] . '.'];
$botao = $t['botao'] ?? ['texto' => 'See service areas', 'href' => '/service-areas'];
$regioes = data('regioes');
$foto = midia('F06'); // foto real aprovada (quarto, extração); F08 não é aprovada
?>
<section class="regioes relative isolate overflow-hidden bg-white" data-light>
  <div class="wrap grid gap-12 py-[72px] lg:grid-cols-[1fr_480px] lg:items-center lg:gap-16 lg:py-[110px]">
    <div class="mx-auto w-full max-w-[640px] lg:mx-0 lg:max-w-none">
      <span class="mb-5 block h-[3px] w-10 bg-vermelho max-lg:mx-auto" aria-hidden="true"></span>
      <h2 class="t-h2 text-ink max-lg:text-center" data-reveal="lines"><?= $tituloHtml ?></h2>
      <div class="mt-6 flex max-w-[600px] flex-col gap-4 text-ink/72 max-lg:mx-auto max-lg:text-center" data-reveal>
        <?php foreach ($paragrafos as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
      <?php if ($regioes): $iReg = 0; ?>
        <ul class="mt-8 flex flex-wrap gap-2 max-lg:justify-center" data-stagger="0.04" aria-label="Areas with their own page">
          <?php foreach ($regioes as $slug => $r): $nome = (string) ($r['nome'] ?? ucwords(str_replace('-', ' ', (string) $slug))); ?>
            <li><a href="<?= e(url_regiao((string) $slug)) ?>" class="regioes__pilula" title="Carpet cleaning <?= e(($r['prep'] ?? 'in') . ' ' . $nome) ?>"><?= e($nome) ?></a></li>
            <?php if (++$iReg === 4 && count($regioes) > 4): ?><li class="hidden basis-full sm:-mb-2 sm:block" role="presentation" aria-hidden="true"></li><?php endif; ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php $cta = $t['cta'] ?? null; ?>
      <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:flex-wrap max-lg:items-center max-lg:justify-center" data-reveal>
        <?php if ($cta): ?><?= btn_sms($cta['texto'], ['msg' => ($cta['mensagem'] ?? SITE['mensagem_sms'])]) ?><?php endif; ?>
        <?= btn($botao['texto'], $botao['href'], $cta ? ['tipo' => 'secundario', 'class' => 'regioes__btn-sec'] : []) ?>
      </div>
    </div>
    <div class="regioes__painel relative mx-auto w-full max-w-[480px] lg:mx-0" data-reveal="scale">
      <?php if ($foto): ?>
        <div class="regioes__foto">
          <?= img(preg_replace('/\.webp$/', '', ltrim($foto['src'], '/')), $foto['alt'], 'h-full w-full object-cover object-[50%_60%]', ['sizes' => '(min-width: 1024px) 480px, 92vw']) ?>
        </div>
      <?php endif; ?>
      <div class="regioes__caixa">
        <img src="<?= asset('assets/img/marca/by-leo-quadrada.svg') ?>" alt="" aria-hidden="true" width="56" height="56" loading="lazy" class="size-14 flex-none">
        <div>
          <p class="t-h3 text-navy"><?= e($caixa['titulo']) ?></p>
          <p class="t-small mt-1 text-ink/72"><?= e($caixa['texto']) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
