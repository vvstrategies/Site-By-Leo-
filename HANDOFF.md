# HANDOFF: modo AJUSTES (19/11/2026)

**Sua primeira resposta ao João deve ser exatamente: "estou pronto para os ajustes".** Depois disso, espere os pedidos dele. Não leia mais nada antes e não rode nada por conta própria.

## Estado
O site da **BY LEO** (limpeza de carpete e estofado, Greater Orlando/FL, EUA; antiga "Mint Carpet & Upholstery Cleaning") está **pronto**. Os blocos B0 a B7 foram concluídos e commitados (branch `master`, sem remote, então não há push). Agora o João vai pedir **ajustes pontuais**. O fluxo de blocos do `CLAUDE.md` (subagente por bloco, checkpoint etc.) **não se aplica mais**. Faça os ajustes direto. Use subagente só se o pedido for grande e com vários arquivos.

## Regras que continuam valendo (não negociáveis)
- Site em **inglês americano**. Contato **só por SMS e ligação** (+1 407 473 8876), **nunca WhatsApp**.
- Cores: preto `#000` + dourado `#C9AA5C` (texto dourado sobre fundo claro: `#7D6119`), branco/off-white `#FAF9F6` predominante. Fontes: Playfair Display + Montserrat. Seções escuras usam `.secao-preta` (`components.css`).
- **Só fatos confirmados** em `cliente/FICHA.md`. Não publicar sem fonte: preço, garantia, seguro/licença/IICRC, anos de experiência, nota do Google, "family-owned".
- Fotos **proibidas**: F01, F05, F08, F11, F13, F18, F19, F20. Imagem gerada: alt neutro e SEM aviso/nota no site (decisão do João, 19/11/2026). Imagens novas só via Codex: `codex exec --sandbox workspace-write --enable image_generation "..."`.
- Mobile primeiro (360/390/430), sem rolagem lateral, toque ≥ 44px, sem vazios nem mídia vertical cortada.
- Nada da Riveliny nem do cliente anterior (PJ Higienização) no site.
- Gostos do João: `docs/preferencias.md` (leia se o ajuste for visual).

## Como trabalhar num ajuste
1. Ache o arquivo (mapa abaixo), edite e **olhe o print** antes de dizer que está pronto (`site/tools/shot.mjs`, ver `site/tools/LEIA-ME.md`; saída em `_handoff/shots/<tarefa>/`).
2. Dentro de `site/`, rode `node tools/checar.mjs --layout --paralelo=1`. Tem que ficar verde.
3. Commit por ajuste (ou por lote de ajustes relacionados). Anote numa linha em `PROGRESSO.md` (seção "Ajustes pós-entrega").

## Ambiente (Windows; detalhe em `docs/ambiente.md`)
Dentro de `site/`: `npm run serve` (http://localhost:8080; o PHP 8.3 do winget precisa estar no PATH). Para CSS/JS, use os watchers com `npx` descritos em `docs/ambiente.md` (não use `npm run watch:*`), ou rode `npm run build` depois de editar. Confira se o servidor já está de pé antes de subir outro. Pouca RAM e disco: no máximo um Chromium por vez.

## Mapa do código (`site/`)
- Dados da empresa e menu: `app/bootstrap.php` (`SITE`, `NAV`). Rotas e sitemap: `app/rotas.php`. Roteador, 301 da Mint e robots: `public/index.php`.
- **Textos (copy):** `app/data/textos-home.php`, `servicos.php` (6 serviços), `regioes.php` (6 cidades), `areas-atendidas.php` (hub), `institucional.php` (about, how-we-work, contact, privacy), `avaliacoes.php` (20 avaliações reais).
- Mídia: `app/data/midia.php` (fotos F01–F23, vídeos V01–V22, `pares` antes/depois); arquivos em `public/assets/img/`.
- Páginas: `app/pages/` (`servico.php` e `regiao.php` são dinâmicas). Seções da home: `app/partials/home/<secao>.php`. Header/rodapé/layout/SEO: `app/partials/` (`layout-start.php` monta title, og e schema).
- CSS: `assets/src/css/app.css` (tokens), `components.css`, `secoes/*.css`, `pages/*.css`. JS: `assets/src/js/app.js` + `modulos/`.
- Rotas: `/`, `/services`, `/services/<slug>`, `/service-areas`, `/carpet-cleaning-<cidade>` (orlando, kissimmee, winter-park, windermere, winter-garden, lake-nona), `/about`, `/how-we-work`, `/contact`, `/privacy-policy`.
- SEO: titles ≤ 60 caracteres (o layout já acrescenta a marca, não repita), descriptions entre 140 e 160, uma palavra-chave por página (serviço ≠ região). `APP_NOINDEX=1` até o cliente aprovar. Publicação: `site/README.md`.

## Pendências do cliente (não invente; se um ajuste depender disso, pergunte ao João)
Domínio e e-mail BY LEO (o e-mail atual é o legado da Mint) · aprovação para tirar o noindex · horário e endereço (Google mostra "Temporarily closed" e 2 endereços) · nota Google 5.0/29 · preços/garantia/seguro/anos de experiência · "family-owned" e Leo como dono · foto real de colchão (mattress usa F23 gerada) · ordem do par03 antes/depois (V13→V14) · autorização das mídias · política de privacidade é rascunho.

## Só se precisar
Histórico completo: `PROGRESSO.md` e `_handoff/entregas/B*.md`. Referência visual (Riveliny/Herbo): `docs/referencia.md`, `referencia/`. Copy: `docs/copy.md`. Revisão: `docs/revisao.md`. Arquivo morto: `E:\Apps\_arquivo\site-by-leo-kit\`.
