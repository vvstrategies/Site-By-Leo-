// Funções comuns aos scripts de verificação (shot.mjs, checar.mjs).
// Playwright headless (Chromium). Nada aqui depende do conteúdo do site.
import { chromium } from 'playwright';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

export const SITE_DIR = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
export const PROJETO_DIR = path.resolve(SITE_DIR, '..');
export const HANDOFF_DIR = path.join(PROJETO_DIR, '_handoff');
export const BASE_PADRAO = process.env.SITE_BASE || 'http://localhost:8080';
export const LARGURAS_PADRAO = [360, 390, 768, 1440];

/** Lê argumentos no formato --chave=valor / --flag; o resto vira posicional. */
export function lerArgs(argv = process.argv.slice(2)) {
  const o = { _: [] };
  for (const a of argv) {
    const m = a.match(/^--([^=]+)(?:=(.*))?$/);
    if (m) o[m[1]] = m[2] === undefined ? true : m[2];
    else o._.push(a);
  }
  return o;
}

export const listaLarguras = (v) => (v ? String(v).split(',').map((n) => parseInt(n, 10)).filter(Boolean) : LARGURAS_PADRAO);

/** Altura do viewport por largura (aproxima aparelhos reais). */
export const alturaPara = (w) => (w <= 430 ? 844 : w <= 820 ? 1024 : 900);

export async function abrirNavegador() {
  return chromium.launch({ headless: true });
}

/** Contexto por largura: toque + isMobile em telas de celular (ativa os ramos hover:none do CSS). */
export async function novoContexto(browser, largura, base) {
  const mobile = largura <= 430;
  const ctx = await browser.newContext({
    viewport: { width: largura, height: alturaPara(largura) },
    deviceScaleFactor: 1,
    isMobile: mobile,
    hasTouch: mobile,
    locale: 'pt-BR',
    reducedMotion: 'no-preference',
  });
  // Esconde o aviso de cookies nos prints (escolha já salva).
  const url = new URL(base);
  await ctx.addCookies(['pj_consent'].map((name) => ({ name, value: 'v1.a1', domain: url.hostname, path: '/' })));
  return ctx;
}

/** Desfaz a conversão de caminho do Git Bash (MSYS): "/sobre" vira "C:/Program Files/Git/sobre". */
export function normalizarRota(rota) {
  return String(rota).replace(/\\/g, '/').replace(/^[A-Za-z]:\/.*?\/Git(?=\/|$)/i, '') || '/';
}

export function urlDe(rota, base = BASE_PADRAO) {
  rota = normalizarRota(rota);
  if (/^https?:\/\//.test(rota)) return rota;
  return base.replace(/\/$/, '') + (rota.startsWith('/') ? rota : '/' + rota);
}

/**
 * Prepara a página para o print: espera fontes, força o carregamento das imagens
 * preguiçosas, rola até o fim em passos (dispara data-reveal/ScrollTrigger), volta ao topo
 * e espera as animações assentarem.
 */
export async function prepararPagina(page, { voltarAoTopo = true } = {}) {
  await page.evaluate(() => document.fonts && document.fonts.ready);
  await page.evaluate(() => {
    document.querySelectorAll('img[loading="lazy"]').forEach((i) => { i.loading = 'eager'; });
  });
  await page.evaluate(async () => {
    const espera = (ms) => new Promise((r) => setTimeout(r, ms));
    const passo = Math.max(200, Math.floor(window.innerHeight * 0.6));
    let y = 0;
    for (let i = 0; i < 400; i++) {
      const fim = document.documentElement.scrollHeight - window.innerHeight;
      if (y >= fim) break;
      y = Math.min(y + passo, fim);
      window.scrollTo(0, y);
      if (window.__lenis && window.__lenis.scrollTo) window.__lenis.scrollTo(y, { immediate: true });
      await espera(90);
    }
    await espera(400);
  });
  await esperarImagens(page);
  if (voltarAoTopo) {
    await page.evaluate(() => {
      window.scrollTo(0, 0);
      if (window.__lenis && window.__lenis.scrollTo) window.__lenis.scrollTo(0, { immediate: true });
    });
  }
  await page.waitForTimeout(1400);
}

export async function esperarImagens(page, timeout = 15000) {
  await page
    .waitForFunction(
      () => Array.from(document.images).every((i) => i.complete),
      null,
      { timeout },
    )
    .catch(() => {});
}

/** Nome de arquivo seguro a partir da rota: "/" → "home", "/servicos/x" → "servicos-x". */
export function slugRota(rota) {
  let r = normalizarRota(rota).replace(/^https?:\/\/[^/]+/, '');
  const [p, q] = r.split('?');
  let s = p.replace(/^\/+|\/+$/g, '').replace(/[^a-z0-9]+/gi, '-').toLowerCase() || 'home';
  if (q) s += '--' + q.replace(/[^a-z0-9]+/gi, '-').toLowerCase().replace(/^-|-$/g, '');
  return s;
}

export const slugTexto = (s) =>
  String(s).normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 60);

/** Confere se o servidor responde; encerra com mensagem clara se não. */
export async function exigirServidor(base) {
  try {
    const r = await fetch(base, { method: 'GET' });
    if (!r.ok && r.status >= 500) throw new Error('HTTP ' + r.status);
  } catch (e) {
    console.error(`Servidor fora do ar em ${base} (${e.message}). Rode "npm run serve" em site/ ou passe --base=...`);
    process.exit(2);
  }
}
