/**
 * Fitas rolantes em loop (Herbo 02/05/06: avaliações, galeria de antes e depois, mural) — dono: B4.
 *
 * Marcação (genérica; serve a qualquer seção):
 *   <div class="fita" data-fita="esquerda|direita" data-velocidade="36" tabindex="0" role="group" aria-label="...">
 *     <div class="fita__pista">                       <!-- o que se move (largura max-content) -->
 *       <div class="fita__trilho" data-fita-trilho>   <!-- os itens: uma única "volta" -->
 *         <article class="fita__item">...</article> ...
 *       </div>
 *     </div>
 *   </div>
 *   CSS base compartilhado (.fita, .fita__pista, .fita__trilho, .fita--anda, .fita--manual): avaliacoes.css.
 *   data-fita            sentido do movimento: "esquerda" (padrão) ou "direita"; "reversa" = "direita".
 *   data-velocidade      px por segundo (padrão 36). A duração é calculada pela largura real da volta,
 *                        então a velocidade não muda com a quantidade de itens.
 *
 * Carga preguiçosa: nada das fitas baixa antes de elas chegarem perto da tela (IntersectionObserver, margem 600px).
 *   <img data-src="..." [data-srcset]> recebe src ao ativar; <video data-fita-video data-src data-poster muted loop playsinline preload="none">
 *   recebe poster ao ativar e src/play só quando o próprio vídeo está visível (lógica local; independe do video-preguicoso.js).
 *
 * Como funciona: o JS mede a volta, clona o trilho quantas vezes for preciso (cópias com aria-hidden,
 * sem foco e com os ids removidos) para cobrir a largura da fita + 1 volta, e anima por CSS
 * (translate3d de 0 a -1 volta, classe .fita--anda; ver a regra em cada CSS de seção).
 * Variáveis CSS escritas na fita: --fita-volta (px da volta) e --fita-dur (s).
 *
 * Pausa: hover e foco (CSS, :hover/:focus-within), fita fora da tela (IntersectionObserver) e aba oculta.
 * Movimento reduzido (reduced = true) ou sem JS: não anima nem clona; a fita vira rolagem horizontal
 * manual (overflow-x: auto no CSS) e continua alcançável pelo teclado (tabindex="0").
 * Recalcula ao redimensionar (debounce) e depois que fontes/imagens carregam.
 */
const CLASSE_ANDA = 'fita--anda';

function larguraDaVolta(trilho) {
  // largura do trilho original, incluindo o espaço do fim (padding-right = gap), para a emenda cair certa
  return trilho.getBoundingClientRect().width;
}

// Observador mínimo para vídeos de cópias tardias (mesmo contrato do video-preguicoso.js).
let ioVideos = null;
let movimentoReduzido = false;
function vigiar(v) {
  if (!('IntersectionObserver' in window)) return;
  ioVideos = ioVideos || new IntersectionObserver((es) => es.forEach(({ target, isIntersecting }) => {
    if (isIntersecting) {
      if (!target.src && target.dataset.src) { target.src = target.dataset.src; target.load(); }
      if (!movimentoReduzido) target.play().catch(() => {});
    } else if (!target.paused) target.pause();
  }), { rootMargin: '200px 0px' });
  ioVideos.observe(v);
}

function montar(fita, reduced) {
  const original = fita.querySelector('[data-fita-trilho]');
  if (!original) return null;
  const copias = [];

  const medir = () => {
    if (reduced) return;
    const volta = larguraDaVolta(original);
    if (volta < 40) return;
    const vel = parseFloat(fita.dataset.velocidade) || 36;
    const n = Math.max(1, Math.ceil(fita.clientWidth / volta)); // cópias além do original
    const pai = original.parentElement;
    // só cresce (nunca refaz as cópias)
    for (let i = copias.length; i < n; i++) {
      const c = original.cloneNode(true);
      c.removeAttribute('data-fita-trilho');
      c.setAttribute('aria-hidden', 'true');
      c.querySelectorAll('[id]').forEach((el) => el.removeAttribute('id'));
      c.querySelectorAll('a, button, input, [tabindex]').forEach((el) => el.setAttribute('tabindex', '-1'));
      pai.appendChild(c);
      copias.push(c);
      // cópias criadas depois do boot não foram vistas pelo video-preguicoso: ligam o próprio observador
      c.querySelectorAll('video[data-fita-video]').forEach(vigiar);
    }
    fita.style.setProperty('--fita-volta', `${volta}px`);
    fita.style.setProperty('--fita-dur', `${(volta / vel).toFixed(1)}s`);
    fita.classList.add(CLASSE_ANDA);
  };
  return { fita, medir };
}

// Revela o que estava adiado: imagens (data-src/data-srcset) e pôsteres (data-poster) da fita.
function revelar(fita) {
  fita.querySelectorAll('img[data-src]').forEach((im) => {
    if (im.dataset.srcset) im.srcset = im.dataset.srcset;
    im.src = im.dataset.src;
    im.removeAttribute('data-src');
  });
  fita.querySelectorAll('video[data-poster]').forEach((v) => {
    v.poster = v.dataset.poster;
    v.removeAttribute('data-poster');
  });
}

export function init({ reduced = false } = {}) {
  const fitas = Array.from(document.querySelectorAll('[data-fita]'));
  if (!fitas.length) return;
  movimentoReduzido = reduced;
  const ativas = [];

  const ativar = (fita) => {
    revelar(fita); // antes de clonar: as cópias já nascem com src/poster
    if (reduced) {
      // sem animação: rolagem horizontal manual (o CSS cuida de overflow-x)
      fita.classList.add('fita--manual');
      fita.querySelectorAll('video[data-fita-video]').forEach(vigiar);
      return;
    }
    const m = montar(fita, reduced);
    if (!m) return;
    ativas.push(m);
    m.medir();
    // vídeos originais e cópias: só carregam/tocam quando eles mesmos estão visíveis
    fita.querySelectorAll('video[data-fita-video]').forEach(vigiar);
  };

  const medirTodas = () => ativas.forEach((i) => i.medir());

  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entradas) => {
      entradas.forEach(({ target, isIntersecting }) => {
        if (isIntersecting && !target.dataset.fitaAtiva) {
          target.dataset.fitaAtiva = '1';
          ativar(target);
        }
        target.classList.toggle('fita--fora', !isIntersecting);
      });
    }, { rootMargin: '600px 0px' });
    fitas.forEach((f) => io.observe(f));
  } else {
    fitas.forEach(ativar);
  }

  if (!reduced) {
    document.addEventListener('visibilitychange', () => {
      fitas.forEach((f) => f.classList.toggle('fita--aba-oculta', document.hidden));
    });
    let t;
    window.addEventListener('resize', () => { clearTimeout(t); t = setTimeout(medirTodas, 250); });
    window.addEventListener('load', medirTodas, { once: true });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(medirTodas);
  }
}
