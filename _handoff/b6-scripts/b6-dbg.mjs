import { createRequire } from 'module';
const require = createRequire('E:/Apps/Site by Leo/site/package.json');
const { chromium } = require('playwright');
const b = await chromium.launch({ args: ['--autoplay-policy=no-user-gesture-required'] });
const p = await (await b.newContext({ viewport: { width: 1440, height: 900 } })).newPage();
await p.goto('http://localhost:8080/', { waitUntil: 'networkidle' });
console.log(await p.evaluate(() => [1,3,6,7].map(i => { const e=document.querySelectorAll('video')[i]; const r=e.getBoundingClientRect(); return {i, cls:e.className, par:e.parentElement.className, gp:e.closest('section,div[class]')?.className, y:Math.round(r.top+scrollY), x:Math.round(r.left), w:Math.round(r.width), h:Math.round(r.height), disp:getComputedStyle(e).display, op:getComputedStyle(e).opacity, vis:getComputedStyle(e).visibility, src:!!e.src, ds:!!e.dataset.src, ap:e.autoplay, pre:e.preload, hid: !!e.closest('[hidden],[aria-hidden=true]')}; })));
for (const i of [2,3]) {
  const f = p.locator('[data-fita]').nth(i); await f.scrollIntoViewIfNeeded(); await p.waitForTimeout(1000);
  console.log(i, await f.evaluate(e => ({cls:e.className, parent:e.parentElement.className, dur:e.style.getPropertyValue('--fita-dur'), volta:e.style.getPropertyValue('--fita-volta'), anim:getComputedStyle(e.querySelector('.fita__pista')).animationName+' '+getComputedStyle(e.querySelector('.fita__pista')).animationPlayState, n:e.querySelectorAll('.fita__trilho').length, sw:e.scrollWidth, pw:e.querySelector('.fita__pista').scrollWidth})));
}
await b.close();
