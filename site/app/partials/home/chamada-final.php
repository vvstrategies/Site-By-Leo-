<?php
/**
 * Seção: Chamada final (fecho centralizado da Riveliny) — B3b. É a seção PRETA do grupo 2: classe .secao-preta (components.css).
 * Textos: app/data/textos-home.php['chamada-final']. CSS: assets/src/css/secoes/chamada-final.css. Canais: SMS (principal) e ligação.
 */
$t = data('textos-home')['chamada-final'] ?? [];
$titulo = $t['titulo'] ?? 'Text Leo a photo and get your quote by text';
$dest = $t['destaque'] ?? '';
$tituloHtml = e($titulo);
if ($dest !== '' && str_contains($titulo, $dest)) {
    $tituloHtml = str_replace(e($dest), '<strong class="font-bold">' . e($dest) . '</strong>', $tituloHtml);
}
$b = $t['botao'] ?? ['texto' => SITE['cta_sms'], 'mensagem' => SITE['mensagem_sms']];
?>
<section class="chamada-final secao-preta overflow-hidden">
  <div class="wrap pb-[72px] pt-[88px] text-center lg:pb-[110px] lg:pt-[128px]">
    <span class="mx-auto mb-6 block h-[3px] w-10 bg-vermelho" aria-hidden="true"></span>
    <h2 class="t-h2 mx-auto max-w-[880px] lg:max-w-none" data-reveal="lines"><?= $tituloHtml ?></h2>
    <?php if (!empty($t['texto'])): ?><p class="mx-auto mt-6 max-w-[560px] text-white/80" data-reveal><?= e($t['texto']) ?></p><?php endif; ?>
    <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row" data-reveal>
      <?= btn_sms($b['texto'], ['msg' => $b['mensagem'] ?? SITE['mensagem_sms'], 'tipo' => 'claro']) ?>
      <?= btn_tel('', ['tipo' => 'secundario']) ?>
    </div>
    <?php if (!empty($t['assinatura'])): ?><p class="t-small mt-8 !text-white/60" data-reveal><?= e($t['assinatura']) ?></p><?php endif; ?>
  </div>
</section>
