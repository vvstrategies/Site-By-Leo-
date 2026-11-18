# B6, correção rodada 1

| # | Item | Status |
|---|---|---|
| 1 | /about legendas trocadas | Feito (`institucional.php`: legenda_f6 e legenda_f2) |
| 2 | F23 gerada sem nota | Feito: helpers `midia_gerada()`/`nota_gerada()` em `helpers.php`; nota no rodapé da grade da home, de `/services`, dos "Other BY LEO services" e da grade das regiões; no hero de `/services/mattress-cleaning` (nota do fim da página mantida). CSS `.nota-gerada` em `components.css` |
| 3 | Title duplicado | Feito: `layout-start.php` remove o `\| BY LEO` final antes de concatenar; Orlando agora "Carpet Cleaning in Orlando, FL, Free Quote by Text" (home segue distinto) |
| 4 | og.jpg 404 | Feito: gerado por `tools/og.mjs` (1200x630, fotos reais, logo BY LEO), 200 OK; serviços passam a usar o og.jpg padrão (e o `image` do JSON-LD do serviço) em vez do poster (que seria a imagem gerada no mattress) |
| 5 | Subtítulo do hero | Feito (texto sugerido; comentário do arquivo atualizado) |
| 6 | Hero @768 | Feito em `hero.css`: fade termina antes do kicker, `object-position` baixo, zoom no piso do F10 em 431–1023. Tile da sala ainda é claro por ser foto de parede/fade (carrossel em movimento) |
| 7 | Galeria 1024+ | Feito: grade estática 2x2, sem fita/cópias (CSS); fita mantida no mobile/tablet |
| 8 | Card Area Rug | Feito: F07 `50% 88%` em grade da home, `/services` e cross-sell. Piso aparece mais, mas o sofá ainda ocupa a parte alta do card |
| 9 | Datas relativas | Feito: `mesAno` virou mês/ano absoluto (Oct 2026 … Dec 2025) |
| 10 | "Real Google reviews..." | Feito: linha por serviço com trechos literais (`$avalSub` em `servico.php`); fallback genérico persuasivo |
| 11 | JSON-LD | Feito: `addressLocality` Kissimmee + `postalCode` 34741 (cadastro GBP na FICHA, sem rua; `bootstrap.php`); `founder` removido até o Leo confirmar. Pendência: GBP aparece "Temporarily closed" |

Detalhes: logo do header com área de toque 44px (padding/margem negativa); breadcrumb do hub com 44px; rodapé com 44px em `pointer: coarse`; label do checkbox do contato com min-height 44px (todo o label já é clicável); descriptions de `/services` e `/privacy-policy` encurtadas (<=155); botão do mattress "Text for a Mattress Quote" (uma linha); /about sem nome nos depoimentos ("— Google review").
Não feitos (baixo valor/risco): juntar chips das regiões, CTA solto @768/1440, título sticky do /about, poster do card Pet Stain, vírgula de Oxford (o subtítulo antigo foi reescrito). Link "Privacy Policy" 18px só ganha hit area do label. B7/cliente: noindex/canonical em localhost, e-mail legado, MAIL_TO.
Prints: `_handoff/shots/b6c1/`.
