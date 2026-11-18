/**
 * FAQ da home — dono: B3.
 * Estado único (item ativo) para dois layouts:
 *  - mobile/tablet (< 1024px): acordeão, cada item abre o próprio painel (CSS: grid-template-rows 0fr -> 1fr);
 *  - desktop (>= 1024px): lista de perguntas + painel único ao lado, com todas as respostas empilhadas na
 *    mesma célula (altura reservada = a maior resposta), então abrir uma pergunta não move nada na página.
 * Várias instâncias por página: cada [data-faq="<id>"] tem estado próprio (ids dos painéis: <id>-p-N e <id>-d-N).
 * Marcação: [data-faq] > [data-faq-item] > button[aria-expanded], .faq__m (painel mobile);
 *           [data-faq-resposta] = respostas do painel desktop (mesma ordem).
 */
export function init() {
  document.querySelectorAll('[data-faq]').forEach((root) => {
    const itens = [...root.querySelectorAll('[data-faq-item]')];
    const respostas = [...root.querySelectorAll('[data-faq-resposta]')];
    const id = root.dataset.faq || 'faq';
    const mql = window.matchMedia('(min-width: 1024px)');
    let ativo = mql.matches ? 0 : -1;
    const render = () => {
      itens.forEach((it, i) => {
        const aberto = i === ativo;
        const btn = it.querySelector('[aria-expanded]');
        btn.setAttribute('aria-expanded', String(aberto));
        btn.setAttribute('aria-controls', `${id}-${mql.matches ? 'd' : 'p'}-${i}`);
        it.classList.toggle('is-open', aberto);
      });
      respostas.forEach((r, i) => r.classList.toggle('is-ativa', i === ativo));
    };
    itens.forEach((it, i) => {
      it.querySelector('[aria-expanded]').addEventListener('click', () => {
        // desktop: sempre há uma resposta aberta; mobile: toca de novo para fechar
        const btn = it.querySelector('[aria-expanded]');
        const topo = btn.getBoundingClientRect().top;
        ativo = i === ativo ? (mql.matches ? i : -1) : i;
        render();
        if (mql.matches) return;
        // mobile: se um item aberto acima encolhe, o botão tocado não "foge" da tela (compensa a rolagem durante a animação)
        const t0 = performance.now();
        const seguir = () => {
          const d = btn.getBoundingClientRect().top - topo;
          if (Math.abs(d) > 0.5) window.scrollBy(0, d);
          if (performance.now() - t0 < 520) requestAnimationFrame(seguir);
        };
        requestAnimationFrame(seguir);
      });
    });
    mql.addEventListener('change', () => { if (mql.matches && ativo < 0) ativo = 0; render(); });
    render();
  });
}
