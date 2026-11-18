import { createRequire } from 'module';
const require = createRequire('E:/Apps/Site by Leo/site/package.json');
const { chromium } = require('playwright');
const BASE = 'http://localhost:8080';
const b = await chromium.launch({ args: ['--autoplay-policy=no-user-gesture-required'] });
const ctxs = {
  390: await b.newContext({ viewport: { width: 390, height: 844 }, hasTouch: true, isMobile: true }),
  1440: await b.newContext({ viewport: { width: 1440, height: 900 } }),
};
for (const [w, ctx] of Object.entries(ctxs)) {
  const p = await ctx.newPage();
  // fitas: pista anda; hover pausa (desktop)
  await p.goto(BASE + '/', { waitUntil: 'networkidle' });
  const n = await p.locator('[data-fita]').count(); const out = [];
  for (let i = 0; i < n; i++) {
    const f = p.locator('[data-fita]').nth(i);
    await f.scrollIntoViewIfNeeded(); await p.waitForTimeout(800);
    const t = () => f.evaluate((e) => getComputedStyle(e.querySelector('.fita__pista')).transform);
    const a = await t(); await p.waitForTimeout(1200); const c = await t();
    let h = '';
    if (w === '1440') { await f.hover(); await p.waitForTimeout(300); const h1 = await t(); await p.waitForTimeout(900); const h2 = await t(); h = h1 === h2 ? ' hover-pausa' : ' HOVER-NAO-PAUSA'; await p.mouse.move(2, 2); }
    out.push(`${i}:${a !== c ? 'move' : 'PARADA'}${h}`);
  }
  console.log(w, 'fitas', n, out.join(' '));
  // vídeos: em cada posição de rolagem, os visíveis tocam
  const H = await p.evaluate(() => document.documentElement.scrollHeight);
  const seen = new Map();
  for (let y = 0; y < H; y += 700) {
    await p.evaluate((y) => scrollTo(0, y), y); await p.waitForTimeout(900);
    const vs = await p.evaluate(() => [...document.querySelectorAll('video')].map((e, i) => { const r = e.getBoundingClientRect(); const vis = r.bottom > 0 && r.top < innerHeight && r.right > 0 && r.left < innerWidth && r.width > 20; return vis ? { i, paused: e.paused, t: e.currentTime, rs: e.readyState, src: (e.currentSrc || e.dataset.src || '').split('/').pop().slice(0, 22) } : null; }).filter(Boolean));
    await p.waitForTimeout(500);
    const t2 = await p.evaluate(() => [...document.querySelectorAll('video')].map((e) => e.currentTime));
    for (const v of vs) { const ok = !v.paused && t2[v.i] > v.t; const k = v.i; if (!seen.has(k) || ok) seen.set(k, { ok, ...v }); }
  }
  const all = [...seen.values()];
  console.log(w, 'vídeos vistos', all.length, 'tocando', all.filter((v) => v.ok).length, 'não:', JSON.stringify(all.filter((v) => !v.ok).slice(0, 6)));
  await p.close();
}
await b.close();
