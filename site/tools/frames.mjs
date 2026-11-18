#!/usr/bin/env node
// Captura QUADROS para você ENXERGAR animações e o comportamento de rolagem (print estático não mostra isso).
// Funciona no site local e na REFERÊNCIA ao vivo (--base=https://oticariveliny.com.br).
//
//   node tools/frames.mjs <rota> [--base=URL] [--largura=1440] [--modo=carga|rolagem]
//                         [--n=8] [--intervalo=400] [--saida=<pasta>] [--nome=<prefixo>]
//
// --modo=carga   (padrão): n quadros logo após abrir a página, um a cada --intervalo ms (hero, entrada, fitas, vídeos).
// --modo=rolagem: n quadros da viewport enquanto rola a página em passos iguais (header que vira pílula,
//                 data-reveal, parallax, comparador, acordeões entrando).
// Depois: abra os PNGs com Read, em ordem, e descreva o que muda de um quadro para o seguinte.
// Para juntar tudo numa imagem só (menos tokens de visão): --montagem (grade 4 colunas; requer Python+Pillow).
import fs from 'node:fs';
import path from 'node:path';
import { execFileSync } from 'node:child_process';
import { lerArgs, abrirNavegador, novoContexto, urlDe, slugRota, BASE_PADRAO, HANDOFF_DIR } from './lib/navegador.mjs';

const args = lerArgs();
const rota = args._[0] || '/';
const base = args.base || BASE_PADRAO;
const largura = parseInt(args.largura || '1440', 10);
const modo = args.modo === 'rolagem' ? 'rolagem' : 'carga';
const n = parseInt(args.n || '8', 10);
const intervalo = parseInt(args.intervalo || '400', 10);
const saida = path.resolve(args.saida || path.join(HANDOFF_DIR, 'shots', 'frames'));
const nome = args.nome || `${slugRota(rota)}-${modo}-${largura}`;
fs.mkdirSync(saida, { recursive: true });

const browser = await abrirNavegador();
const ctx = await novoContexto(browser, largura, base);
const page = await ctx.newPage();
await page.goto(urlDe(rota, base), { waitUntil: modo === 'carga' ? 'commit' : 'load', timeout: 60000 });

const arquivos = [];
const f = (i) => path.join(saida, `${nome}-${String(i + 1).padStart(2, '0')}.png`);
if (modo === 'carga') {
  for (let i = 0; i < n; i++) {
    await page.screenshot({ path: f(i) });
    arquivos.push(f(i));
    await page.waitForTimeout(intervalo);
  }
} else {
  await page.waitForTimeout(1500);
  const total = await page.evaluate(() => document.documentElement.scrollHeight - innerHeight);
  for (let i = 0; i < n; i++) {
    await page.mouse.wheel(0, 0);
    await page.evaluate((y) => window.scrollTo({ top: y, behavior: 'instant' }), Math.round((total * i) / Math.max(1, n - 1)));
    await page.waitForTimeout(intervalo + 300);
    await page.screenshot({ path: f(i) });
    arquivos.push(f(i));
  }
}
await browser.close();
arquivos.forEach((a) => console.log(a));

if (args.montagem) {
  const out = path.join(saida, `${nome}-montagem.png`);
  const py = `import sys\nfrom PIL import Image\nfs=sys.argv[2:]\nims=[Image.open(x) for x in fs]\nw=700;h=int(ims[0].height*w/ims[0].width)\ncols=4;rows=(len(ims)+cols-1)//cols\nM=Image.new('RGB',(cols*w,rows*h),'white')\nfor i,im in enumerate(ims):\n  M.paste(im.resize((w,h)),((i%cols)*w,(i//cols)*h))\nM.save(sys.argv[1])`;
  try { execFileSync('python', ['-I', '-c', py, out, ...arquivos]); console.log('montagem:', out); } catch (e) { console.error('montagem falhou (instale Pillow):', e.message.split('\n')[0]); }
}
