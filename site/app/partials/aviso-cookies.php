<?php
/**
 * Aviso de cookies (LGPD) no canto inferior direito, em liquid glass claro.
 * Começa escondido; o JS (initCookies) mostra se ainda não há escolha salva no
 * cookie pj_consent. Qualquer [data-cookie-config] reabre com as configurações.
 * A medição (GTM/GA4) vem ativa; "Ok" confirma, e em Configurações dá para recusar (para na hora).
 */
?>
<section class="cookie" role="dialog" aria-labelledby="cookie-titulo" aria-describedby="cookie-texto" data-cookie hidden>
  <div class="cookie__card liquid liquid--claro" data-liquid="28" data-liquid-blur="6">
    <h2 id="cookie-titulo" class="sr-only">Aviso de cookies</h2>
    <p id="cookie-texto" class="t-small">Usamos cookies para o site funcionar e para entender como ele é usado. Você pode recusar a medição em Configurações. Saiba mais na <a href="/politica-de-privacidade#cookies">Política de Privacidade</a>.</p>

    <div class="cookie__painel" id="cookie-painel" data-cookie-painel hidden>
      <div class="cookie__opcao">
        <div>
          <p class="cookie__nome">Necessários</p>
          <p class="cookie__desc">Segurança do formulário e suas preferências. Sempre ativos.</p>
        </div>
        <span class="cookie__fixo">Ativos</span>
      </div>
      <label class="cookie__opcao">
        <span>
          <span class="cookie__nome">Medição de audiência</span>
          <span class="cookie__desc">Google Analytics: estatísticas de visitas. Desligue para recusar.</span>
        </span>
        <input type="checkbox" role="switch" class="cookie__switch" data-cookie-analytics>
      </label>
    </div>

    <div class="cookie__acoes">
      <button type="button" class="cookie__btn" aria-expanded="false" aria-controls="cookie-painel" data-cookie-abrir>Configurações</button>
      <button type="button" class="cookie__btn cookie__btn--sec" data-cookie-recusar hidden>Recusar opcionais</button>
      <button type="button" class="cookie__btn cookie__btn--ok" data-cookie-ok>Ok</button>
    </div>
  </div>
</section>
