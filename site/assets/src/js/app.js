/**
 * PJ Higienização: animações e interações do site público (base herdada do site da Riveliny).
 * GSAP + ScrollTrigger + SplitText, com Lenis para o scroll suave.
 *
 * Tudo é ativado por atributos data-* no HTML, então as páginas não precisam de JS próprio:
 *   data-hero / data-hero-item     entrada em cascata da hero (data-split="lines" para reveal por linha)
 *   data-reveal                    fade-up ao entrar na viewport (data-reveal="lines" = reveal por linha)
 *   data-stagger                   filhos entram em sequência
 *   data-parallax="0.15"           parallax vertical (fração da altura; data-parallax-root = gatilho)
 *   data-giant                     título gigante (Sobre/Lojas/Blog): sobe ao carregar e desce para trás do recorte com o scroll
 *   data-count                     contador numérico ao aparecer
 *   data-marquee                   faixa de logos em loop que acelera com o scroll
 *   data-carousel                  trilho de cards em loop com pausa no hover
 *   data-accordion                 acordeões com altura estável (data-acc-imgs = foto por item)
 *   data-filter                    filtro com troca animada (fade + cascata)
 *   data-draw                      linha que "desenha" com o scroll (scaleY/scaleX conforme data-draw="x")
 *   data-progress / data-toc       barra de leitura e sumário ativo (artigo)
 *   data-liquid                    superfície de liquid glass (refração só no Chromium)
 *   data-light                     área clara: o vidro do header escurece sobre ela
 *   data-video / data-copy-link    vídeo carregado só no play; botão de copiar link
 *   data-a11y / data-menu-toggle   botão de leitura ampliada; menu mobile
 *   data-cookie / data-cookie-config  aviso de cookies (LGPD) e botões que reabrem as configurações
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import Lenis from 'lenis';

/* Módulos por seção (Fase 2; cada um é dono de um agente). Cada módulo exporta init(),
   chamado no boot abaixo; um módulo sem elementos na página não faz nada. */
import { init as initComparador } from './modulos/comparador.js';
import { init as initFitas } from './modulos/fitas.js';
import { init as initVideoPreguicoso } from './modulos/video-preguicoso.js';
import { init as initFaq } from './modulos/faq.js';

gsap.registerPlugin(ScrollTrigger, SplitText);

const html = document.documentElement;
const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
const EASE = 'expo.out';
// com a cortina de transição cobrindo a tela, as entradas esperam ela sair
const ATRASO = document.documentElement.classList.contains('tr-entrada') ? 0.3 : 0;

/* ------------------------------------------------------------------ Lenis */
let lenis = null;
if (!reduced) {
  lenis = new Lenis({ lerp: 0.1, wheelMultiplier: 1, smoothWheel: true });
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((t) => lenis.raf(t * 1000));
  gsap.ticker.lagSmoothing(0);
}
window.__lenis = lenis; // usado pelos scripts de print (tools/shot.mjs)
const scrollTo = (target) => {
  if (lenis) lenis.scrollTo(target, { offset: -96, duration: 1.2 });
  else if (typeof target === 'number') window.scrollTo(0, target);
  else target.scrollIntoView();
};

/* ------------------------------------------------------------------ Header */
function initHeader() {
  // Mede a luminosidade do que passa por trás da pílula (cor de fundo ou pixels
  // da foto) e escurece o vidro quando é claro, para logo e links não sumirem.
  const header = document.querySelector('[data-header]');
  const amostras = new WeakMap(); // img -> {px, w, h, fit, pos}: miniatura lida uma vez só
  const lum = (r, g, b) => (0.2126 * r + 0.7152 * g + 0.0722 * b) / 255;
  // luminosidade da camada: cor de fundo opaca ou 1ª cor de um degradê
  const corDaCamada = (n) => {
    const st = getComputedStyle(n);
    const c = st.backgroundColor.match(/[\d.]+/g);
    if (c && (c[3] === undefined || +c[3] > 0.5)) return [+c[0], +c[1], +c[2]];
    if (st.backgroundImage.includes('gradient')) {
      const g = st.backgroundImage.match(/rgba?\(([^)]+)\)/);
      if (g) { const v = g[1].split(',').map(parseFloat); if (v[3] === undefined || v[3] > 0.3) return [v[0], v[1], v[2]]; }
    }
    return null;
  };
  const pixelDaImagem = (img, x, y) => {
    if (!img.complete || !img.naturalWidth || /\.svg/.test(img.currentSrc)) return null;
    let a = amostras.get(img);
    if (!a) {
      const w = 96;
      const h = Math.max(1, Math.round((w * img.naturalHeight) / img.naturalWidth));
      const c = document.createElement('canvas');
      c.width = w; c.height = h;
      const ctx = c.getContext('2d', { willReadFrequently: true });
      let px;
      try { ctx.drawImage(img, 0, 0, w, h); px = ctx.getImageData(0, 0, w, h).data; } catch { return null; }
      const st = getComputedStyle(img);
      const pos = (st.objectPosition || '50% 50%').split(' ').map((v) => (v.endsWith('%') ? parseFloat(v) / 100 : 0.5));
      a = { px, w, h, cover: st.objectFit === 'cover', pos };
      amostras.set(img, a);
    }
    // converte o ponto da tela para a imagem (object-fit: cover + object-position)
    const r = img.getBoundingClientRect();
    const { pos } = a;
    const esc = a.cover ? Math.max(r.width / a.w, r.height / a.h) : r.width / a.w;
    const dw = a.w * esc;
    const dh = a.h * esc;
    const ix = (x - r.left - (r.width - dw) * pos[0]) / esc;
    const iy = (y - r.top - (r.height - dh) * (pos[1] ?? 0.5)) / esc;
    if (ix < 0 || iy < 0 || ix >= a.w || iy >= a.h) return null;
    const i = (Math.floor(iy) * a.w + Math.floor(ix)) * 4;
    return a.px[i + 3] < 40 ? null : [a.px[i], a.px[i + 1], a.px[i + 2]];
  };
  // pontos medidos: atrás da logo, de cada link e do botão de menu (os elementos brancos)
  const alvos = [document.querySelector('.site-header__logo'), ...$$('.site-nav a'), document.querySelector('.a11y-btn'), document.querySelector('.menu-toggle')].filter(Boolean);
  // devolve a cor atrás do ponto e se ela veio de uma foto ou do fundo da seção
  const corEm = (x, y) => {
    const pilha = document.elementsFromPoint(x, y).filter((e) => !header.contains(e) && !e.closest('[data-menu]'));
    for (const el of pilha) {
      const px = el.tagName === 'IMG' ? pixelDaImagem(el, x, y) : null;
      if (px) { const c = px; c.foto = true; return c; }
      if (el.hasAttribute('data-light')) return [255, 255, 255];
      const c = corDaCamada(el);
      if (c !== null) return c;
    }
    return [0, 0, 0];
  };
  const ehAzulDaMarca = ([r, g, b]) => b > 60 && b > r * 1.4 && b > g * 1.1 && lum(r, g, b) < 0.5;
  const probe = () => {
    let claro = false;
    let atrasDaLogo = null;
    for (const el of alvos) {
      const r = el.getBoundingClientRect();
      if (!r.width) continue;
      const y = r.top + r.height / 2;
      // 3 pontos por elemento (esquerda, centro, direita); o centro da logo vale para a regra abaixo
      const centro = corEm(r.left + r.width / 2, y);
      if (el === alvos[0]) atrasDaLogo = centro;
      const sobreClaro = lum(...centro) > 0.6 || [r.left + 2, r.right - 2].some((x) => lum(...corEm(x, y)) > 0.6);
      // sombra localizada nos links do menu e no botão de acessibilidade (não na logo)
      if (el.matches('.site-nav a, .a11y-btn')) el.classList.toggle('sobre-claro', sobreClaro);
      if (sobreClaro) claro = true;
    }
    // regra: com a logo sobre o fundo azul-marinho/azul de uma seção (não sobre foto), o vidro não escurece
    if (atrasDaLogo && !atrasDaLogo.foto && ehAzulDaMarca(atrasDaLogo)) claro = false;
    html.classList.toggle('header-on-light', claro);
  };
  // no máximo a cada 80ms durante o scroll, com uma checagem final ao parar
  let ultimo = 0;
  let fim;
  const probeRaf = () => {
    const agora = performance.now();
    if (agora - ultimo > 80) { ultimo = agora; probe(); }
    clearTimeout(fim);
    fim = setTimeout(probe, 120);
  };
  window.addEventListener('load', probe);
  document.addEventListener('load', (e) => { if (e.target.tagName === 'IMG') probeRaf(); }, true);
  const update = () => { html.classList.toggle('is-scrolled', window.scrollY > 16); probeRaf(); };
  update();
  window.addEventListener('scroll', update, { passive: true });

  const toggle = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('[data-menu]');
  if (!toggle || !menu) return;
  const items = $$('[data-menu-item]', menu);
  const setOpen = (open) => {
    html.classList.toggle('menu-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
    menu.setAttribute('aria-hidden', String(!open));
    if (open) {
      lenis?.stop();
      if (!reduced) gsap.fromTo(items, { y: 32, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.8, ease: EASE, stagger: 0.04, delay: 0.05 });
    } else {
      lenis?.start();
    }
  };
  toggle.addEventListener('click', () => setOpen(!html.classList.contains('menu-open')));
  document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));
  items.forEach((a) => a.addEventListener('click', () => setOpen(false)));
}

/* ------------------------------------------------------------------ Âncoras */
function initAnchors() {
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href^="#"]');
    if (!a) return;
    const id = a.getAttribute('href');
    if (a.hasAttribute('data-to-top') || id === '#topo') {
      e.preventDefault();
      scrollTo(0);
      return;
    }
    const el = id.length > 1 && document.querySelector(id);
    if (el) {
      e.preventDefault();
      scrollTo(el);
      history.replaceState(null, '', id);
    }
  });
}

/* ------------------------------------------------------------------ Texto por linha */
function splitLines(el) {
  // <br> escondidos por breakpoint (ex.: max-sm:hidden) não podem virar quebra de linha no split
  el.querySelectorAll('br').forEach((br) => { if (getComputedStyle(br).display === 'none') br.remove(); });
  const split = SplitText.create(el, { type: 'lines', mask: 'lines', linesClass: 'split-line', aria: 'auto' });
  // folga embaixo da máscara para não cortar descendentes (g, p, ç)
  (split.masks || []).forEach((m) => { m.style.paddingBottom = '0.16em'; m.style.marginBottom = '-0.16em'; });
  return split.lines;
}

/* ------------------------------------------------------------------ Hero */
function initHero() {
  $$('[data-hero]').forEach((hero) => {
    const tl = gsap.timeline({ defaults: { ease: EASE }, delay: 0.15 + ATRASO });
    $$('[data-hero-item]', hero).forEach((el, i) => {
      const at = i === 0 ? 0 : '-=0.85';
      if (el.dataset.split === 'lines') {
        gsap.set(el, { autoAlpha: 1 });
        tl.from(splitLines(el), { yPercent: 105, duration: 1.2, stagger: 0.09 }, at);
      } else if (el.dataset.heroItem === 'media') {
        tl.fromTo(el, { autoAlpha: 0, scale: 1.04 }, { autoAlpha: 1, scale: 1, duration: 1.6 }, 0);
      } else {
        tl.fromTo(el, { autoAlpha: 0, y: 24 }, { autoAlpha: 1, y: 0, duration: 1.1 }, at);
      }
    });
  });
}

/* ------------------------------------------------------------------ Reveal ao rolar */
function initReveal() {
  $$('[data-reveal]').forEach((el) => {
    const st = { trigger: el, start: 'top 88%', once: true };
    if (el.dataset.reveal === 'lines') {
      gsap.set(el, { autoAlpha: 1 });
      gsap.from(splitLines(el), { yPercent: 105, duration: 1.15, ease: EASE, stagger: 0.08, scrollTrigger: st });
    } else if (el.dataset.reveal === 'fade') {
      gsap.fromTo(el, { autoAlpha: 0 }, { autoAlpha: 1, duration: 1.2, ease: 'power2.out', scrollTrigger: st });
    } else if (el.dataset.reveal === 'scale') {
      gsap.fromTo(el, { autoAlpha: 0, scale: 0.96, y: 24 }, { autoAlpha: 1, scale: 1, y: 0, duration: 1.3, ease: EASE, scrollTrigger: st });
    } else {
      gsap.fromTo(el, { autoAlpha: 0, y: 36 }, { autoAlpha: 1, y: 0, duration: 1.1, ease: EASE, delay: parseFloat(el.dataset.delay || 0), scrollTrigger: st });
    }
  });

  $$('[data-stagger]').forEach((group) => {
    const kids = Array.from(group.children);
    gsap.fromTo(kids, { autoAlpha: 0, y: 40 }, {
      autoAlpha: 1, y: 0, duration: 1.1, ease: EASE, stagger: parseFloat(group.dataset.stagger || 0.08),
      scrollTrigger: { trigger: group, start: 'top 85%', once: true },
    });
  });
}

/* ------------------------------------------------------------------ Parallax */
function initParallax() {
  $$('[data-parallax]').forEach((el) => {
    const amount = parseFloat(el.dataset.parallax || 0.12);
    const trigger = el.closest('[data-parallax-root]') || el.parentElement;
    gsap.fromTo(el, { yPercent: -amount * 50 }, {
      yPercent: amount * 50, ease: 'none',
      scrollTrigger: { trigger, start: 'top bottom', end: 'bottom top', scrub: true },
    });
  });
}

/* ------------------------------------------------------------------ Título gigante (Sobre, Lojas…) */
function initGiant() {
  // Fica na posição do Figma (legível) e desce para trás do recorte conforme o
  // scroll. data-giant-y = deslocamento final; data-giant-opacity = opacidade final.
  $$('[data-giant]').forEach((el) => {
    // entrada ao carregar: o título nasce lá embaixo (atrás do recorte), quase
    // transparente, e sobe sozinho até a posição do Figma. Fica num wrapper
    // para não brigar com a animação do scroll, que age no próprio título.
    const intro = document.createElement('span');
    intro.style.display = 'block';
    el.parentNode.insertBefore(intro, el);
    intro.appendChild(el);
    gsap.fromTo(intro, { yPercent: 55, opacity: 0.2 }, { yPercent: 0, opacity: 1, duration: 1.5, ease: 'expo.out', delay: 0.25 + ATRASO });

    const y = parseFloat(el.dataset.giantY || 140);
    const to = parseFloat(el.dataset.giantOpacity || 0.55);
    const dist = parseFloat(el.dataset.giantDistance || 480);
    gsap.fromTo(el, { y: 0, opacity: 1 }, {
      y, opacity: to, ease: 'none',
      scrollTrigger: { start: 0, end: dist, scrub: 0.6 },
    });
  });
}

/* ------------------------------------------------------------------ Linhas que desenham com o scroll */
function initDraw() {
  $$('[data-draw]').forEach((el) => {
    const axis = el.dataset.draw === 'x' ? 'scaleX' : 'scaleY';
    const root = el.closest('[data-draw-root]') || el.parentElement;
    const dot = root.querySelector('[data-draw-dot]');
    // a bolinha lê a escala REAL da linha a cada quadro (já suavizada pelo scrub),
    // então a ponta da linha e a bolinha nunca se desencontram
    const moverBolinha = () => { if (dot) dot.style.transform = `translateY(${gsap.getProperty(el, axis) * el.offsetHeight}px)`; };
    gsap.fromTo(el, { [axis]: 0 }, {
      [axis]: 1, ease: 'none', onUpdate: moverBolinha,
      scrollTrigger: { trigger: root, start: 'top 70%', end: 'bottom 70%', scrub: 0.4, onRefresh: moverBolinha },
    });
  });
}

function initCounters() {
  $$('[data-count]').forEach((el) => {
    const target = parseFloat(el.dataset.count);
    const obj = { v: 0 };
    gsap.to(obj, {
      v: target, duration: 1.8, ease: 'power3.out',
      onStart: () => { el.textContent = '0'; },
      onUpdate: () => { el.textContent = Math.round(obj.v).toLocaleString('pt-BR'); },
      scrollTrigger: { trigger: el, start: 'top 90%', once: true },
    });
  });
}

/* ------------------------------------------------------------------ Loops (marcas e artigos) */
function makeLoop(root, { speed, boost = 0, pauseOnHover = false }) {
  const track = root.firstElementChild;
  const group = track.firstElementChild;
  // duplica o grupo até cobrir 2x a largura visível (loop sem emendas)
  const minWidth = root.offsetWidth * 2;
  while (track.scrollWidth < minWidth + group.offsetWidth) {
    const clone = group.cloneNode(true);
    clone.setAttribute('aria-hidden', 'true');
    $$('a, button', clone).forEach((n) => n.setAttribute('tabindex', '-1'));
    track.appendChild(clone);
  }
  let x = 0;
  let current = speed;
  let target = speed;
  let width = group.offsetWidth;
  const medir = () => { width = group.offsetWidth; };
  window.addEventListener('resize', medir);
  // logos/capas lazy ainda sem tamanho no boot: remede quando cada uma carrega
  group.addEventListener('load', medir, true);
  if (pauseOnHover) {
    root.addEventListener('mouseenter', () => { target = 0; });
    root.addEventListener('mouseleave', () => { target = speed; });
    root.addEventListener('focusin', () => { target = 0; });
    root.addEventListener('focusout', () => { target = speed; });
  }
  let visible = true;
  new IntersectionObserver(([en]) => { visible = en.isIntersecting; }).observe(root);
  gsap.ticker.add((time, dt) => {
    if (!visible) return;
    const v = boost && lenis ? Math.min(Math.abs(lenis.velocity) * boost, 900) : 0;
    current += ((target + v) - current) * 0.08;
    x -= (current * dt) / 1000;
    if (-x >= width) x += width;
    track.style.transform = `translate3d(${x}px,0,0)`;
  });
}
function initLoops() {
  $$('[data-marquee]').forEach((el) => {
    if (reduced) return;
    makeLoop(el, { speed: parseFloat(el.dataset.marquee || 40), boost: 22 });
  });
  $$('[data-carousel]').forEach((el) => {
    if (reduced) { el.style.overflowX = 'auto'; return; }
    makeLoop(el, { speed: parseFloat(el.dataset.carousel || 32), pauseOnHover: true });
  });
}

/* ------------------------------------------------------------------ Acordeões */
function initAccordions() {
  $$('[data-accordion]').forEach((acc) => {
    const single = acc.dataset.accordion !== 'multi';
    const items = $$('[data-accordion-item]', acc);
    // fotos ligadas a cada item (Home, tecnologias): a do item aberto aparece
    const fotos = acc.hasAttribute('data-acc-imgs') ? $$('[data-acc-img]', acc.closest('section')) : [];
    const mostrarFoto = (i) => fotos.forEach((f) => f.classList.toggle('is-ativa', +f.dataset.accImg === i));
    // a seção não pode "pular": o acordeão reserva a altura do maior item aberto
    const fixarAltura = () => {
      acc.style.minHeight = '';
      const aberto = items.find((it) => it.classList.contains('is-open'));
      const base = acc.offsetHeight - (aberto ? aberto.querySelector('.accordion__panel').offsetHeight : 0);
      const maior = Math.max(0, ...items.map((it) => it.querySelector('.accordion__panel').scrollHeight));
      acc.style.minHeight = `${base + maior}px`;
    };
    const DUR = 0.5;
    const set = (item, open, animate = true) => {
      const btn = item.querySelector('[aria-expanded]');
      const panel = item.querySelector('.accordion__panel');
      btn.setAttribute('aria-expanded', String(open));
      item.classList.toggle('is-open', open);
      if (open) mostrarFoto(items.indexOf(item));
      if (!animate || reduced) {
        panel.hidden = !open;
        panel.style.height = open ? 'auto' : '0px';
        return;
      }
      // abrir e fechar com a mesma duração e curva: a soma das alturas fica constante
      if (open) {
        panel.hidden = false;
        gsap.fromTo(panel, { height: 0 }, { height: 'auto', duration: DUR, ease: 'power3.inOut' });
        gsap.fromTo(panel.children, { autoAlpha: 0, y: 8 }, { autoAlpha: 1, y: 0, duration: 0.4, delay: 0.15, ease: EASE });
      } else {
        gsap.to(panel, { height: 0, duration: DUR, ease: 'power3.inOut', onComplete: () => { panel.hidden = true; } });
      }
    };
    items.forEach((item) => {
      const btn = item.querySelector('[aria-expanded]');
      set(item, btn.getAttribute('aria-expanded') === 'true', false);
      btn.addEventListener('click', () => {
        const open = btn.getAttribute('aria-expanded') !== 'true';
        if (open && single) items.forEach((o) => o !== item && o.classList.contains('is-open') && set(o, false));
        set(item, open);
      });
    });
    fixarAltura();
    window.addEventListener('resize', () => { clearTimeout(acc._t); acc._t = setTimeout(fixarAltura, 150); });
    document.fonts?.ready.then(fixarAltura);
  });
}

/* ------------------------------------------------------------------ Filtro (Lojas, Blog) */
function initFilters() {
  $$('[data-filter]').forEach((root) => {
    const buttons = $$('[data-filter-btn]', root);
    const list = root.querySelector('[data-filter-list]');
    const items = $$('[data-filter-item]', list);
    let tl = null;
    buttons.forEach((btn) => btn.addEventListener('click', () => {
      const val = btn.dataset.filterBtn;
      if (root.dataset.active === val) return;
      root.dataset.active = val;
      buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
      const match = (it) => val === 'todos' || it.dataset.filterItem.split(' ').includes(val);
      const apply = () => {
        items.forEach((it) => { it.hidden = !match(it); });
        list.scrollLeft = 0; // carrossel do mobile volta ao início
        ScrollTrigger.refresh();
      };
      if (reduced) { apply(); return; }
      tl?.kill();
      gsap.killTweensOf(items); // cancela a entrada em cascata pendente para não brigar com o filtro
      gsap.set(items, { autoAlpha: 1, y: 0 });
      const visiveis = items.filter((it) => !it.hidden);
      // trava a altura durante a troca para a página não "pular"
      list.style.minHeight = `${list.offsetHeight}px`;
      tl = gsap.timeline({ onComplete: () => { list.style.minHeight = ''; } })
        .to(visiveis, { autoAlpha: 0, y: 12, duration: 0.22, ease: 'power2.in', stagger: 0.015 })
        .add(() => {
          apply();
          list.style.minHeight = '';
          const novos = items.filter((it) => !it.hidden);
          gsap.fromTo(novos, { autoAlpha: 0, y: 24 }, { autoAlpha: 1, y: 0, duration: 0.6, ease: EASE, stagger: 0.05, clearProps: 'transform' });
        });
      root.dispatchEvent(new CustomEvent('filter:change', { detail: val }));
    }));
  });
}

/* ------------------------------------------------------------------ Botões magnéticos */
function initMagnetic() {
  if (!finePointer || reduced) return;
  $$('.btn, .nav-cta').forEach((btn) => {
    const xTo = gsap.quickTo(btn, 'x', { duration: 0.5, ease: 'power3.out' });
    const yTo = gsap.quickTo(btn, 'y', { duration: 0.5, ease: 'power3.out' });
    btn.addEventListener('pointermove', (e) => {
      const r = btn.getBoundingClientRect();
      xTo((e.clientX - r.left - r.width / 2) * 0.18);
      yTo((e.clientY - r.top - r.height / 2) * 0.28);
    });
    btn.addEventListener('pointerleave', () => { xTo(0); yTo(0); });
  });
}

/* ------------------------------------------------------------------ Artigo: progresso e sumário */
function initArticle() {
  const bar = document.querySelector('[data-progress]');
  const body = document.querySelector('[data-article-body]');
  if (bar && body) {
    gsap.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: body, start: 'top 120px', end: 'bottom bottom', scrub: true } });
  }
  const toc = document.querySelector('[data-toc]');
  if (toc && body) {
    const links = $$('a[href^="#"]', toc);
    // ativo = o último título que já passou de 45% da tela (no topo, o primeiro; no fim da página, o último)
    const titulos = links.map((a) => document.querySelector(a.getAttribute('href')));
    let atual = -1;
    const marcar = () => {
      const linha = window.innerHeight * 0.45;
      let n = titulos.reduce((acc, h, i) => (h && h.getBoundingClientRect().top < linha ? i : acc), 0);
      if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) n = titulos.length - 1;
      if (n === atual) return;
      atual = n;
      links.forEach((l, i) => (i === n ? l.setAttribute('aria-current', 'true') : l.removeAttribute('aria-current')));
    };
    ScrollTrigger.create({ start: 0, end: 'max', onUpdate: marcar, onRefresh: marcar });
    marcar();
  }
}

/* ------------------------------------------------------------------ Transição entre páginas */
function initPageTransitions() {
  const cortina = document.querySelector('.page-curtain');
  if (!cortina) return;
  const logo = cortina.querySelector('img');
  // entrada: a página abriu coberta; a cortina sobe e revela o conteúdo
  if (html.classList.contains('tr-entrada')) {
    setTimeout(() => { if (html.classList.contains('tr-entrada')) { gsap.set(cortina, { scaleY: 0 }); html.classList.remove('tr-entrada'); } }, 1500);
    gsap.timeline({ onComplete: () => html.classList.remove('tr-entrada') })
      .to(logo, { autoAlpha: 0, y: -8, duration: 0.15, ease: 'power2.in' })
      .to(cortina, { scaleY: 0, transformOrigin: 'top', duration: 0.42, ease: 'power3.inOut' }, 0.05);
  }
  // saída: a cortina sobe de baixo cobrindo a tela e só então navega
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank') return;
    const url = new URL(a.href, location.href);
    if (url.origin !== location.origin || url.pathname === location.pathname || a.hasAttribute('download')) return;
    e.preventDefault();
    try { sessionStorage.setItem('pj-tr', '1'); } catch (err) { /* sem storage: só não haverá a entrada */ }
    let foi = false;
    const ir = () => { if (!foi) { foi = true; location.href = url.href; } };
    setTimeout(ir, 450); // garantia: navega mesmo se a animação for pausada (aba em segundo plano)
    gsap.timeline({ onComplete: ir })
      .fromTo(cortina, { scaleY: 0, transformOrigin: 'bottom' }, { scaleY: 1, duration: 0.32, ease: 'power3.inOut' })
      .fromTo(logo, { autoAlpha: 0, y: 8 }, { autoAlpha: 0.9, y: 0, duration: 0.15, ease: 'power2.out' }, '-=0.12');
  });
  // pré-carrega a página ao passar o mouse/tocar no link: a troca fica quase instantânea
  const prontas = new Set();
  const prefetch = (e) => {
    const a = e.target.closest?.('a[href]');
    if (!a || a.target === '_blank') return;
    const url = new URL(a.href, location.href);
    if (url.origin !== location.origin || url.pathname === location.pathname || prontas.has(url.pathname)) return;
    prontas.add(url.pathname);
    const l = document.createElement('link');
    l.rel = 'prefetch';
    l.href = url.pathname;
    document.head.appendChild(l);
  };
  document.addEventListener('pointerover', prefetch, { passive: true });
  document.addEventListener('touchstart', prefetch, { passive: true });
  // voltar pelo histórico (bfcache): garante a tela descoberta
  window.addEventListener('pageshow', (e) => { if (e.persisted) { gsap.set(cortina, { scaleY: 0 }); html.classList.remove('tr-entrada'); } });
}

/* ------------------------------------------------------------------ Vídeo sob demanda (poster + play) */
function initVideos() {
  $$('[data-video]').forEach((box) => {
    const btn = box.querySelector('button');
    btn?.addEventListener('click', () => {
      const v = document.createElement('video');
      v.src = box.dataset.video;
      v.controls = true;
      v.playsInline = true;
      v.autoplay = true;
      v.className = 'absolute inset-0 h-full w-full object-cover';
      if (box.dataset.poster) v.poster = box.dataset.poster;
      box.appendChild(v);
      btn.remove();
      v.play().catch(() => {});
      v.focus();
    }, { once: true });
  });
}

/* ------------------------------------------------------------------ Copiar link (artigo) */
function initCopyLink() {
  $$('[data-copy-link]').forEach((btn) => btn.addEventListener('click', async () => {
    const label = btn.textContent;
    try { await navigator.clipboard.writeText(btn.dataset.copyLink); btn.textContent = 'Link copiado!'; } catch { btn.textContent = btn.dataset.copyLink; }
    setTimeout(() => { btn.textContent = label; }, 2200);
  }));
}

/* ------------------------------------------------------------------ Liquid glass
   Técnica ruri.design/glass: um mapa de deslocamento faz o fundo "dobrar" nas
   bordas arredondadas, como vidro curvo; centro intacto e transição suave.
   Vale para o header (.site-header__glass-efeito) e para qualquer [data-liquid].
   Cada elemento ganha seu próprio filtro SVG e um mapa no seu formato/raio.
   Só no Chromium (backdrop-filter aceita url()); nos demais fica o vidro fosco do CSS. */
function initLiquidGlass() {
  if (html.dataset.vidro === 'fosco') return;
  const isChrome = /Chrome/.test(navigator.userAgent) && /Google Inc/.test(navigator.vendor);
  if (!isChrome) return;
  const alvos = [document.querySelector('.site-header__glass-efeito'), ...$$('[data-liquid]')].filter(Boolean);
  if (!alvos.length) return;

  const NS = 'http://www.w3.org/2000/svg';
  const svg = document.createElementNS(NS, 'svg');
  svg.setAttribute('width', '0');
  svg.setAttribute('height', '0');
  svg.setAttribute('aria-hidden', 'true');
  svg.style.position = 'absolute';
  document.body.appendChild(svg);
  const canvas = document.createElement('canvas');
  // canvas na CPU (willReadFrequently): o toDataURL não espera a GPU, que na
  // carga da página está ocupada decodificando as fotos
  const ctx = canvas.getContext('2d', { willReadFrequently: true });
  const tile = document.createElement('canvas');
  const tctx = tile.getContext('2d', { willReadFrequently: true });

  // O mapa só varia nos cantos; nas laterais retas cada coluna/linha se repete.
  // Calcula um "9-slice" pequeno (cantos + 1px de miolo) e estica o miolo:
  // resultado idêntico ao cálculo pixel a pixel, com uma fração do custo.
  const faixas = (total, canto) => (total <= canto * 2 + 1
    ? [[0, total, 0, total]] // pequeno demais para fatiar: calcula inteiro
    : [[0, canto, 0, canto], [canto, 1, canto, total - canto * 2], [canto + 1, canto, total - canto, canto]]);
  const mapa = (w, h, r, aro) => {
    const cz = Math.ceil(r);
    const fx = faixas(w, cz);
    const fy = faixas(h, cz);
    const tw = fx.reduce((s, f) => s + f[1], 0);
    const th = fy.reduce((s, f) => s + f[1], 0);
    // coordenada real (no elemento) de cada pixel do recorte
    const real = (f, t) => { for (const [sx, sw, dx] of f) if (t < sx + sw) return dx + (t - sx); return 0; };
    tile.width = tw;
    tile.height = th;
    const img = tctx.createImageData(tw, th);
    for (let ty = 0; ty < th; ty++) {
      const y = real(fy, ty);
      for (let tx = 0; tx < tw; tx++) {
        const x = real(fx, tx);
        // ponto mais próximo no retângulo interno (cantos arredondados de raio r)
        const cx = Math.min(Math.max(x + 0.5, r), w - r);
        const cy = Math.min(Math.max(y + 0.5, r), h - r);
        const dx = x + 0.5 - cx;
        const dy = y + 0.5 - cy;
        const dist = Math.hypot(dx, dy);
        const i = (ty * tw + tx) * 4;
        img.data[i + 1] = 128;
        img.data[i + 3] = 255;
        if (!dist) { img.data[i] = 128; img.data[i + 2] = 128; continue; }
        const t = Math.min(Math.max(1 - (r - dist) / aro, 0), 1); // 0 no miolo → 1 na borda
        const mag = t * t * t;                                      // curva suave (borda macia)
        img.data[i] = 128 - (dy / dist) * mag * 127;     // R = deslocamento em y
        img.data[i + 2] = 128 - (dx / dist) * mag * 127; // B = deslocamento em x
      }
    }
    tctx.putImageData(img, 0, 0);
    canvas.width = w;
    canvas.height = h;
    ctx.imageSmoothingEnabled = false;
    for (const [sx, sw, dx, dw] of fx) for (const [sy, sh, dy, dh] of fy) ctx.drawImage(tile, sx, sy, sw, sh, dx, dy, dw, dh);
    return canvas.toDataURL();
  };

  alvos.forEach((el, n) => {
    const id = `lg-${n}`;
    const blur = parseFloat(el.dataset.liquidBlur || 3.2);
    const forca = parseFloat(el.dataset.liquid || 38);
    const filtro = document.createElementNS(NS, 'filter');
    filtro.setAttribute('id', id);
    filtro.setAttribute('x', '0');
    filtro.setAttribute('y', '0');
    filtro.setAttribute('width', '100%');
    filtro.setAttribute('height', '100%');
    filtro.setAttribute('color-interpolation-filters', 'sRGB');
    filtro.innerHTML = `<feImage x="0" y="0" width="1" height="1" preserveAspectRatio="none" result="map"/>
      <feGaussianBlur in="SourceGraphic" stdDeviation="${blur}" result="blur"/>
      <feDisplacementMap in="blur" in2="map" scale="${forca}" xChannelSelector="B" yChannelSelector="R"/>`;
    svg.appendChild(filtro);
    const feImage = filtro.querySelector('feImage');

    let tamanho = '';
    const build = () => {
      const w = Math.round(el.offsetWidth);
      const h = Math.round(el.offsetHeight);
      if (!w || !h || tamanho === `${w}x${h}`) return; // mesmo tamanho: o mapa não muda
      tamanho = `${w}x${h}`;
      // raio do elemento (pílula = metade da altura)
      const raioCss = parseFloat(el.dataset.liquidRaio || getComputedStyle(el).borderTopLeftRadius) || 0;
      const r = Math.max(1, Math.min(raioCss, w / 2, h / 2));
      const aro = Math.min(r * 0.95, 30); // largura da zona que refrata
      feImage.setAttribute('href', mapa(w, h, r, aro));
      feImage.setAttribute('width', w);
      feImage.setAttribute('height', h);
    };
    let t;
    const rebuild = () => { clearTimeout(t); t = setTimeout(build, 80); };
    build();
    el.style.backdropFilter = `url(#${id})`;
    el.style.webkitBackdropFilter = `url(#${id})`;
    el.classList.add('is-liquid');
    new ResizeObserver(rebuild).observe(el);
  });
  html.classList.add('lg-ativo');
}

/* ------------------------------------------------------------------ Leitura ampliada (acessibilidade)
   Botão no header: texto maior e mais contraste (azuis levemente mais escuros).
   A escolha fica salva no navegador; a troca anima tamanhos e cores. */
function initA11y() {
  const btn = document.querySelector('[data-a11y]');
  if (!btn) return;
  const sync = () => {
    const on = html.classList.contains('a11y-ampliado');
    btn.setAttribute('aria-pressed', String(on));
    btn.setAttribute('aria-label', on ? 'Desativar leitura ampliada' : 'Ativar leitura ampliada: texto maior e mais contraste');
  };
  sync();
  // troca com desfoque: a página desfoca levemente, os tamanhos mudam por baixo
  // do véu e ela volta a ficar nítida — sem as letras "pularem"
  const alvo = () => [document.querySelector('main'), document.querySelector('.site-footer')].filter(Boolean);
  let tl;
  btn.addEventListener('click', () => {
    const ligar = !html.classList.contains('a11y-ampliado');
    try { localStorage.setItem('pj-a11y', ligar ? '1' : '0'); } catch (e) { /* sem storage */ }
    if (reduced) { html.classList.toggle('a11y-ampliado', ligar); sync(); ScrollTrigger.refresh(); return; }
    tl?.kill();
    tl = gsap.timeline()
      .to(alvo(), { filter: 'blur(10px)', opacity: 0.55, scale: 0.992, duration: 0.28, ease: 'power2.in' })
      .add(() => {
        html.classList.add('a11y-transicao');
        html.classList.toggle('a11y-ampliado', ligar);
        sync();
      })
      .to(alvo(), { filter: 'blur(0px)', opacity: 1, scale: 1, duration: 0.6, ease: 'power3.out', delay: 0.12, clearProps: 'filter,opacity,scale' })
      .add(() => { html.classList.remove('a11y-transicao'); ScrollTrigger.refresh(); });
  });
}

/* ------------------------------------------------------------------ Destaque dos cards no toque
   Sem mouse não existe hover: o card .hcard mais perto do centro da tela
   recebe .is-foco enquanto a pessoa rola. */
function initFocoCards() {
  if (window.matchMedia('(hover: hover)').matches) return;
  const cards = $$('.hcard');
  if (!cards.length) return;
  let atual = null;
  const atualizar = () => {
    const meio = window.innerHeight / 2;
    let melhor = null;
    let dist = Infinity;
    cards.forEach((c) => {
      const r = c.getBoundingClientRect();
      if (r.bottom < 0 || r.top > window.innerHeight) return;
      const d = Math.abs(r.top + r.height / 2 - meio);
      if (d < dist) { dist = d; melhor = c; }
    });
    // só destaca se o card estiver de fato perto do centro
    if (melhor && dist > window.innerHeight * 0.35) melhor = null;
    if (melhor === atual) return;
    atual?.classList.remove('is-foco');
    melhor?.classList.add('is-foco');
    atual = melhor;
  };
  // no máximo a cada 60ms durante o scroll, com uma checagem final ao parar
  let ultimo = 0;
  let fim;
  window.addEventListener('scroll', () => {
    const agora = performance.now();
    if (agora - ultimo > 60) { ultimo = agora; atualizar(); }
    clearTimeout(fim);
    fim = setTimeout(atualizar, 100);
  }, { passive: true });
  window.addEventListener('resize', atualizar);
  atualizar();
}

/* ------------------------------------------------------------------ Aviso de cookies (LGPD)
   Decisão do cliente: a medição (GTM/GA4, ids em <html data-gtm / data-ga4>) já vem ativa do
   servidor; quem recusa deixa de ser medido na hora (Consent Mode negado + cookies _ga apagados)
   e, nas próximas páginas, o servidor nem inclui o GTM. A escolha fica no cookie pj_consent
   ("v1.a1" aceita, "v1.a0" recusa) por 12 meses; ignorar o aviso mantém a medição. */
function initCookies() {
  const box = document.querySelector('[data-cookie]');
  if (!box) return;
  const painel = box.querySelector('[data-cookie-painel]');
  const abrir = box.querySelector('[data-cookie-abrir]');
  const ok = box.querySelector('[data-cookie-ok]');
  const recusar = box.querySelector('[data-cookie-recusar]');
  const chk = box.querySelector('[data-cookie-analytics]');
  const lerEscolha = () => { const m = document.cookie.match(/(?:^|; )pj_consent=v1\.a([01])/); return m ? m[1] === '1' : null; };

  // o gtag do Google exige o objeto arguments (não um array): usa o do <head> ou cria um igual
  window.dataLayer = window.dataLayer || [];
  const gtag = window.gtag || (window.gtag = function gtag() { window.dataLayer.push(arguments); }); // eslint-disable-line prefer-rest-params
  const todos = (v) => ({ analytics_storage: v, ad_storage: v, ad_user_data: v, ad_personalization: v });
  // o servidor já incluiu o GTM se a pessoa não tinha recusado
  let medindo = !!(html.dataset.gtm || html.dataset.ga4) && lerEscolha() !== false;
  const carregarMedicao = () => {
    const { gtm, ga4 } = html.dataset;
    if (medindo || (!gtm && !ga4)) return;
    medindo = true; // tinha recusado e mudou de ideia: carrega agora
    gtag('consent', 'update', todos('granted'));
    const sc = document.createElement('script');
    sc.async = true;
    if (gtm) {
      window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
      sc.src = `https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(gtm)}`;
    } else {
      gtag('js', new Date());
      gtag('config', ga4);
      sc.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(ga4)}`;
    }
    document.head.appendChild(sc);
  };
  const pararMedicao = () => {
    gtag('consent', 'update', todos('denied'));
    // apaga os cookies do Google Analytics já criados (no domínio atual e no principal)
    const dominio = location.hostname.replace(/^www\./, '');
    document.cookie.split('; ').map((c) => c.split('=')[0]).filter((n) => /^_ga/.test(n)).forEach((n) => {
      [location.hostname, `.${dominio}`].forEach((d) => { document.cookie = `${n}=; Max-Age=0; path=/; domain=${d}`; });
      document.cookie = `${n}=; Max-Age=0; path=/`;
    });
    medindo = false;
  };

  const modoConfig = (on) => {
    painel.hidden = !on;
    recusar.hidden = !on;
    abrir.hidden = on;
    abrir.setAttribute('aria-expanded', String(on));
    ok.textContent = on ? 'Salvar escolha' : 'Ok';
  };
  const mostrar = (config) => {
    chk.checked = lerEscolha() !== false; // medição ativa por padrão (decisão do cliente)
    modoConfig(config);
    box.hidden = false;
    if (!reduced) gsap.fromTo(box, { autoAlpha: 0, y: 24 }, { autoAlpha: 1, y: 0, duration: 0.7, ease: EASE });
    if (config) chk.focus();
  };
  const fechar = () => {
    const fim = () => { box.hidden = true; };
    if (reduced) fim(); else gsap.to(box, { autoAlpha: 0, y: 16, duration: 0.35, ease: 'power2.in', onComplete: fim });
  };
  const salvar = (aceita) => {
    const seguro = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `pj_consent=v1.a${aceita ? 1 : 0}; Max-Age=31536000; path=/; SameSite=Lax${seguro}`;
    if (aceita) carregarMedicao(); else pararMedicao();
    fechar();
  };

  abrir.addEventListener('click', () => { modoConfig(true); chk.focus(); });
  ok.addEventListener('click', () => salvar(painel.hidden ? true : chk.checked));
  recusar.addEventListener('click', () => salvar(false));
  box.addEventListener('keydown', (e) => { if (e.key === 'Escape' && lerEscolha() !== null) fechar(); });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-cookie-config]')) return;
    e.preventDefault();
    mostrar(true);
  });

  // sem escolha ainda: aparece depois da entrada da página, sem competir com a hero
  if (lerEscolha() === null) setTimeout(() => mostrar(false), reduced ? 0 : 1400 + ATRASO * 1000);
}

/* ------------------------------------------------------------------ Boot */
function boot() {
  initHeader();
  initA11y();
  initLiquidGlass();
  initAnchors();
  initAccordions();
  initFilters();
  initLoops();
  initFocoCards();
  initVideos();
  initCopyLink();
  initCookies();
  initArticle(); // barra de leitura e sumário são funcionais: valem também sem animação
  // módulos das seções: funcionais, valem também com movimento reduzido (cada um checa `reduced` se precisar)
  initComparador({ reduced });
  initFitas({ reduced });
  initFaq();
  initVideoPreguicoso({ reduced });
  if (reduced) {
    html.classList.remove('anim');
    window.__pjReady = true;
    return;
  }
  initPageTransitions();
  initHero();
  initReveal();
  initParallax();
  initGiant();
  initDraw();
  initCounters();
  initMagnetic();
  window.__pjReady = true;
  document.fonts?.ready.then(() => ScrollTrigger.refresh());
  window.addEventListener('load', () => ScrollTrigger.refresh());
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
