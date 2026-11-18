import { createRequire } from 'module';
import fs from 'fs';
const require = createRequire('E:/Apps/Site by Leo/site/package.json');
const { chromium } = require('playwright');
const BASE = 'http://localhost:8080';
const rotas = (await (await fetch(BASE + '/sitemap.xml')).text()).match(/<loc>[^<]*/g).map((s) => s.slice(5).replace(/^https?:\/\/[^/]+/, ''));
const R = [];
const log = (t, s, d = '') => { R.push([t, s, d]); console.log(s.padEnd(7), t, d); };
const b = await chromium.launch();
const ctxs = {
  390: await b.newContext({ viewport: { width: 390, height: 844 }, hasTouch: true, isMobile: true, deviceScaleFactor: 2 }),
  1440: await b.newContext({ viewport: { width: 1440, height: 900 } }),
};
for (const [w, ctx] of Object.entries(ctxs)) {
  const mob = w === '390';
  const p = await ctx.newPage();
  const errs = [], bad = [];
  p.on('console', (m) => { if (m.type() === 'error') errs.push(p.url() + ' ' + m.text()); });
  p.on('pageerror', (e) => errs.push(p.url() + ' PAGEERR ' + e.message));
  p.on('response', (r) => { if (r.status() >= 400 && !r.url().includes('zz-404')) bad.push(r.status() + ' ' + r.url()); });
  const tap = (loc) => (mob ? loc.tap() : loc.click());
  const links = new Set();
  for (const r of rotas) {
    await p.goto(BASE + r, { waitUntil: 'networkidle' }).catch(() => {});
    await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 60)); } scrollTo(0, 0); });
    const ls = await p.$$eval('a[href^="sms:"],a[href^="tel:"]', (a) => a.map((x) => x.getAttribute('href')));
    ls.forEach((l) => links.add(r + ' ' + l));
    const wh = await p.$$eval('a[href*="wa.me"],a[href*="whatsapp"]', (a) => a.length);
    if (wh) log(`WhatsApp ${r}@${w}`, 'FALHA');
    const sx = await p.evaluate(() => document.documentElement.scrollWidth > innerWidth + 1);
    if (sx) log(`rolagem lateral ${r}@${w}`, 'FALHA');
  }
  log(`console/pageerror todas rotas @${w}`, errs.length ? 'FALHA' : 'ok', errs.slice(0, 5).join(' | '));
  log(`respostas >=400 @${w}`, bad.length ? 'FALHA' : 'ok', [...new Set(bad)].slice(0, 8).join(' | '));
  const badl = [...links].filter((l) => { const h = l.split(' ')[1]; return !(/^tel:\+14074738876$/.test(h) || /^sms:\+14074738876\?&body=.+/.test(h)); });
  log(`links sms/tel @${w} (${links.size} únicos)`, badl.length ? 'FALHA' : 'ok', badl.slice(0, 5).join(' | '));
  if (mob) {
    const bodies = new Set([...links].map((l) => l.split(' ')[1]).filter((h) => h.startsWith('sms:')).map((h) => decodeURIComponent(h.split('body=')[1] || '')));
    console.log('SMS bodies:\n' + [...bodies].join('\n'));
    const pt = [...bodies].filter((s) => /[ãçõáéíóú]|\b(olá|oi|quero|orçamento|gostaria)\b/i.test(s));
    log('corpo SMS em inglês', pt.length ? 'FALHA' : 'ok', pt.join(' | '));
  }
  const r404 = await p.goto(BASE + '/zz-404-teste');
  log(`404 status @${w}`, r404.status() === 404 ? 'ok' : 'FALHA', '' + r404.status());
  const t404 = await p.evaluate(() => document.body.innerText.slice(0, 120).replace(/\n/g, ' '));
  log(`404 conteúdo @${w}`, 'info', t404);

  await p.goto(BASE + '/', { waitUntil: 'networkidle' });
  const sh0 = await p.$eval('[data-header]', (e) => { const r = e.getBoundingClientRect(); return { t: r.top, h: r.height }; });
  const c0 = await p.evaluate(() => document.documentElement.classList.contains('is-scrolled'));
  await p.evaluate(() => scrollTo(0, 600)); await p.waitForTimeout(900);
  const c1 = await p.evaluate(() => document.documentElement.classList.contains('is-scrolled'));
  const sh1 = await p.$eval('[data-header]', (e) => { const r = e.getBoundingClientRect(); return { t: r.top, h: r.height }; });
  log(`header is-scrolled @${w}`, (!c0 && c1) ? 'ok' : 'FALHA', `topo=${c0} rolado=${c1} h ${sh0.h}->${sh1.h} top ${sh0.t}->${sh1.t}`);
  await p.evaluate(() => scrollTo(0, 0)); await p.waitForTimeout(600);
  const c2 = await p.evaluate(() => document.documentElement.classList.contains('is-scrolled'));
  log(`header volta ao topo @${w}`, !c2 ? 'ok' : 'FALHA');

  const tg = p.locator('[data-menu-toggle]');
  if (await tg.isVisible()) {
    await tap(tg); await p.waitForTimeout(1200);
    const o = await p.evaluate(() => { const m = document.querySelector('[data-menu]'); const r = m.getBoundingClientRect(); return { open: document.documentElement.classList.contains('menu-open'), exp: document.querySelector('[data-menu-toggle]').getAttribute('aria-expanded'), hid: m.getAttribute('aria-hidden'), w: Math.round(r.width), h: Math.round(r.height), focusIn: m.contains(document.activeElement), active: document.activeElement.tagName + '.' + document.activeElement.className }; });
    log(`menu abre tela cheia @${w}`, (o.open && o.exp === 'true' && o.hid === 'false' && o.w >= +w - 2 && o.h >= 800) ? 'ok' : 'FALHA', JSON.stringify(o));
    log(`menu: foco vai ao menu ao abrir @${w}`, o.focusIn ? 'ok' : 'FALHA', o.active);
    for (let i = 0; i < 3; i++) await p.keyboard.press('Tab');
    const f2 = await p.evaluate(() => { const a = document.activeElement; return a.tagName + ' "' + (a.textContent || '').trim().slice(0, 20) + '" inMenu=' + document.querySelector('[data-menu]').contains(a) + ' vis=' + (a.getBoundingClientRect().top < innerHeight); });
    log(`menu: 3x Tab @${w}`, 'info', f2);
    await p.screenshot({ path: `E:/Apps/Site by Leo/_handoff/shots/b6-menu-${w}.png` });
    await p.keyboard.press('Escape'); await p.waitForTimeout(600);
    const c = await p.evaluate(() => ({ open: document.documentElement.classList.contains('menu-open'), exp: document.querySelector('[data-menu-toggle]').getAttribute('aria-expanded'), act: document.activeElement.tagName + '.' + document.activeElement.className }));
    log(`menu fecha com Esc @${w}`, (!c.open && c.exp === 'false') ? 'ok' : 'FALHA', JSON.stringify(c));
    await tap(tg); await p.waitForTimeout(800); await tap(tg); await p.waitForTimeout(600);
    const c3 = await p.evaluate(() => document.documentElement.classList.contains('menu-open'));
    log(`menu fecha pelo botão @${w}`, !c3 ? 'ok' : 'FALHA');
    await tap(tg); await p.waitForTimeout(900);
    await Promise.all([p.waitForURL(/\/services/, { timeout: 6000 }).catch(() => {}), tap(p.locator('[data-menu] a[href="/services"]'))]);
    log(`menu item navega @${w}`, /\/services/.test(p.url()) ? 'ok' : 'FALHA', p.url());
    await p.goto(BASE + '/', { waitUntil: 'networkidle' });
  } else log(`toggle do menu oculto @${w} (desktop usa nav)`, 'info');

  for (const rt of ['/', '/services/carpet-cleaning', '/services/mattress-cleaning']) {
    await p.goto(BASE + rt, { waitUntil: 'networkidle' });
    const cp = p.locator('[data-comparador]').first();
    if (!(await cp.count())) { log(`comparador ${rt}@${w}`, 'info', 'ausente'); continue; }
    await cp.scrollIntoViewIfNeeded(); await p.waitForTimeout(900);
    const bx = await cp.boundingBox();
    const pct = () => cp.evaluate((e) => getComputedStyle(e).getPropertyValue('--pct').trim());
    const a = await pct();
    const y = bx.y + bx.height / 2;
    const s0 = await p.evaluate(() => scrollY);
    await p.mouse.move(bx.x + bx.width * 0.5, y); await p.mouse.down();
    await p.mouse.move(bx.x + bx.width * 0.8, y, { steps: 8 }); await p.mouse.move(bx.x + bx.width * 0.2, y, { steps: 8 }); await p.mouse.up();
    const c = await pct();
    const s1 = await p.evaluate(() => scrollY);
    log(`comparador arrasto ${rt}@${w}`, a !== c ? 'ok' : 'FALHA', `${a}->${c} scrollY ${Math.round(s0)}->${Math.round(s1)}`);
    await cp.locator('input').focus(); await p.keyboard.press('ArrowRight');
    const k = await pct();
    log(`comparador teclado ${rt}@${w}`, k !== c ? 'ok' : 'FALHA', `${c}->${k}`);
    if (rt === '/') await cp.screenshot({ path: `E:/Apps/Site by Leo/_handoff/shots/b6-comp-${w}.png` });
  }

  for (const rt of ['/', '/services/carpet-cleaning', '/contact', '/carpet-cleaning-orlando']) {
    await p.goto(BASE + rt, { waitUntil: 'networkidle' });
    const root = p.locator('[data-faq]').first();
    if (!(await root.count())) { log(`FAQ ${rt}@${w}`, 'info', 'sem FAQ'); continue; }
    await root.scrollIntoViewIfNeeded(); await p.waitForTimeout(900);
    const btns = root.locator('[data-faq-item] button');
    const n = await btns.count();
    const meas = () => p.evaluate(() => { const s = document.querySelector('[data-faq]').closest('section'); const r = s.getBoundingClientRect(); return { sh: Math.round(r.height), dh: document.documentElement.scrollHeight }; });
    const m0 = await meas(); const hs = [];
    const vis = []; for (let i = 0; i < n; i++) if (await btns.nth(i).isVisible()) vis.push(i);
    for (const i of vis.slice(0, 4)) {
      await tap(btns.nth(i)); await p.waitForTimeout(800);
      const ex = await btns.nth(i).getAttribute('aria-expanded'); const m = await meas();
      hs.push(`${i}:${ex} sec${m.sh} doc${m.dh}`);
    }
    const dsec = hs.map((s) => +s.match(/sec(\d+)/)[1]);
    const varSec = Math.max(...dsec, m0.sh) - Math.min(...dsec, m0.sh);
    if (!mob) log(`FAQ desktop ${rt}@${w}`, varSec <= 2 ? 'ok' : 'FALHA', `${vis.length} itens; seção ${m0.sh}; var=${varSec}; ${hs.join(' ; ')}`);
    else log(`FAQ mobile ${rt}@${w}`, 'info', `${vis.length} itens; seção ${m0.sh}; ${hs.join(' ; ')}`);
  }

  await p.goto(BASE + '/', { waitUntil: 'networkidle' });
  const nf = await p.locator('[data-fita]').count(); const res = [];
  for (let i = 0; i < nf; i++) {
    const f = p.locator('[data-fita]').nth(i);
    await f.scrollIntoViewIfNeeded(); await p.waitForTimeout(700);
    const t = () => f.evaluate((e) => { const tr = e.querySelector('[data-fita-trilho]'); return getComputedStyle(tr).transform + '|' + e.scrollLeft + '|' + e.className; });
    const a = await t(); await p.waitForTimeout(1500); const c = await t();
    const d = await f.evaluate((e) => { const r = e.getBoundingClientRect(); return { w: Math.round(r.width), h: Math.round(r.height), sw: e.scrollWidth, cls: e.className }; });
    res.push(`${i}:${a !== c ? 'move' : 'PARADA'} ${JSON.stringify(d)}`);
  }
  log(`fitas home @${w} (${nf})`, res.some((r) => r.includes('PARADA')) ? 'aviso' : 'ok', res.join(' ; '));
  if (nf && !mob) {
    const f = p.locator('[data-fita]').first(); await f.scrollIntoViewIfNeeded(); await f.hover(); await p.waitForTimeout(400);
    const t = () => f.evaluate((e) => getComputedStyle(e.querySelector('[data-fita-trilho]')).transform);
    const a = await t(); await p.waitForTimeout(1200); const c = await t();
    log(`fita pausa no hover @${w}`, a === c ? 'ok' : 'aviso', `${a} -> ${c}`);
  }

  const vids = [];
  for (const rt of ['/', '/about', '/services/carpet-cleaning', '/services', '/how-we-work', '/carpet-cleaning-orlando', '/contact']) {
    await p.goto(BASE + rt, { waitUntil: 'networkidle' });
    await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 130)); } });
    await p.waitForTimeout(1200);
    const vs = await p.$$eval('video', (vs) => vs.map((v) => ({ src: (v.currentSrc || v.dataset.src || '').split('/').slice(-2).join('/'), muted: v.muted, pi: v.hasAttribute('playsinline'), loop: v.loop, paused: v.paused, rs: v.readyState, err: v.error && v.error.code, poster: !!(v.poster || v.dataset.poster), ctl: v.controls })));
    vs.forEach((v) => vids.push({ rt, ...v }));
  }
  const vbad = vids.filter((v) => !v.muted || !v.pi || v.err);
  log(`vídeos muted/playsinline/sem erro @${w} (${vids.length})`, vbad.length ? 'FALHA' : 'ok', JSON.stringify(vbad.slice(0, 4)));
  console.log(w, 'vídeos:', JSON.stringify(vids.map((v) => [v.rt, v.src, v.paused ? 'paused' : 'play', v.rs, v.poster])));
  await p.close();
}
await b.close();
fs.writeFileSync('E:/Apps/Site by Leo/_handoff/b6-interacao-resultado.json', JSON.stringify(R, null, 1));
