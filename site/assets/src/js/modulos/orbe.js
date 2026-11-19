/**
 * Orbe dourada da abertura de "Cuidado técnico" (secoes/cuidado-tecnico.css):
 * a animação é CSS; aqui só pausamos fora da tela (.is-pausada) para poupar GPU/bateria.
 * Sem JS, a orbe simplesmente anima sempre. Com movimento reduzido, o CSS já a deixa parada.
 */
export function init({ reduced } = {}) {
  const els = document.querySelectorAll('[data-orbe]');
  if (!els.length || reduced || !('IntersectionObserver' in window)) return;
  const io = new IntersectionObserver((entradas) => {
    entradas.forEach((e) => e.target.classList.toggle('is-pausada', !e.isIntersecting));
  }, { rootMargin: '120px 0px' });
  els.forEach((el) => io.observe(el));
}
