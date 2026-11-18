# Referência: como ENXERGAR e imitar a Riveliny (e a Herbo)

**Você só imita bem o que viu.** Use as três fontes, nesta ordem de custo (barato → caro).

## 1. Prints prontos (barato) — `referencia/riveliny/prints/`
`<secao>-390.png` e `<secao>-1440.png`. Abra **com Read** os da seção que vai construir:
| Seção da Riveliny | Print | Vira (padrão do site da PJ) |
|---|---|---|
| Header (pílula "liquid glass" ao rolar) e menu mobile | `header-topo`, `menu-mobile` | header + menu tela cheia |
| Hero (2 colunas verticais de fotos rolando, mobile com texto sobreposto) | `hero` | hero com fotos/vídeos do cliente |
| Marcas (faixa rolante) | `marcas` | faixa rolante de serviços/benefícios |
| Padrão de atendimento (3 pilares full-bleed alternando lado) | `padrao-atendimento`, `precisao-tecnica` | "Cuidado técnico em cada etapa" |
| Laboratório (foto de fundo + 3 cartões) | `laboratorio` | "Por que o cliente" (fundo **nítido**) |
| Tecnologias (acordeão com foto que troca) | `tecnologias-acordeao` | seção-assinatura / impermeabilização |
| História (foto + cartão branco) | `historia` | "Quem somos" |
| Garantia (texto + painel colorido com recorte) | `garantia` | regiões atendidas |
| Blog + CTA final | `blog-e-cta` | FAQ + chamada final |
| Rodapé | `rodape` | rodapé |
| Visão de conjunto | `home-inteira-390` (só mobile; as de 1440 estão arquivadas) | ordem das seções |
| Herbo: antes/depois; Riveliny: precisão técnica | `herboclean-antes-depois.png`, `riveliny-precisao-tecnica.png` | posição do comparador |

Descrição técnica (classes, medidas, JS, animação de cada seção): `referencia/riveliny/riveliny-codigo.md`. (Código original da Riveliny arquivado em `E:\Apps\_arquivo\site-by-leo-kit\`; já portado para `site/`.)

## 2. Referência ao vivo + quadros (animação, rolagem) — `tools/frames.mjs`
Print estático não mostra animação. A Riveliny está no ar: **https://oticariveliny.com.br**. Rode a partir de `site/`:
```
# animação de entrada do hero (8 quadros, 400ms entre eles)
node tools/frames.mjs / --base=https://oticariveliny.com.br --largura=1440 --modo=carga --montagem
# comportamento ao rolar (header vira pílula, reveals, parallax, acordeão)
node tools/frames.mjs / --base=https://oticariveliny.com.br --largura=390 --modo=rolagem --n=12 --montagem
# uma seção específica da referência
node tools/shot.mjs / --base=https://oticariveliny.com.br --secao="<seletor>" --larguras=390,1440
```
Abra **a montagem** com Read (1 imagem em vez de 8), descreva o movimento em 2–3 linhas e **depois** construa. Repita o mesmo comando no seu site local e compare. (Se o site ao vivo sair do ar, os prints e o `riveliny-codigo.md` continuam valendo.)

## 3. Herbo Clean (seções extras) — `referencia/herbo/`
Aqui ficam `referencias/*.png` (como cada seção aparece), `herboclean-secoes.md` (análise, inclui o ângulo das páginas por região) e `02-avaliacoes/` (`COMO-COLETAR.md` + `coletar-reviews.js`, para coletar avaliações do Google). O código TSX/CSS das seções já está portado em `site/` (original arquivado). Troque o verde/lima da Herbo pelo dourado `#C9AA5C` (só detalhe). Site vivo para copy e páginas de serviço/região: https://herboclean.com.br/ (ex.: `/limpeza-de-sofa-jardins/`).

## 4. O código pronto: `site/` (ex-`base-site`)
É o site da PJ **já portado** da Riveliny + Herbo para branco/azul, **sem mídia da PJ**; `app/data/*.php` de serviços/regiões/avaliações/mídia foi reduzido a esqueleto de 1 exemplo (campos), a reescrever para BY LEO. Poupa o trabalho mais caro (portar componentes). Contém: tokens e Tailwind (`assets/src/css/app.css`), módulos JS (`comparador`, `fitas`, `faq`, `video-preguicoso`), partials de cada seção da home, templates de serviço e de região, institucionais, `faq-painel.php`, header/rodapé, rotas/sitemap, e as ferramentas `tools/` (`shot`, `frames`, `checar`, `img.py`, `og.mjs`).
- **O que é do cliente anterior e PRECISA ser trocado** (liste e confira com `checar.mjs --proibidas=<lista da FICHA>`): `app/bootstrap.php` (NAP, nav, JSON-LD), `app/data/*.php` (textos, serviços, regiões, avaliações, mídia), `app/pages/*` com textos fixos, `assets/src/css/app.css` (tokens de cor), `public/` (favicons, logo, og), `.env.example`, `README.md`.
- **O que é estrutura e fica:** partials, módulos JS, templates, CSS de seção, `tools/`.
- Se o novo cliente tiver **serviços/regiões diferentes**, adapte `servicos.php`/`regioes.php` e `rotas.php`; os templates leem esses dados.
- Fidelidade: quando uma seção do `site` divergir da Riveliny, vale a Riveliny (prints) + a decisão do usuário em `docs/preferencias.md`.
