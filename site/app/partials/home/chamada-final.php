<?php
/**
 * Seção: Chamada final (fecho centralizado da Riveliny) — dono: B3 (Fase 2).
 * Textos: app/data/textos-home.php['chamada-final']. CSS: assets/src/css/secoes/chamada-final.css.
 */
$t = data('textos-home')['chamada-final'] ?? [];
$titulo = $t['titulo'] ?? 'Seu ambiente. Nosso cuidado.';
$dest = $t['destaque'] ?? '';
$tituloHtml = e($titulo);
if ($dest !== '' && str_contains($titulo, $dest)) {
    $tituloHtml = str_replace(e($dest), '<strong class="font-bold">' . e($dest) . '</strong>', $tituloHtml);
}
$b = $t['botao'] ?? ['texto' => SITE['cta_sms'], 'mensagem' => SITE['mensagem_sms']];
?>
<section class="chamada-final relative isolate overflow-hidden bg-navy text-white">
  <img src="<?= asset('assets/img/deco/curvas.svg') ?>" alt="" aria-hidden="true" class="pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[1151px] w-[2305px] max-w-none -translate-x-1/2 -translate-y-1/2 opacity-60" width="2305" height="1151" loading="lazy">
  <div class="wrap pb-[72px] pt-[88px] text-center lg:pb-[110px] lg:pt-[128px]">
    <span class="mx-auto mb-6 block h-[3px] w-10 bg-vermelho" aria-hidden="true"></span>
    <h2 class="t-h2 mx-auto max-w-[880px] lg:max-w-none" data-reveal="lines"><?= $tituloHtml ?></h2>
    <?php if (!empty($t['texto'])): ?><p class="mx-auto mt-6 max-w-[560px] text-white/80" data-reveal><?= e($t['texto']) ?></p><?php endif; ?>
    <div class="mt-10 flex justify-center" data-reveal><?= btn_sms($b['texto'], ['msg' => $b['mensagem'] ?? SITE['mensagem_sms'], 'tipo' => 'claro']) ?></div>
    <?php if (!empty($t['assinatura'])): ?><p class="t-small mt-8 text-white/60" data-reveal><?= e($t['assinatura']) ?></p><?php endif; ?>
  </div>
</section>
