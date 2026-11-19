/**
 * FAQ (componente partials/faq-painel.php, estilo Herbo Clean).
 * - Abas (role=tablist/tab/tabpanel) só quando há 2+ grupos: clique, setas, Home/End; a troca anima a altura
 *   do conjunto de painéis (sem salto) e abre a 1ª pergunta da aba.
 * - Acordeão: uma resposta aberta por aba (CSS: grid-template-rows 0fr -> 1fr); tocar de novo fecha.
 * - Sem JS: o CSS só recolhe com [data-faq-pronto]; antes disso tudo fica visível (abas escondidas).
 * Várias instâncias por página: cada [data-faq] tem estado próprio.
 */
export function init() {
  const reduzido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('[data-faq]').forEach((root) => {
    const abas = [...root.querySelectorAll('[data-faq-aba]')];
    const grupos = [...root.querySelectorAll('[data-faq-grupo]')];
    const paineis = root.querySelector('[data-faq-paineis]');
    const tablist = root.querySelector('[data-faq-abas]');
    let grupoAtivo = 0;

    const itensDe = (g) => [...grupos[g].querySelectorAll('[data-faq-item]')];
    const abrir = (g, idx) => {
      itensDe(g).forEach((it, i) => {
        const aberto = i === idx;
        it.classList.toggle('is-open', aberto);
        it.querySelector('[aria-expanded]').setAttribute('aria-expanded', String(aberto));
      });
    };

    const mostrarGrupo = (g, { foco = false } = {}) => {
      if (g === grupoAtivo && root.dataset.faqPronto) return;
      const h0 = paineis.offsetHeight;
      grupoAtivo = g;
      abas.forEach((a, i) => {
        const sel = i === g;
        a.setAttribute('aria-selected', String(sel));
        a.tabIndex = sel ? 0 : -1;
      });
      grupos.forEach((p, i) => { p.hidden = i !== g; });
      abrir(g, 0);
      if (foco) abas[g].focus();
      // aba ativa visível dentro do trilho (mobile), sem rolar a página
      if (tablist && abas[g]) {
        const a = abas[g];
        const alvo = a.offsetLeft - (tablist.clientWidth - a.offsetWidth) / 2;
        tablist.scrollTo({ left: Math.max(0, alvo), behavior: reduzido ? 'auto' : 'smooth' });
      }
      if (reduzido || !root.dataset.faqPronto) return;
      // altura animada entre o painel antigo e o novo (a página empurra suave, sem salto)
      const p = grupos[g];
      p.classList.remove('is-entrando');
      void p.offsetWidth;
      p.classList.add('is-entrando');
      const h1 = paineis.offsetHeight;
      if (Math.abs(h1 - h0) < 2) return;
      paineis.style.height = `${h0}px`;
      paineis.style.overflow = 'hidden';
      void paineis.offsetHeight;
      paineis.style.transition = 'height .45s cubic-bezier(0.16, 1, 0.3, 1)';
      paineis.style.height = `${h1}px`;
      const fim = () => {
        paineis.style.height = '';
        paineis.style.overflow = '';
        paineis.style.transition = '';
        paineis.removeEventListener('transitionend', fim);
      };
      paineis.addEventListener('transitionend', fim);
      setTimeout(fim, 600);
    };

    // acordeão
    grupos.forEach((p, g) => {
      itensDe(g).forEach((it, i) => {
        const btn = it.querySelector('[aria-expanded]');
        btn.addEventListener('click', () => {
          const topo = btn.getBoundingClientRect().top;
          abrir(g, it.classList.contains('is-open') ? -1 : i);
          if (reduzido) return;
          // se um item aberto acima encolhe, o botão tocado não "foge" da tela
          const t0 = performance.now();
          const seguir = () => {
            const d = btn.getBoundingClientRect().top - topo;
            if (Math.abs(d) > 0.5) window.scrollBy(0, d);
            if (performance.now() - t0 < 520) requestAnimationFrame(seguir);
          };
          requestAnimationFrame(seguir);
        });
      });
    });

    // abas
    abas.forEach((a, i) => {
      a.addEventListener('click', () => mostrarGrupo(i));
      a.addEventListener('keydown', (ev) => {
        const n = abas.length;
        const mapa = { ArrowRight: (i + 1) % n, ArrowLeft: (i - 1 + n) % n, Home: 0, End: n - 1 };
        if (!(ev.key in mapa)) return;
        ev.preventDefault();
        mostrarGrupo(mapa[ev.key], { foco: true });
      });
    });
    if (tablist) tablist.hidden = false;

    grupos.forEach((_, g) => abrir(g, 0));
    mostrarGrupo(0);
    root.dataset.faqPronto = '1';
    requestAnimationFrame(() => requestAnimationFrame(() => { root.dataset.faqAnim = '1'; }));
  });
}
