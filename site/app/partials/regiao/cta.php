<?php /** CTA de WhatsApp com a mensagem da região; vídeo curto da PJ (carrega só ao chegar na tela; só em telas largas). Vars: $r. */
$vid = midia($r['midia']['video']);
?>
<section class="rg-cta relative isolate overflow-hidden bg-navy text-white">
  <div class="wrap rg-cta__grade">
    <div class="rg-cta__texto">
      <span class="mb-6 block h-[3px] w-10 bg-vermelho" aria-hidden="true"></span>
      <h2 class="t-h2" data-reveal="lines"><?= e($r['cta']['h2']) ?></h2>
      <p class="mt-5 max-w-[520px] text-white/85" data-reveal><?= e($r['cta']['texto']) ?></p>
      <div class="mt-9 flex" data-reveal><?= btn_wa($r['cta']['botao'] ?? 'Pedir orçamento no WhatsApp', ['msg' => $r['cta']['whatsapp'], 'tipo' => 'claro']) ?></div>
    </div>
    <?php if ($vid): ?>
      <div class="rg-cta__video" aria-hidden="true">
        <video data-video-preguicoso muted loop playsinline preload="none" poster="<?= e(asset(ltrim($vid['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($vid['src'], '/'))) ?>" tabindex="-1" width="<?= (int) $vid['w'] ?>" height="<?= (int) $vid['h'] ?>"></video>
      </div>
    <?php endif; ?>
  </div>
</section>
