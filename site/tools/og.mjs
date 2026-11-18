// Gera public/assets/img/og.jpg (1200x630, imagem de compartilhamento padrão) com fotos da PJ.
// Requer o site rodando (npm run serve, :8080); salva og.png, depois converter para JPEG q86.
// Uso: node tools/og.mjs
import { chromium } from 'playwright';
const b = await chromium.launch();
const p = await b.newPage({ viewport: { width: 1200, height: 630 }, deviceScaleFactor: 1 });
await p.goto('http://localhost:8080/404-og');
await p.setContent(`<!doctype html><html><head><style>
@font-face{font-family:M;src:url(/assets/fonts/manrope-latin-wght-normal.woff2) format('woff2');font-weight:200 800}
*{margin:0;box-sizing:border-box}
body{width:1200px;height:630px;overflow:hidden;font-family:M;color:#fff;position:relative;background:linear-gradient(-24deg,#071b48 0%,#0e2a66 120%)}
.curvas{position:absolute;left:-300px;top:-240px;width:1700px;opacity:1}
.txt{position:absolute;left:72px;top:0;bottom:0;width:560px;display:flex;flex-direction:column;justify-content:center;gap:28px}
.logo{height:64px;width:auto;align-self:flex-start}
h1{font-size:52px;line-height:60px;letter-spacing:-.02em;font-weight:400}
h1 b{font-weight:700}
p{font-size:22px;line-height:30px;max-width:470px;text-wrap:balance;color:rgba(255,255,255,.92)}
.cols{position:absolute;right:56px;top:-60px;display:flex;gap:14px;transform:rotate(0deg)}
.col{display:flex;flex-direction:column;gap:14px;width:230px}
.col.b{margin-top:-120px}
.ph{border-radius:28px;overflow:hidden;background:rgba(255,255,255,.08)}
.ph img{display:block;width:100%;height:100%;object-fit:cover}
.fade{position:absolute;right:0;top:0;bottom:0;width:560px;background:linear-gradient(to bottom,#071b48 0%,rgba(7,27,72,0) 22%,rgba(7,27,72,0) 72%,#071b48 100%)}
</style></head><body>
<img class="curvas" src="/assets/img/deco/curvas.svg">
<div class="cols">
 <div class="col"><div class="ph" style="height:350px"><img src="/assets/img/pj/f04-borrifando-chaise.webp"></div><div class="ph" style="height:350px"><img src="/assets/img/pj/f01-tecnico-borrifando-sofa.webp"></div></div>
 <div class="col b"><div class="ph" style="height:350px"><img src="/assets/img/pj/f03-borrifando-sofa-cortina.webp"></div><div class="ph" style="height:350px"><img src="/assets/img/pj/f08-sofa-capitone-limpo.webp"></div><div class="ph" style="height:200px"><img src="/assets/img/pj/f07-tapete-estampado.webp" style="object-position:50% 50%"></div></div>
</div>
<div class="fade"></div>
<div class="txt"><img class="logo" src="/assets/img/marca/pj-logo-horizontal-branca.svg"><h1>Limpeza e impermeabilização de <b>estofados</b></h1><p>Osasco, Zona Oeste de SP e cidades vizinhas. Desde 2020, nota 5,0 no Google.</p></div>
</body></html>`);
await p.evaluate(() => document.fonts.ready); await p.waitForTimeout(1200);
await p.screenshot({ path: 'og.png' });
await b.close();
