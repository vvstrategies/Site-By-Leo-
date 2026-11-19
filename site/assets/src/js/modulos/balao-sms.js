/**
 * Balão flutuante de SMS (global) — app/partials/balao-sms.php + css/secoes/balao-sms.css.
 * Gatilho: na home, quando a seção "Meet Leo" (.quem-somos) entra na tela; nas demais páginas,
 * depois de ~1 tela de rolagem. Uma vez visível, fica até o fim da visita na página.
 * Entra como pílula "Text Leo" (.is-aberto) e, 2 s depois de assentar, recolhe para o quadrado.
 * Com movimento reduzido: aparece direto no estado final (recolhido), sem animação.
 * Enquanto o aviso de cookies estiver aberto, o balão sobe acima dele (--balao-sobe).
 */
export function init({ reduced = false } = {}) {
  const el = document.querySelector('[data-balao]');
  if (!el) return;
  el.classList.add('is-pronto');
  if (!reduced) el.classList.add('is-aberto');

  let ativo = false;
  const ativar = () => {
    if (ativo) return;
    ativo = true;
    requestAnimationFrame(() => {
      el.classList.add('is-on');
      if (!reduced) setTimeout(() => el.classList.remove('is-aberto'), 2700);
    });
  };

  const alvo = document.querySelector('.quem-somos');
  if (alvo && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entradas) => {
      if (entradas.some((e) => e.isIntersecting || e.boundingClientRect.top < 0)) { io.disconnect(); ativar(); }
    }, { rootMargin: '0px 0px -25% 0px' });
    io.observe(alvo);
  } else {
    const checar = () => {
      if (window.scrollY > window.innerHeight * 0.9) { window.removeEventListener('scroll', checar); ativar(); }
    };
    window.addEventListener('scroll', checar, { passive: true });
    checar();
  }

  // não cobrir o aviso de cookies: sobe o balão acima dele enquanto estiver aberto
  const ck = document.querySelector('[data-cookie]');
  if (ck) {
    const ajustar = () => {
      const h = ck.hidden ? 0 : Math.ceil(ck.getBoundingClientRect().height) + 12;
      el.style.setProperty('--balao-sobe', `${h}px`);
    };
    new MutationObserver(ajustar).observe(ck, { attributes: true, attributeFilter: ['hidden'] });
    if ('ResizeObserver' in window) new ResizeObserver(ajustar).observe(ck);
    ajustar();
  }
}
