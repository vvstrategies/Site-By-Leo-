<?php
/**
 * Seção: Regiões atendidas (no lugar de "Garantia" da Riveliny) — dono: B3 (Fase 2).
 * Pílulas com link para /limpeza-de-sofa-<slug> (app/data/regioes.php), link para /areas-atendidas.
 * Textos: app/data/textos-home.php['regioes']. CSS: assets/src/css/secoes/regioes.css.
 */
$t = data('textos-home')['regioes'] ?? [];
$titulo = $t['titulo'] ?? 'Osasco e toda a Zona Oeste de São Paulo';
$dest = $t['destaque'] ?? '';
$tituloHtml = e($titulo);
if ($dest !== '' && str_contains($titulo, $dest)) {
    $tituloHtml = str_replace(e($dest), '<strong class="font-bold text-azul">' . e($dest) . '</strong>', $tituloHtml);
}
$paragrafos = $t['paragrafos'] ?? ['O serviço é feito no seu endereço. Outras regiões são atendidas sob consulta pelo WhatsApp.'];
$caixa = $t['caixa'] ?? ['titulo' => 'Horário de atendimento', 'texto' => SITE['horario'] . '.'];
$botao = $t['botao'] ?? ['texto' => 'Ver áreas atendidas', 'href' => '/areas-atendidas'];
$regioes = data('regioes');
$foto = midia('F8');
?>
<section class="regioes relative isolate overflow-hidden bg-white" data-light>
  <div class="wrap grid gap-12 py-[72px] lg:grid-cols-[1fr_480px] lg:items-center lg:gap-16 lg:py-[110px]">
    <div class="mx-auto w-full max-w-[640px] lg:mx-0 lg:max-w-none">
      <span class="mb-5 block h-[3px] w-10 bg-vermelho max-lg:mx-auto" aria-hidden="true"></span>
      <h2 class="t-h2 text-ink max-lg:text-center" data-reveal="lines"><?= $tituloHtml ?></h2>
      <div class="mt-6 flex max-w-[600px] flex-col gap-4 text-ink/72 max-lg:mx-auto max-lg:text-center" data-reveal>
        <?php foreach ($paragrafos as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
      <?php if ($regioes): ?>
        <ul class="mt-8 flex flex-wrap gap-2 max-lg:justify-center" data-stagger="0.04" aria-label="Regiões com página própria">
          <?php foreach ($regioes as $slug => $r): $nome = (string) ($r['nome'] ?? ucwords(str_replace('-', ' ', (string) $slug))); ?>
            <li><a href="<?= e(url_regiao((string) $slug)) ?>" class="regioes__pilula" title="Limpeza de sofá <?= e(($r['prep'] ?? 'em') . ' ' . $nome) ?>"><?= e($nome) ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php $cta = $t['cta'] ?? null; ?>
      <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:flex-wrap max-lg:items-center max-lg:justify-center" data-reveal>
        <?php if ($cta): ?><?= btn_wa($cta['texto'], ['msg' => ($cta['mensagem'] ?? SITE['mensagem_wa'])]) ?><?php endif; ?>
        <?= btn($botao['texto'], $botao['href'], $cta ? ['tipo' => 'secundario', 'class' => 'regioes__btn-sec'] : []) ?>
      </div>
    </div>
    <div class="regioes__painel relative mx-auto w-full max-w-[480px] lg:mx-0" data-reveal="scale">
      <?php if ($foto): ?>
        <div class="regioes__foto">
          <?= img(preg_replace('/\.webp$/', '', ltrim($foto['src'], '/')), $foto['alt'], 'h-full w-full object-cover object-[50%_55%]', ['sizes' => '(min-width: 1024px) 480px, 92vw']) ?>
        </div>
      <?php endif; ?>
      <div class="regioes__caixa">
        <img src="<?= asset('assets/img/marca/pj-logo-circular.svg') ?>" alt="" aria-hidden="true" width="56" height="56" loading="lazy" class="size-14 flex-none">
        <div>
          <p class="t-h3 text-navy"><?= e($caixa['titulo']) ?></p>
          <p class="t-small mt-1 text-ink/72"><?= e($caixa['texto']) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
