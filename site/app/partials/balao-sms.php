<?php
/**
 * Balão flutuante de SMS (global, canto inferior direito).
 * Começa escondido e surge ao chegar em "Meet Leo" (home) ou depois de ~1 tela de rolagem (demais páginas):
 * entra como pílula "Text Leo", depois de 2 s recolhe para o quadrado e a bolha de mensagem sai do celular.
 * Hover (desktop) reabre a pílula. Só SMS (nunca WhatsApp). Sem JS: fica visível já no estado recolhido.
 * CSS: assets/src/css/secoes/balao-sms.css · JS: assets/src/js/modulos/balao-sms.js
 */
?>
<a class="balao" href="<?= e(sms(SITE['mensagem_sms'])) ?>" aria-label="Text Leo for a free quote" data-balao>
  <span class="balao__icone" aria-hidden="true">
    <svg class="balao__fone" viewBox="0 0 20 32" fill="none"><rect x="1.25" y="1.25" width="17.5" height="29.5" rx="4" stroke="currentColor" stroke-width="2.2"/><path d="M8 26.5h4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
    <span class="balao__bolha"><i></i><i></i><i></i></span>
  </span>
  <span class="balao__rotulo" aria-hidden="true"><span>Text Leo</span></span>
</a>
