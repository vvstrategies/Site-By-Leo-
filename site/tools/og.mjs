// Gera public/assets/img/og.jpg (1200x630, imagem de compartilhamento padrão) com fotos reais da BY LEO (B7 refaz).
// Requer o site rodando (npm run serve, :8080); salva og.png, depois converter para JPEG q86.
// Uso: node tools/og.mjs
import { chromium } from 'playwright';
const b = await chromium.launch();
const p = await b.newPage({ viewport: { width: 1200, height: 630 }, deviceScaleFactor: 1 });
await p.goto('http://localhost:8080/404-og');
await p.setContent(`<!doctype html><html><head><style>
@font-face{font-family:M;src:url(/assets/fonts/montserrat-latin-wght-normal.woff2) format('woff2');font-weight:100 900}
@font-face{font-family:P;src:url(/assets/fonts/playfair-display-latin-wght-normal.woff2) format('woff2');font-weight:400 900}
*{margin:0;box-sizing:border-box}
body{width:1200px;height:630px;overflow:hidden;font-family:M;color:#fff;position:relative;background:linear-gradient(-24deg,#000 0%,#171717 120%)}
.curvas{position:absolute;left:-300px;top:-240px;width:1700px;opacity:1}
.txt{position:absolute;left:72px;top:0;bottom:0;width:560px;display:flex;flex-direction:column;justify-content:center;gap:28px}
.logo{height:64px;width:auto;align-self:flex-start}
h1{font-family:P;font-size:52px;line-height:60px;letter-spacing:-.02em;font-weight:400}
h1 b{font-weight:700}
p{font-size:22px;line-height:30px;max-width:470px;text-wrap:balance;color:rgba(255,255,255,.92)}
.cols{position:absolute;right:56px;top:-60px;display:flex;gap:14px;transform:rotate(0deg)}
.col{display:flex;flex-direction:column;gap:14px;width:230px}
.col.b{margin-top:-120px}
.ph{border-radius:28px;overflow:hidden;background:rgba(255,255,255,.08)}
.ph img{display:block;width:100%;height:100%;object-fit:cover}
.fade{position:absolute;right:0;top:0;bottom:0;width:560px;background:linear-gradient(to bottom,#000 0%,rgba(0,0,0,0) 22%,rgba(0,0,0,0) 72%,#000 100%)}
</style></head><body>
<div class="cols">
 <div class="col"><div class="ph" style="height:350px"><img src="/assets/img/home/f03-escada-galeria.webp"></div><div class="ph" style="height:350px"><img src="/assets/img/home/f01-carpete-processo.webp"></div></div>
 <div class="col b"><div class="ph" style="height:350px"><img src="/assets/img/home/f10-sala-depois.webp"></div><div class="ph" style="height:350px"><img src="/assets/img/home/f12-escada-depois.webp"></div><div class="ph" style="height:200px"><img src="/assets/img/home/f07-tapete-hero.webp" style="object-position:50% 50%"></div></div>
</div>
<div class="fade"></div>
<div class="txt"><img class="logo" src="/assets/img/marca/by-leo-horizontal.svg"><h1>Carpet &amp; <b>upholstery</b> care at your home</h1><p>Orlando, Kissimmee and Greater Orlando, FL. Text Leo for a free quote.</p></div>
</body></html>`);
await p.evaluate(() => document.fonts.ready); await p.waitForTimeout(1200);
await p.screenshot({ path: 'og.png' });
await b.close();
