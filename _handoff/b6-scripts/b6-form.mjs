import { createRequire } from 'module';
const require = createRequire('E:/Apps/Site by Leo/site/package.json');
const { chromium } = require('playwright');
const BASE = 'http://localhost:8080';
const b = await chromium.launch();
for (const [w, o] of [[390, { viewport: { width: 390, height: 844 }, hasTouch: true, isMobile: true }], [1440, { viewport: { width: 1440, height: 900 } }]]) {
  const ctx = await b.newContext(o); const p = await ctx.newPage();
  const errs = []; p.on('console', (m) => m.type() === 'error' && errs.push(m.text()));
  await p.goto(BASE + '/contact', { waitUntil: 'networkidle' });
  // inválido: vazio
  await p.locator('form button[type=submit]').scrollIntoViewIfNeeded();
  await p.locator('form button[type=submit]').click(); await p.waitForLoadState('networkidle');
  let t = await p.evaluate(() => ({ url: location.pathname + location.hash, alert: document.querySelector('.contato-aviso')?.innerText, erros: [...document.querySelectorAll('#form [id$="-erro"], #form .contato-erro, #form [role=alert]')].map((e) => e.innerText.trim()).filter(Boolean), y: scrollY }));
  console.log(w, 'vazio', JSON.stringify(t));
  await p.screenshot({ path: `E:/Apps/Site by Leo/_handoff/shots/b6-form-invalido-${w}.png` });
  // inválido: email ruim, telefone ruim
  await p.fill('#f-nome', 'Test User'); await p.fill('#f-email', 'abc'); await p.fill('#f-tel', '123'); await p.fill('#f-msg', 'short');
  await p.locator('form button[type=submit]').click(); await p.waitForLoadState('networkidle');
  t = await p.evaluate(() => ({ erros: [...document.querySelectorAll('#form .contato-erro, #form [id$="-erro"]')].map((e) => e.innerText.trim()), val: document.querySelector('#f-nome').value }));
  console.log(w, 'campos ruins', JSON.stringify(t));
  // válido
  await p.fill('#f-nome', 'Playwright Teste'); await p.fill('#f-email', 'teste@example.com'); await p.fill('#f-tel', '(407) 555-0100');
  await p.fill('#f-msg', 'Teste automatizado do formulário, pode ignorar.');
  await p.check('input[name=consentimento]');
  await p.locator('form button[type=submit]').click(); await p.waitForLoadState('networkidle');
  t = await p.evaluate(() => ({ url: location.search + location.hash, aviso: document.querySelector('.contato-aviso')?.innerText }));
  console.log(w, 'válido', JSON.stringify(t), 'console err', errs.length);
  await p.screenshot({ path: `E:/Apps/Site by Leo/_handoff/shots/b6-form-ok-${w}.png` });
}
await b.close();
