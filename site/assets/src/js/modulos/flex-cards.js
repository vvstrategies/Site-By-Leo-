/**
 * Flex cards (seção-assinatura da home, app/partials/home/impermeabilizacao.php).
 *
 * Contrato:
 *   <ul data-flex-cards>
 *     <li class="fc__card is-ativa" data-fc-item data-video-slot>
 *       … <button data-fc-btn aria-expanded="true" aria-controls="…"></button> …
 *     </li>
 *   </ul>
 *
 * - Clique (ou Enter/Espaço) num painel o torna o único com `.is-ativa` e atualiza aria-expanded.
 * - Setas (←/→/↑/↓), Home e End movem o foco para o painel vizinho e o abrem.
 * - Sem JS, o 1º painel já vem com `.is-ativa` no HTML. O vídeo do painel ativo toca via video-preguicoso.js
 *   (o <li> é o data-video-slot; a troca de classe basta).
 * - A animação é só CSS (respeita prefers-reduced-motion lá).
 */
export function init() {
  document.querySelectorAll('[data-flex-cards]').forEach((lista) => {
    if (lista._fc) return;
    lista._fc = true;
    const itens = Array.from(lista.querySelectorAll('[data-fc-item]'));
    const botoes = itens.map((it) => it.querySelector('[data-fc-btn]'));

    const ativar = (alvo) => {
      itens.forEach((it, i) => {
        const on = i === alvo;
        it.classList.toggle('is-ativa', on);
        botoes[i]?.setAttribute('aria-expanded', on ? 'true' : 'false');
      });
    };

    botoes.forEach((b, i) => {
      if (!b) return;
      b.addEventListener('click', () => ativar(i));
      b.addEventListener('keydown', (ev) => {
        const ult = botoes.length - 1;
        let j = null;
        if (ev.key === 'ArrowRight' || ev.key === 'ArrowDown') j = i === ult ? 0 : i + 1;
        else if (ev.key === 'ArrowLeft' || ev.key === 'ArrowUp') j = i === 0 ? ult : i - 1;
        else if (ev.key === 'Home') j = 0;
        else if (ev.key === 'End') j = ult;
        if (j === null) return;
        ev.preventDefault();
        botoes[j].focus({ preventScroll: true });
        ativar(j);
      });
    });
  });
}
