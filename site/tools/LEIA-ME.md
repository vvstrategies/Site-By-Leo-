# Ferramentas de verificação (Playwright headless)

Pré-requisitos (uma vez): `npm install` e `npx playwright install chromium` dentro de `site/`.
O servidor precisa estar no ar: `npm run serve` (http://localhost:8080). Outro endereço: `--base=http://...`.

> **Git Bash:** ele converte `/rota` em `C:/Program Files/Git/rota`. Os scripts desfazem isso sozinhos,
> mas, se preferir, use PowerShell ou prefixe `MSYS_NO_PATHCONV=1`.

## shot.mjs — screenshots
```
node tools/shot.mjs <rota> [--secao=<seletor>] [--larguras=390,768,1440] [--saida=<pasta>]
                           [--tarefa=<nome>] [--nome=<prefixo>] [--viewport] [--sem-header] [--cookies]
```
- Rola a página inteira antes do print (dispara `data-reveal` e carrega imagens preguiçosas), espera fontes e imagens.
- Sem `--secao`: página inteira. Com `--secao`: só o 1º elemento que casa com o seletor CSS.
- `--viewport`: só a primeira tela. `--sem-header`: esconde o header fixo (bom para print de seção).
  `--cookies`: deixa o aviso de cookies aparecer (por padrão ele é escondido).
- Saída: `--saida=<pasta>` ou `_handoff/shots/<tarefa>/` (padrão `_handoff/shots/avulso/`).
  Nome do arquivo: `<rota>[-<secao>]-<largura>.png` (ou `--nome`). O script imprime o caminho de cada arquivo.
- Telas ≤ 430px usam toque + `isMobile` (ativa o CSS de `hover: none`, como num celular).

Exemplos:
```
node tools/shot.mjs / --tarefa=f0
node tools/shot.mjs / --secao=".regioes" --larguras=390,1440 --sem-header --tarefa=b3
node tools/shot.mjs "/?hero=branco" --viewport --tarefa=h1
node tools/shot.mjs /services/carpet-cleaning --saida=../_handoff/shots/p1
```

## checar.mjs — gate automático (precisa passar antes da revisão)
```
node tools/checar.mjs [--rotas=/,/about] [--larguras=390,768,1440] [--midias] [--paralelo=4] [--json=relatorio.json]
```
Em cada rota × largura: sem rolagem horizontal, sem erro de console/JS, sem HTTP ≥ 400 em imagem, vídeo,
poster, fonte, CSS ou JS (src de `<video>`/`<source>`/poster/`data-src` são testados direto), todo `<img>` com
`alt` (`alt=""` = decorativa), nenhum "Riveliny", "WhatsApp", "wa.me" ou "PJ Higieniza" no HTML. Também testa uma rota inexistente (`/__checar-404`),
que precisa responder 404.
- Rotas: `--rotas=...` ou todas as do `/sitemap.xml` (lista central em `app/rotas.php`).
- `--midias`: lista quais fotos F01–F21 e vídeos V01–V22 de `app/data/midia.php` (chaves `fotos` e `videos`)
  não aparecem em nenhuma página (meta: zero; conta como falha). Lê o manifesto pelo PHP (`PHP_BIN` se o `php` não estiver no PATH).
- Código de saída: 0 = passou; 1 = falhou; 2 = servidor fora do ar.
- Duração típica: ~45 s para as 25 rotas × 3 larguras.

## frames.mjs — quadros de animação/rolagem (também da REFERÊNCIA ao vivo)
```
node tools/frames.mjs <rota> [--base=URL] [--largura=1440] [--modo=carga|rolagem] [--n=8] [--intervalo=400] [--montagem]
```
`--modo=carga`: quadros logo após abrir (hero, entradas, fitas). `--modo=rolagem`: quadros enquanto rola (header em pílula, reveals, parallax).
`--montagem` junta tudo em 1 imagem (menos tokens de visão; requer Pillow). Ex.: `--base=https://oticariveliny.com.br`.

## checar.mjs — flags novas
`--layout`: lista AVISOS de vazio (coluna com folga grande ao lado de outra mais cheia) e de mídia vertical recortada em caixa horizontal (heurística: olhe o print; não reprova sozinho).
`--proibidas=termo1,termo2`: termos EXTRAS (além de Riveliny, WhatsApp, wa.me, PJ Higieniza, sempre proibidos); veja a lista em `cliente/FICHA.md`. `--midias` cobre qualquer id `F<nn>`/`V<nn>` do `midia.php`.

## Outros
- `og.mjs` — gera a imagem de compartilhamento (`og.png` → converter para `public/assets/img/og.jpg`). Refazer na Fase 5.
- `img.py` — converte imagem para WebP + variante `-sm` (800px): `python -I tools/img.py <origem> <destino_sem_ext> <largura_max> [qualidade]`.
- `clean_svg.py` — limpa SVG exportado do Figma.
- `lib/navegador.mjs` — funções comuns (contexto por largura, rolagem, espera de imagens, normalização de rota).
