/**
 * Vídeo preguiçoso — dono: B2 (Fase 2); usado também por B4, H e páginas internas.
 *
 * Contrato (genérico, qualquer seção):
 *   <video data-video-preguicoso muted playsinline loop preload="none"
 *          poster="/assets/video/home/xx-poster.webp"
 *          data-src="/assets/video/home/xx.mp4"></video>
 *
 * Comportamento:
 *  - O src só é atribuído quando o vídeo chega perto da tela (IntersectionObserver, margem 200px);
 *    antes disso nada é baixado além do poster.
 *  - Toca (mudo, em loop) enquanto está visível e pausa assim que sai da tela ou a aba fica oculta.
 *  - prefers-reduced-motion ou Save-Data (navigator.connection.saveData): fica só no poster,
 *    sem baixar o vídeo. Sempre informe o `poster`.
 *  - Slots (opcional): se o vídeo estiver dentro de um elemento [data-video-slot] (ex.: a foto/vídeo
 *    de um item de acordeão), ele só carrega e toca quando esse elemento tem a classe `is-ativa`;
 *    ao ativar, recomeça do início. Troque a classe e o módulo reage sozinho (MutationObserver).
 *  - data-video-max="767": o vídeo só carrega/toca em telas com largura <= 767px; acima disso fica só o poster
 *    (nada de mp4 baixado). Reavalia ao redimensionar.
 *  - Vídeos inseridos depois: chame init() de novo (é idempotente por vídeo).
 * Manifesto das mídias: app/data/midia.php (agente F1). Não esticar vídeos 576p em molduras largas.
 */
export function init({ reduced = false } = {}) {
  const videos = Array.from(document.querySelectorAll('video[data-video-preguicoso]'))
    .filter((v) => !v._vp);
  if (!videos.length || !('IntersectionObserver' in window)) return;

  const poupar = reduced || navigator.connection?.saveData === true;
  if (poupar) { videos.forEach((v) => { v._vp = true; }); return; }

  const visivel = new WeakMap(); // vídeo -> está na tela?
  const slotDe = (v) => v.closest('[data-video-slot]');
  const larguraOk = (v) => !v.dataset.videoMax || window.matchMedia(`(max-width: ${v.dataset.videoMax}px)`).matches;
  const podeTocar = (v) => visivel.get(v) && larguraOk(v) && !document.hidden && (!slotDe(v) || slotDe(v).classList.contains('is-ativa'));

  const avaliar = (v) => {
    if (podeTocar(v)) {
      if (!v.getAttribute('src') && v.dataset.src) { v.src = v.dataset.src; v.load(); }
      v.play().catch(() => {});
    } else if (!v.paused) {
      v.pause();
    }
  };

  const io = new IntersectionObserver((entradas) => {
    entradas.forEach(({ target: v, isIntersecting }) => { visivel.set(v, isIntersecting); avaliar(v); });
  }, { rootMargin: '200px 0px' });

  const slots = new Set();
  videos.forEach((v) => {
    v._vp = true;
    io.observe(v);
    const s = slotDe(v);
    if (s) slots.add(s);
  });

  if (slots.size) {
    const mo = new MutationObserver((muts) => {
      muts.forEach(({ target: s }) => {
        s.querySelectorAll('video[data-video-preguicoso]').forEach((v) => {
          if (s.classList.contains('is-ativa')) { try { v.currentTime = 0; } catch (e) { /* sem metadados ainda */ } }
          avaliar(v);
        });
      });
    });
    slots.forEach((s) => mo.observe(s, { attributes: true, attributeFilter: ['class'] }));
  }

  document.addEventListener('visibilitychange', () => videos.forEach(avaliar));
  window.addEventListener('resize', () => { clearTimeout(init._t); init._t = setTimeout(() => videos.forEach(avaliar), 150); });
}
