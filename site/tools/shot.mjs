#!/usr/bin/env node
// Screenshots do site local (Playwright headless).
//
//   node tools/shot.mjs <rota> [--secao=<seletor>] [--larguras=390,768,1440]
//                       [--saida=<pasta>] [--tarefa=<nome>] [--nome=<prefixo>]
//                       [--base=http://localhost:8080] [--viewport] [--cookies]
//
// - Rola a página inteira antes do print (dispara data-reveal) e espera fontes e imagens.
// - Sem --secao: página inteira. Com --secao: só o 1º elemento que casa com o seletor
//   (use :nth-match(...) ou :nth-of-type para escolher outro).
// - --sem-header: esconde o header fixo (útil em prints de seção).
// - --viewport: só a primeira tela (o que aparece sem rolar).
// - --cookies: mantém o aviso de cookies visível (por padrão ele é escondido).
// - Saída padrão: _handoff/shots/<tarefa>/ (tarefa padrão: "avulso"), arquivo
//   <rota>[-<secao>]-<largura>.png. Imprime o caminho de cada arquivo gerado.
import fs from 'node:fs';
import path from 'node:path';
import {
  lerArgs, listaLarguras, abrirNavegador, novoContexto, urlDe, prepararPagina,
  slugRota, slugTexto, exigirServidor, BASE_PADRAO, HANDOFF_DIR,
} from './lib/navegador.mjs';

const args = lerArgs();
const rota = args._[0];
if (!rota) {
  console.error('Uso: node tools/shot.mjs <rota> [--secao=<seletor>] [--larguras=390,768,1440] [--saida=<pasta>] [--tarefa=<nome>]');
  process.exit(1);
}
const base = args.base || BASE_PADRAO;
const larguras = listaLarguras(args.larguras);
const saida = path.resolve(args.saida || path.join(HANDOFF_DIR, 'shots', args.tarefa || 'avulso'));
const secao = typeof args.secao === 'string' ? args.secao : null;
const prefixo = args.nome || slugRota(rota) + (secao ? '-' + slugTexto(secao) : '');

fs.mkdirSync(saida, { recursive: true });
await exigirServidor(base);

const browser = await abrirNavegador();
let falhou = false;
try {
  for (const w of larguras) {
    const ctx = await novoContexto(browser, w, base);
    if (args.cookies) await ctx.clearCookies();
    const page = await ctx.newPage();
    const erros = [];
    page.on('pageerror', (e) => erros.push(e.message));
    const resp = await page.goto(urlDe(rota, base), { waitUntil: 'load', timeout: 60000 });
    await prepararPagina(page, { voltarAoTopo: !secao });
    if (args['sem-header']) await page.addStyleTag({ content: '[data-header]{visibility:hidden!important}' });
    const arquivo = path.join(saida, `${prefixo}-${w}.png`);
    if (secao) {
      const alvo = page.locator(secao).first();
      if ((await alvo.count()) === 0) {
        console.error(`[${w}] seletor não encontrado: ${secao}`);
        falhou = true;
        await ctx.close();
        continue;
      }
      await alvo.scrollIntoViewIfNeeded();
      await page.waitForTimeout(900);
      await alvo.screenshot({ path: arquivo, animations: 'allow' });
    } else {
      await page.screenshot({ path: arquivo, fullPage: !args.viewport, animations: 'allow' });
    }
    console.log(`${arquivo}${resp && resp.status() >= 400 ? `  (HTTP ${resp.status()})` : ''}${erros.length ? `  [${erros.length} erro(s) de JS]` : ''}`);
    await ctx.close();
  }
} finally {
  await browser.close();
}
process.exit(falhou ? 1 : 0);
