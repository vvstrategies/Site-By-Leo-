<?php
/**
 * Aviso de cookies no canto inferior direito, em liquid glass claro.
 * Começa escondido; o JS (initCookies) mostra se ainda não há escolha salva no
 * cookie bl_consent. Qualquer [data-cookie-config] reabre com as configurações.
 * A medição (GTM/GA4) vem ativa; "Ok" confirma, e em Configurações dá para recusar (para na hora).
 */
?>
<section class="cookie" role="dialog" aria-labelledby="cookie-titulo" aria-describedby="cookie-texto" data-cookie hidden>
  <div class="cookie__card liquid liquid--claro" data-liquid="28" data-liquid-blur="6">
    <h2 id="cookie-titulo" class="sr-only">Cookie notice</h2>
    <p id="cookie-texto" class="t-small">We use cookies to make the site work and to understand how it is used. You can decline analytics in Settings. Learn more in our <a href="/privacy-policy#cookies">Privacy Policy</a>.</p>

    <div class="cookie__painel" id="cookie-painel" data-cookie-painel hidden>
      <div class="cookie__opcao">
        <div>
          <p class="cookie__nome">Necessary</p>
          <p class="cookie__desc">Form security and your preferences. Always on.</p>
        </div>
        <span class="cookie__fixo">Always on</span>
      </div>
      <label class="cookie__opcao">
        <span>
          <span class="cookie__nome">Analytics</span>
          <span class="cookie__desc">Google Analytics: visit statistics. Turn off to decline.</span>
        </span>
        <input type="checkbox" role="switch" class="cookie__switch" data-cookie-analytics>
      </label>
    </div>

    <div class="cookie__acoes">
      <button type="button" class="cookie__btn" aria-expanded="false" aria-controls="cookie-painel" data-cookie-abrir>Settings</button>
      <button type="button" class="cookie__btn cookie__btn--sec" data-cookie-recusar hidden>Decline optional</button>
      <button type="button" class="cookie__btn cookie__btn--ok" data-cookie-ok>OK</button>
    </div>
  </div>
</section>
