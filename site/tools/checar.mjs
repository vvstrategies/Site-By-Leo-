#!/usr/bin/env node
// Gate automático de qualidade (Playwright headless). Sai com código ≠ 0 se algo falhar.
//
//   node tools/checar.mjs [--rotas=/,/about,...] [--larguras=360,390,768,1440] [--midias] [--layout]
//                         [--proibidas=termo1,termo2]
//                         [--base=http://localhost:8080] [--paralelo=4] [--json=<arquivo>]
//
// Em cada rota × largura confere:
//   1. sem rolagem horizontal (scrollWidth > largura pedida/clientWidth, no topo e depois de rolar até o fim)
//   2. sem erro de console nem exceção de JS
//   3. nenhuma imagem/vídeo/poster/fonte/CSS/JS com HTTP ≥ 400 (inclui src de <video>/<source>
//      e poster, testados direto, porque vídeo com preload="none" não é baixado pelo navegador)
//   4. todo <img> tem atributo alt (alt="" vale para imagem decorativa)
//   5. nenhum texto "Riveliny", "WhatsApp", "wa.me", "PJ Higieniza" (nem os termos de --proibidas) no HTML
//   6. --layout: AVISOS de vazio (coluna com folga grande ao lado de outra mais cheia) e de mídia vertical
//      recortada em caixa horizontal. Heurística: cada aviso precisa ser OLHADO no print; não reprova sozinho.
// A rota de 404 (/__checar-404) também é testada: precisa responder 404 e passar nos itens acima.
// Rotas: --rotas ou, por padrão, todas as do /sitemap.xml (lista central em app/rotas.php).
//
// --midias: lista quais fotos (F01–F21) e vídeos (V01–V22) do manifesto app/data/midia.php (chaves 'fotos'/'videos')
//           não aparecem em nenhuma página (meta da revisão final: zero). Conta como falha.
import fs from 'node:fs';
import path from 'node:path';
import { execFileSync } from 'node:child_process';
import {
  lerArgs, listaLarguras, abrirNavegador, novoContexto, urlDe, prepararPagina,
  exigirServidor, BASE_PADRAO, SITE_DIR, normalizarRota,
} from './lib/navegador.mjs';

const args = lerArgs();
const base = (args.base || BASE_PADRAO).replace(/\/$/, '');
const larguras = listaLarguras(args.larguras);
const paralelo = Math.max(1, parseInt(args.paralelo || '4', 10));
const ROTA_404 = '/__checar-404';
// sempre proibidos (BY LEO): referência, cliente anterior e canal que o cliente não usa. Mais termos: --proibidas=a,b
const PROIBIDAS = ['Riveliny', 'WhatsApp', 'wa.me', 'PJ Higieniza', ...String(args.proibidas || '').split(',').map((t) => t.trim()).filter(Boolean)];
const LAYOUT = Boolean(args.layout);

await exigirServidor(base);

async function rotasDoSitemap() {
  const xml = await (await fetch(base + '/sitemap.xml')).text();
  return [...xml.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => new URL(m[1]).pathname);
}

let rotas = typeof args.rotas === 'string'
  ? args.rotas.split(',').map((r) => normalizarRota(r.trim())).filter(Boolean)
  : [...(await rotasDoSitemap()), ROTA_404];
rotas = [...new Set(rotas)];

// ---------------------------------------------------------------- checagem de URLs de mídia
const cacheStatus = new Map();
async function statusDe(url) {
  if (!cacheStatus.has(url)) {
    cacheStatus.set(url, (async () => {
      try {
        let r = await fetch(url, { method: 'HEAD' });
        if (r.status === 405 || r.status === 501) r = await fetch(url, { headers: { Range: 'bytes=0-0' } });
        return r.status;
      } catch (e) {
        return 0;
      }
    })());
  }
  return cacheStatus.get(url);
}

const avisosLayout = new Set();
const usados = new Set(); // caminhos de mídia vistos em alguma página (para --midias)

async function checar(browser, rota, largura) {
  const problemas = [];
  const ctx = await novoContexto(browser, largura, base);
  const page = await ctx.newPage();
  page.on('console', (m) => {
    if (m.type() === 'error') {
      const t = m.text();
      // o 404 do próprio documento na rota de teste não é erro do site
      if (rota === ROTA_404 && /status of 404/.test(t) && !/\.(webp|png|jpe?g|svg|mp4|webm|woff2?|css|js)/i.test(t)) return;
      problemas.push(`console: ${t.slice(0, 220)}`);
    }
  });
  page.on('pageerror', (e) => problemas.push(`erro de JS: ${e.message.slice(0, 220)}`));
  page.on('response', (r) => {
    const tipo = r.request().resourceType();
    if (r.status() >= 400 && ['image', 'media', 'font', 'stylesheet', 'script'].includes(tipo)) {
      problemas.push(`HTTP ${r.status()} (${tipo}): ${r.url().replace(base, '')}`);
    }
  });

  let resp;
  try {
    resp = await page.goto(urlDe(rota, base), { waitUntil: 'load', timeout: 60000 });
  } catch (e) {
    problemas.push(`não carregou: ${e.message.split('\n')[0]}`);
    await ctx.close();
    return problemas;
  }
  const status = resp ? resp.status() : 0;
  if (rota === ROTA_404) {
    if (status !== 404) problemas.push(`rota inexistente respondeu HTTP ${status} (esperado 404)`);
  } else if (status >= 400) {
    problemas.push(`HTTP ${status} na própria página`);
  }

  const larguraTopo = await page.evaluate(() => ({ sw: document.documentElement.scrollWidth, iw: window.innerWidth }));
  await prepararPagina(page);
  if (LAYOUT) await page.evaluate(() => { window.__layout = true; });
  const info = await page.evaluate(() => {
    const abs = (u) => { try { return new URL(u, location.href).href; } catch { return null; } };
    const midia = new Set();
    document.querySelectorAll('img').forEach((i) => {
      if (i.currentSrc) midia.add(i.currentSrc);
      if (i.getAttribute('src')) midia.add(abs(i.getAttribute('src')));
      (i.getAttribute('srcset') || '').split(',').forEach((p) => { const u = p.trim().split(/\s+/)[0]; if (u) midia.add(abs(u)); });
    });
    document.querySelectorAll('source').forEach((s) => {
      if (s.getAttribute('src')) midia.add(abs(s.getAttribute('src')));
      (s.getAttribute('srcset') || '').split(',').forEach((p) => { const u = p.trim().split(/\s+/)[0]; if (u) midia.add(abs(u)); });
    });
    document.querySelectorAll('video').forEach((v) => {
      ['src', 'poster', 'data-src'].forEach((a) => { if (v.getAttribute(a)) midia.add(abs(v.getAttribute(a))); });
    });
    document.querySelectorAll('[data-src],[data-poster],[data-bg]').forEach((el) => {
      ['data-src', 'data-poster', 'data-bg'].forEach((a) => { if (el.getAttribute(a)) midia.add(abs(el.getAttribute(a))); });
    });
    document.querySelectorAll('[style*="url("]').forEach((el) => {
      for (const m of el.getAttribute('style').matchAll(/url\(["']?([^"')]+)["']?\)/g)) midia.add(abs(m[1]));
    });
    const avisos = [];
    if (window.__layout) {
      const vis = (r) => r.width > 40 && r.height > 40;
      const desc = (el) => (el.id ? '#' + el.id : '') + (el.className && typeof el.className === 'string' ? '.' + el.className.trim().split(/\s+/).slice(0, 2).join('.') : '') || el.tagName.toLowerCase();
      document.querySelectorAll('section *, main > *').forEach((pai) => {
        const cs = getComputedStyle(pai);
        if (!/grid|flex/.test(cs.display) || cs.flexDirection.startsWith('column')) return;
        const filhos = [...pai.children].filter((f) => vis(f.getBoundingClientRect()) && getComputedStyle(f).position !== 'absolute');
        if (filhos.length < 2) return;
        const rs = filhos.map((f) => f.getBoundingClientRect());
        const topo = Math.min(...rs.map((r) => r.top));
        const linha = filhos.filter((f, i) => Math.abs(rs[i].top - topo) < 24);
        if (linha.length < 2) return;
        linha.forEach((f) => {
          const r = f.getBoundingClientRect();
          let minT = Infinity, maxB = -Infinity;
          f.querySelectorAll('*').forEach((d) => {
            const c = getComputedStyle(d);
            if (c.position === 'absolute' || c.position === 'fixed' || c.display === 'none' || c.visibility === 'hidden') return;
            const dr = d.getBoundingClientRect();
            if (dr.width < 4 || dr.height < 4) return;
            minT = Math.min(minT, dr.top); maxB = Math.max(maxB, dr.bottom);
          });
          if (!isFinite(minT)) return;
          const folga = Math.max(minT - r.top, r.bottom - maxB);
          const irmaos = linha.filter((x) => x !== f).map((x) => x.getBoundingClientRect().height);
          if (folga > 180 && folga > r.height * 0.3 && Math.max(...irmaos) > r.height * 0.6) {
            avisos.push(`vazio de ~${Math.round(folga)}px em ${desc(f)} (dentro de ${desc(pai)}), ao lado de coluna mais cheia`);
          }
        });
      });
      document.querySelectorAll('img, video').forEach((m) => {
        const r = m.getBoundingClientRect();
        if (!vis(r)) return;
        const nw = m.naturalWidth || m.videoWidth, nh = m.naturalHeight || m.videoHeight;
        if (!nw || !nh) return;
        const fit = getComputedStyle(m).objectFit;
        if (nh > nw * 1.15 && r.width > r.height * 1.1 && (fit === 'cover' || fit === 'fill')) {
          avisos.push(`mídia vertical (${nw}x${nh}) em caixa horizontal (${Math.round(r.width)}x${Math.round(r.height)}): ${(m.getAttribute('src') || m.getAttribute('data-src') || m.currentSrc || '').split('/').pop()}`);
        }
      });
    }
    const semAlt = [...document.querySelectorAll('img:not([alt])')].map((i) => i.getAttribute('src') || i.currentSrc || '(sem src)');
    return {
      sw: document.documentElement.scrollWidth,
      bw: document.body.scrollWidth,
      iw: window.innerWidth,
      cw: document.documentElement.clientWidth,
      midia: [...midia].filter(Boolean),
      semAlt,
      avisos,
      html: document.documentElement.outerHTML,
    };
  });

  // No modo celular o innerWidth cresce junto com a página: compare com a largura pedida (e com o clientWidth).
  const sw = Math.max(info.sw, info.bw, larguraTopo.sw);
  const limite = Math.min(largura, info.cw || largura);
  if (sw > limite) problemas.push(`rolagem horizontal: scrollWidth ${sw}px > ${limite}px (largura pedida ${largura}px)`);
  info.semAlt.forEach((s) => problemas.push(`img sem alt: ${s}`));
  for (const termo of PROIBIDAS) {
    const esc = termo.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const m = info.html.match(new RegExp(`.{0,60}${esc}.{0,60}`, 'i'));
    if (m) problemas.push(`termo proibido "${termo}" no HTML: …${m[0].replace(/\s+/g, ' ')}…`);
  }
  info.avisos.forEach((a) => avisosLayout.add(`${rota} @ ${largura}px: ${a}`));

  for (const u of info.midia) {
    if (!u.startsWith(base)) continue;
    const p = decodeURI(new URL(u).pathname);
    usados.add(p);
    if (/\.(webp|png|jpe?g|gif|svg|avif|mp4|webm|mov)$/i.test(p)) {
      const st = await statusDe(u);
      if (st >= 400 || st === 0) problemas.push(`HTTP ${st || 'falhou'} (mídia): ${p}`);
    }
  }
  await ctx.close();
  return [...new Set(problemas)];
}

// ---------------------------------------------------------------- execução
const browser = await abrirNavegador();
const tarefas = [];
for (const r of rotas) for (const w of larguras) tarefas.push([r, w]);
const resultados = [];
let i = 0;
const t0 = Date.now();
await Promise.all(Array.from({ length: Math.min(paralelo, tarefas.length) }, async () => {
  while (i < tarefas.length) {
    const [r, w] = tarefas[i++];
    const problemas = await checar(browser, r, w).catch((e) => [`falha do script: ${e.message}`]);
    resultados.push({ rota: r, largura: w, problemas });
    process.stdout.write(problemas.length ? 'x' : '.');
  }
}));
await browser.close();
process.stdout.write('\n');

resultados.sort((a, b) => rotas.indexOf(a.rota) - rotas.indexOf(b.rota) || a.largura - b.largura);
const falhas = resultados.filter((r) => r.problemas.length);
for (const f of falhas) {
  console.log(`\n✗ ${f.rota} @ ${f.largura}px`);
  f.problemas.forEach((p) => console.log(`   - ${p}`));
}

if (LAYOUT) {
  console.log(`
--layout: ${avisosLayout.size} aviso(s) (heurística; olhe o print de cada um, falso positivo é possível)`);
  [...avisosLayout].sort().forEach((a) => console.log(`   ! ${a}`));
}

// ---------------------------------------------------------------- --midias
let faltando = [];
if (args.midias) {
  const manifesto = path.join(SITE_DIR, 'app', 'data', 'midia.php');
  if (!fs.existsSync(manifesto)) {
    console.log('\n--midias: app/data/midia.php não existe (agente F1).');
    faltando = ['(manifesto ausente)'];
  } else {
    const php = acharPhp();
    const json = execFileSync(php, ['-r', 'echo json_encode(require $argv[1]);', manifesto], { encoding: 'utf8' });
    const bruto = JSON.parse(json);
    // manifesto aninhado: { fotos: { F01: {...} }, videos: { V01: {...} } } (aceita também o formato plano antigo)
    const dados = { ...(bruto.fotos || {}), ...(bruto.videos || {}), ...bruto };
    const principais = Object.keys(dados).filter((id) => /^[FV]\d+$/.test(id));
    const sem = (p) => p.replace(/^\/+/, '/').replace(/(-sm)?(-poster)?\.(webp|png|jpe?g|mp4|webm)$/i, '');
    const usadosBase = new Set([...usados].map(sem));
    for (const id of principais) {
      const caminhos = Object.values(dados[id]).filter((v) => typeof v === 'string' && v.startsWith('/assets/'));
      const visto = caminhos.some((c) => usados.has(c) || usadosBase.has(sem(c)));
      if (!visto) faltando.push(id);
    }
    const ordem = (a, b) => a[0].localeCompare(b[0]) || parseInt(a.slice(1), 10) - parseInt(b.slice(1), 10);
    faltando.sort(ordem);
    console.log(`\n--midias: ${principais.length - faltando.length}/${principais.length} mídias principais aparecem em alguma página.`);
    if (faltando.length) console.log(`   não usadas: ${faltando.join(', ')}`);
  }
}

function acharPhp() {
  const candidatos = [process.env.PHP_BIN, 'php',
    path.join(process.env.LOCALAPPDATA || '', 'Microsoft', 'WinGet', 'Packages', 'PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe', 'php.exe')].filter(Boolean);
  for (const c of candidatos) {
    try { execFileSync(c, ['-v'], { stdio: 'ignore' }); return c; } catch { /* tenta o próximo */ }
  }
  throw new Error('PHP não encontrado (defina PHP_BIN).');
}

if (args.json) fs.writeFileSync(args.json, JSON.stringify({ resultados, faltando }, null, 2));
const seg = ((Date.now() - t0) / 1000).toFixed(0);
const ok = !falhas.length && !faltando.length;
console.log(`\n${ok ? '✓ PASSOU' : '✗ FALHOU'}: ${resultados.length - falhas.length}/${resultados.length} combinações rota×largura sem problemas (${rotas.length} rotas × ${larguras.length} larguras, ${seg}s)${args.midias ? `; mídias não usadas: ${faltando.length}` : ''}.`);
process.exit(ok ? 0 : 1);
