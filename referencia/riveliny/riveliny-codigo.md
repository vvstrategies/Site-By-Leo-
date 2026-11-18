# Análise do código Riveliny (base para o site PJ Higienização)

Raiz analisada: `E:\Apps\Site PJ\PJ\export\` (caminhos abaixo são relativos a ela). Nada foi modificado. Números de linha são do estado atual dos arquivos.

---
## 1. Home, seção por seção (`app/pages/home.php`, 252 linhas)

Cabeçalho do arquivo: `$meta` (4-7, title/description Riveliny), `$marcas` (8-13, 20 logos), `$pilares` (14-18, 3 cards), `$posts = data('posts')` (19), `layout-start` (20). Fecha em `layout-end` (252). Container padrão `wrap` = max 1360px + 20px (mobile) / 28px (>=768px) de padding (`app.css:127-133`). Breakpoint "desktop" do projeto = `lg` 64rem (1024px); `md` 48rem; `sm` 40rem; extras `xs` 420 e `3xl` 1800 (`app.css:33-34`).

### 1.1 Hero (`home.php:23-59`)
- Fundo vermelho em gradiente (`bg-[linear-gradient(-24deg,#cf1111_0%,#bf202f_120%)]`, l.25) + SVG decorativo `deco/curvas.svg` com parallax 0.1 (l.26; posição em `home.css:6`) + faixa de brilho (l.27).
- Texto (l.30-34): H1 "Há mais de 40 anos cuidando da **visão da sua família**" (`data-hero-item data-split="lines"`), parágrafo "Tradição e tecnologia para oferecer a solução exata e garantir o conforto visual de quem você ama.", `btn_wa()`.
- Mídia (l.37-57): 2 colunas verticais de fotos (`home/hero-1..6.webp`, 3 fotos por coluna, trilho duplicado), uma sobe (48s) e outra desce (42s) em loop CSS puro (`home.css:23-27`, `@keyframes hero-sobe/desce`). Fotos `tall` 299/455, `mid` 299/361, `short` 299/219; raio 36px (24px mobile). Máscara de esmaecer embaixo (`home.css:18-19`).
- Desktop: grade `position:absolute; left:calc(50% + 36px); top:-406px` (`home.css:9-20`), altura mínima da hero `max(640px,100svh)` (`home.css:4`), gradiente extra no topo (home.php:58, `max-lg:hidden`).
- Mobile (<1024px, `home.css:35-48` e `65-79`): grade vira bloco no fluxo ACIMA do texto (`order:-1`), altura `min(64svh,560px)`, máscara esmaecendo topo e base, texto sobe `margin-top:-110px` sobrepondo; `home-hero` vira flex column.
- Animação: `initHero()` (`app.js:200-215`): cascata por item; `data-split="lines"` usa SplitText (reveal por linha); `data-hero-item="media"` faz fade+scale 1.04; delay maior se veio de transição de página (`ATRASO`).

### 1.2 Marcas / marquee (`home.php:61-72`)
- Faixa `bg-[#cc1217]`, 20 logos (SVG/WebP em `assets/img/marcas/01..20`), `data-marquee="40"` (velocidade). Altura 81px (64px mobile), bordas finas e máscara lateral (`components.css:295-317`).
- JS: `makeLoop()` (`app.js:300-343`) clona o grupo até cobrir 2x a largura; `boost: 22` faz acelerar com a velocidade do scroll do Lenis. Reduced-motion: não anima.
- Para PJ: trocar por selos/benefícios ("Produtos aprovados", "Atendimento a domicílio"...) ou remover.

### 1.3 Padrão de atendimento + 3 pilares (`home.php:74-102`), INCLUI "PRECISÃO TÉCNICA"
- Fundo `bg-red-700` com SVG decorativo gigante `deco/s2.svg` (1920x2075, l.76).
- Cabeçalho centralizado (l.77-80): H2 "**Transparência e orientação técnica:** o nosso padrão de atendimento." + "Equipe treinada e consultoria completa para fazer a escolha certa." (`data-reveal="lines"` / `data-reveal`).
- 3 `<article>` empilhados, full-bleed, loop `foreach ($pilares)` (l.83-100); dados em `$pilares` (l.14-18):
  1. Anamnese Consultiva (`s2-anamnese`): tema `claro` (painel `bg-white text-black`, tem `data-light`), imagem à esquerda
  2. Comercial Responsável (`s2-comercial`): tema `escuro` (`bg-black text-white`), imagem à DIREITA (`lg:order-2`)
  3. **Precisão Técnica (`s2-precisao`)**: tema `vermelho` (`bg-red-700 text-white`), imagem à ESQUERDA. Texto: "Unimos as especificações da sua receita médica à nossa expertise para garantir uma adaptação perfeita e imediata." Alt: "Especialista explicando a medição com o equipamento Zeiss". É este o bloco "imagem à esquerda + bloco colorido à direita" (dados em home.php:17, renderizado pelo template 83-100).
- Layout do card: `grid lg:min-h-[548px] lg:grid-cols-[972fr_948fr]` (l.88). Coluna da imagem: `relative aspect-[972/548] overflow-hidden lg:aspect-auto` + `<img>` `absolute -top-[8%] h-[116%] object-cover` com `data-parallax="0.12"` dentro de `data-parallax-root` (l.89-91). Painel de texto: `flex items-center px-5 py-16 md:px-10 lg:py-0 lg:pl-[151px] lg:pr-12` (img-esq) ou `lg:justify-end lg:pl-[max(28px,calc(50vw-652px))]` (img-dir) (l.92). Conteúdo: filete `icons/line-red.svg` (169x5, l.94), `h3.t-h2.font-bold`, parágrafo (`text-white/92` no tema vermelho), com `data-stagger` (l.93) e wrapper `.m-centro`.
- Mobile: grid de 1 coluna; imagem primeiro (proporção 972/548), painel colorido embaixo, sem ordem invertida (o `lg:order-2` só vale >=1024).
- Animação: parallax só da foto; filhos do painel entram em sequência (`initReveal`, `app.js:233-240`: y 40 -> 0, stagger do atributo, gatilho `top 85%`).

### 1.4 Laboratório (`home.php:104-131`)
- Foto de fundo `home/lab-bg` com parallax 0.15 + overlay `rgba(30,30,30,.65)` multiply + gradiente lateral escuro (l.106-110; mobile `bg-black/40`).
- Grid `lg:grid-cols-[1fr_679px]`, `lg:min-h-[889px]` (l.111). Esquerda: H2 "**Laboratório Próprio:** Tecnologia alemã a serviço da sua visão", texto, botão "Conheça nossa estrutura" -> /tecnologia. Direita: 3 cards `.hcard` (ícone SVG + H3 + texto) em `<ul data-stagger="0.12">`: Controle de Qualidade Rigoroso / Capacidade Industrial ("até 350 lentes", `data-count="350"`) / Eficiência em Logística ("40 minutos", `data-count="40"`).
- `.hcard`: neutro `#efeee9`, hover vira gradiente vermelho (`components.css:398-449`); em toque (`hover:none`) o card mais próximo do centro da tela ganha `.is-foco` (`initFocoCards`, `app.js:711`). Contadores: `initCounters()` (`app.js:294-306`), pt-BR, `once`.

### 1.5 Tecnologias + acordeões com foto (`home.php:133-170`)
- Fundo `bg-red-hero` (#cf1111) + `curvas.svg`. Esquerda: moldura com 3 fotos sobrepostas (`zeiss`, `armacoes`, `protecao-solar`), uma `.is-ativa` por vez (fade 0.7s + zoom, `home.css:81-83`), raio 32px / `xl3` 48px, sangra -90px à esquerda no desktop (l.137). `data-reveal="scale"`.
- Direita: H2 "As **melhores tecnologias ópticas** do mundo ao seu alcance." + acordeão (`data-accordion data-acc-imgs data-stagger`) com 3 itens (Alta Performance, Curadoria de Armações, Proteção Solar); item aberto fica branco com título vermelho (`home.css:52`). Botão "Conheça nossas soluções" -> /lentes.
- JS: `initAccordions()` (`app.js:356-406`): um aberto por vez (`single`), alterna a foto `data-acc-img`. Mobile: coluna única (foto em cima, `mx-5`).
- Excelente para "Nossos serviços" (limpeza de sofá / impermeabilização / higienização de colchão) com foto por item.

### 1.6 História (`home.php:172-192`)
- Foto de fundo `historia-bg` (parallax 0.12) + cartão branco `rounded-xl3`, 655px, alinhado à direita (`lg:ml-auto`), `data-reveal="scale"`. H2 "**Quatro décadas** de compromisso com sua **saúde visual**", parágrafo sobre fundador José Rivaldo de Sousa (1983, 20+ unidades), 2 "pílulas" outline vermelhas (Gestão Familiar e Ética / Excelência Reconhecida) com ícones, botão "Conheça nossa história" -> /sobre.
- Mobile: foto 420/560px de altura em cima, cartão sobe -mt-24 sobre ela.

### 1.7 Garantia (`home.php:194-223`)
- `data-light` (fundo branco; o vidro do header escurece). Grid `lg:grid-cols-[1113fr_807fr]`, min 880px. Esquerda: H2 "Garantia de Adaptação e Suporte Técnico Integral" (vermelho/preto), 2 parágrafos, caixa outline "Condições" (12x), botão "Conheça nossa estrutura". Direita: painel gradiente `#ff0101 -> #c8181f` com SVG `deco/garantia.svg` e foto recortada `garantia-modelo` (`data-reveal="fade"`), ancorada embaixo no desktop; no mobile fica abaixo do texto, 560px.

### 1.8 Blog + CTA final (`home.php:225-250`)
- Fundo preto com brilho vermelho `deco/blog.svg` (rotacionado -90°, `home.css:55-57`). Esquerda (300px): H2 "Conheça o Blog da Riveliny", texto, botão /blog. Direita: carrossel infinito de `partial('post-card')` (`data-carousel="32"`, pausa no hover/focus; reduced-motion vira scroll horizontal), alimentado por `data('posts')` (banco ou `app/data/posts.php`).
- Fecho centralizado (l.246-249): H2 "Tecnologia avançada operando minuciosamente pelo **conforto de seus olhos.**" + `btn_wa()`.

Ordem final: Hero -> Marcas -> Padrão de atendimento (3 pilares, incl. Precisão Técnica) -> Laboratório -> Tecnologias (acordeão) -> História -> Garantia -> Blog + CTA -> (footer + cookies).

### Comportamentos globais (valem em toda página)
- Lenis (scroll suave) `app.js:34-47`; `initAnchors` (offset -96px).
- Cortina de transição entre páginas: elemento `.page-curtain` (layout-start.php:290) com logo; `initPageTransitions()` `app.js:487-531` (sessionStorage `riv-tr`, prefetch no hover). A cortina é vermelha (CSS "transição" em components.css).
- Estados iniciais escondidos só com `.anim` no `<html>` (components.css:7-14); se o JS falhar, 3s depois tudo aparece (layout-start.php:248-252).
- `data-reveal` variantes: padrão (fade-up 36px), `lines` (SplitText), `fade`, `scale` (`app.js:218-231`, gatilho `top 88%`, `once`).
- `data-giant` (título gigante atrás de recorte) NÃO é usado na home; só em sobre/lojas/blog (`app.js:255-277`).
- `data-light` marca áreas claras: o JS do header mede luminosidade por trás da pílula e aplica `.header-on-light` / `.sobre-claro` (`app.js:54-140`, components.css:93, 130).

---
## 2. Header, rodapé, cookies, WhatsApp

### Header (`app/partials/header.php`, `components.css:28-228`)
- `position:fixed; inset:16px 0 auto` (z-50). No topo: barra transparente, largura até 1840px, altura 76px. Após rolar 16px (`html.is-scrolled`, `app.js:~143`): vira PÍLULA (max 1360px, raio total, sombra) com **liquid glass** (3 camadas `.site-header__glass-efeito/-tinta/-brilho`, header.php:65). No Chromium o JS troca o `backdrop-filter` por filtro SVG de refração (`initLiquidGlass`, `app.js:567-676`); Safari/Firefox ficam com blur 8px fosco. Tinta escura automática sobre fundos claros.
- Conteúdo: logo (`logo-curta.webp` 73x52), NAV centralizada (>=1024px), botão "Leitura ampliada" (a11y, `localStorage riv-a11y`), CTA WhatsApp "Consultar especialista" (só ícone no mobile; vira vermelho `--color-brand` ao rolar), hambúrguer (`.menu-toggle`).
- Mobile: NÃO é drawer lateral; é tela cheia `.mobile-menu` (`components.css:204-228`, fixed inset 0, gradiente `#cf1111 -> #8f0b12`, links 32-44px, itens entram em stagger via GSAP, `Esc` fecha, Lenis pausa). Dentro: botão WhatsApp claro + e-mail.
- Cores do header: texto branco (assume fundo escuro/vermelho atrás). **Para PJ branco+azul: hero azul escuro mantém o esquema; hero branca exige inverter o texto do header para escuro** (o sistema `header-on-light` só escurece a tinta do vidro, não troca a cor do texto).
- Textos hardcoded da Riveliny: aria-label "Óticas Riveliny — página inicial" (l.67), alt (l.68), mensagem WhatsApp "Gostaria de falar com um especialista da Riveliny" (l.85).

### Rodapé (`app/partials/footer.php`, fundo `bg-night` #0a0505)
- 4 colunas desktop (`1.4fr 1fr 1fr 1.3fr`), 2 no mobile. Logo + e-mail; "Institucional /" (Início, Sobre, Lojas, Contato) e "Conteúdo /" (Tecnologia, Lentes, Blog); **links HARDCODED (l.128, 134), não vêm da NAV**; "Redes /" (WhatsApp, Instagram, Facebook; l.108-112). Linha final: "© ano razão social CNPJ", links Declarações legais / "Compliance Riveliny" (l.155) / Preferências de cookies / Voltar ao topo, selo "Produzido e gerenciado por Lopes Castro&Co" (l.159-162, `v4-lopes.svg`; REMOVER).

### Aviso de cookies (`app/partials/aviso-cookies.php`, JS `initCookies` `app.js:792+`)
- Cartão liquid glass claro, canto inferior direito; botões Configurações / Recusar opcionais / Ok. Cookie `riv_consent=v1.a1|a0` (prefixo "riv" também em layout-start.php:258 e app.js). Medição vem LIGADA por padrão (opt-out, decisão do cliente Riveliny, layout-start.php:256); para PJ avaliar se mantém (LGPD).

### WhatsApp flutuante
- **NÃO existe botão flutuante.** Grep por fixed/float não acha nada. O WhatsApp aparece: CTA do header, `btn_wa()` na hero e fecho da home, menu mobile, rodapé, contato. Se quiser flutuante, é componente novo (sugestão: partial `wa-flutuante.php` incluído em `layout-end.php`).
- Helper: `wa($msg)` (`helpers.php:19-24`) usa `SITE['whatsapp']`; `btn_wa($texto,$o)` (`helpers.php:105-108`) tem a mensagem default "...especialista da Riveliny." (hardcoded, l.107).

---
## 3. Demais páginas (`app/pages/*`) e reaproveitamento

| Página (rota) | Seções principais | Reaproveitar para PJ? |
|---|---|---|
| `sobre.php` (/sobre, 218l) | Hero 3 camadas com título gigante `data-giant` + recorte PNG (l.63-87); linha do tempo que desenha com scroll (`data-draw`, l.90-137); "Método Riveliny" (l.138-181); "Ética e coragem" (l.182+); contadores | SIM: "Sobre", com "Nosso método" (etapas da higienização). Linha do tempo = "Como funciona" |
| `lojas.php` (/lojas, 163l) | Hero 3 camadas (céu->título->fachada); mapa SVG clicável com filtro por UF + grade de cards (`data-filter`, l.80-137); "Por que visitar" (l.139); JSON-LD `Optician` por loja (l.14-26) | SIM, adaptado: "Regiões atendidas" (cards por bairro/cidade; JSON-LD trocar para `LocalBusiness`/`areaServed`). O mapa SVG é do Nordeste (inútil) |
| `tecnologia.php` (/tecnologia, 107l) | Hero foto; "Precisão + vídeo" (vídeo sob demanda `data-video`); "Engenharia DNA alemão"; "Logística 40 min" | PARCIAL: modelo para "Nosso processo" (vídeo de aplicação) |
| `lentes.php` (/lentes, 123l) | Hero com título grande; marquee de parceiros; Rimaxx Vision; soluções; garantia (#garantia) | Modelo da página de SERVIÇO (ex.: /servicos/limpeza-de-sofa): hero + diferenciais + garantia |
| `blog.php` (/blog, 58l) + `artigo.php` (/blog/<slug>, 146l) | Hero 3 camadas; filtro por categoria, paginação; artigo com barra de leitura, sumário, CTA WhatsApp, relacionados, JSON-LD `BlogPosting` | SIM para SEO (dicas de cuidados com estofados). Ver custo na seção 5 |
| `contato.php` (/contato, 150l) | Hero; formulário (CSRF, honeypot, rate limit, `mail()`); canais (WhatsApp, e-mail) | SIM; trocar `CONTATO_ASSUNTOS` (`app/lib/contato.php:8`: "Dúvida sobre lentes" etc.) |
| `declaracoes-legais.php` (118l), `compliance.php` (78l) | Privacidade, termos, cookies, LGPD via `pagina-legal.php` | SIM, reescrever; citam Riveliny, "ótica", dados de saúde |
| `404.php` (17l) | Mensagem simples | SIM |

---
## 4. Design tokens

### Onde ficam
- **`assets/src/css/app.css:10-35` (`@theme`)** é a fonte principal; Tailwind 4 gera utilitários `bg-red-700`, `text-red`, `bg-brand`, `bg-red-hero`, `bg-night`, `text-ink`, `bg-cream`, `rounded-card/xl2/xl3`.

| Token | Valor Riveliny | Uso |
|---|---|---|
| `--color-brand` | #ff0101 | botão primário (mas `.btn` usa `--btn-bg:#e30613`, components.css:235), seleção de texto |
| `--color-red` | #c8181f | texto/bordas vermelhas, seções "bg-red" |
| `--color-red-cta` | #c8000b | texto do botão claro/CTA branco |
| `--color-red-hero` | #cf1111 | fundo de seções, theme-color |
| `--color-red-700` | #ce1315 | fundo do Padrão de atendimento e card Precisão Técnica |
| `--color-red-800` | #bf202f | hero de Lentes |
| `--color-wine` | #2f0000 | acentos escuros |
| `--color-ink` #18181b, `--color-cream` #efeee9, `--color-night` #0a0505 | | texto / cards neutros / rodapé |

- Fonte: Manrope variável 200-800, local (`public/assets/fonts/manrope-latin(-ext)-wght-normal.woff2`, `@font-face` app.css:37-52, preload em layout-start.php:240). Trocar fonte = trocar woff2 + `--font-sans` + o preload.
- Tipografia (utilitários, app.css:89-120): `t-h1` 36->56px lh 1.143; `t-h2` 30->40 lh 1.2; `t-h3` 20->24 bold; `t-body` 16/24; `t-small` 14/20; `t-eyebrow` 13px caixa alta; `t-giant`.
- Espaçamento: `wrap` (1360 + padding 20/28), `section-y` = `clamp(72px, 4rem+3vw, 120px)` (app.css:127-138); `scroll-padding-top:108px`.
- Raios: `--radius-card` 24px, `xl2` 36px, `xl3` 48px; botões pílula 9999px, altura 48px (components.css:234+); fotos hero 36px.
- Easings: `--ease-qoves`, `--ease-out-expo`.

### PROBLEMA: cores HARDCODED fora do @theme
Hex vermelhos/gradientes aparecem inline em PHP e CSS (contagem por arquivo, grep dos hex-chave): home.php 7, sobre.php 5, lentes.php 4, lojas.php 4, artigo.php 4, tecnologia.php 3, blog.php 2, helpers.php 2, 404.php 2, contato/layout-start/pagina-legal 1 cada; app.css 8, components.css 5 (+8 `rgba(200,24,31,...)`/`rgba(227,6,19,...)`), artigo.css 6, blog.css 1, admin.css 5. Exemplos: gradientes de hero (home.php:25, 27, 58, 214), `#cc1217` marcas (62), `#cf1111` theme-color (layout-start.php:235), `.btn` `#e30613` e sombra rgba (components.css:235, 267), `.mobile-menu` gradiente (components.css:210), `.hcard::before` gradiente (components.css:~408). SVGs decorativos vermelhos (`deco/*.svg`, `icons/*.svg`, `flags`, `mapa*.svg`, `pino-vermelho.svg`); `icon()` troca `#C8181F`/white por currentColor (helpers.php ~35).

**Receita para azul/branco/vermelho mínimo:**
1. Redefinir os tokens do @theme (`--color-red*` -> azuis; manter `--color-brand` ou um vermelho de acento só para CTA/detalhes).
2. `grep -rniE "#(c8181f|cf1111|ff0101|e30613|c8000b|ce1315|bf202f|cc1217|c7171f|cc0d14|9e050d|820000|ee4343|d83737)|rgba\((200, ?24, ?31|227, ?6, ?19)"` e trocar por `var(--color-*)`.
3. Recolorir/refazer `deco/*.svg` e ícones (senão ficam vermelhos).
4. Classes `bg-red-700`, `text-red`, `border-red` seguem funcionando se o token for redefinido, mas o NOME mentiria; renomear com sed de forma consistente é uma opção.
5. `og.jpg`, favicons e `logo*.webp` são imagens a refazer.

### CSS por página
`assets/src/css/pages/{home,sobre,lojas,tecnologia,blog,lentes,contato,artigo}.css` (importados em app.css:141-148). `components.css` (668l), ordem: animações -> header -> botões -> carrosséis -> cards -> acordeão -> rodapé -> artigo -> transição -> vidro -> leitura ampliada -> mobile. Tailwind escaneia `app/`, `public/*.php` e `assets/src/js` (app.css:3-5): **novas páginas em `app/pages/` entram automaticamente**. Um CSS novo por página exige `@import` em app.css.

---
## 5. Build e execução local

### Estado desta máquina (verificado)
- `php -v`: **PHP NÃO está no PATH** ("command not found" no bash; `where php` sem resultado). Precisa instalar PHP >= 8.1 (ex.: `winget install PHP.PHP.8.3` ou XAMPP) e abrir novo terminal.
- `node -v`: **v24.16.0 OK**. `node_modules/` NÃO existe (rodar `npm install`). `vendor/` (PHP) já vem pronto; `public/assets/dist/{app,admin}.{css,js}` já vêm compilados (da Riveliny: precisa rebuild após mexer em classes/tokens).
- Sem `.env` (só `.env.example`): o site abre sem banco.

### Comandos exatos (de `package.json`)
```
cd "E:\Apps\Site PJ\PJ\export"
npm install
Copy-Item .env.example .env   # DB_* vazio; APP_NOINDEX=1; APP_ENV=local
npm run build                 # build:css + build:js + build:admin-css + build:admin-js
npm run serve                 # php -S localhost:8080 -t public public/router.php
npm run watch:css             # terminal 2 (dev)
npm run watch:js              # terminal 3 (dev)
```
- Prévia mobile: `http://localhost:8080/dev-mobile.html?u=/sobre` (iframe 390px). Simular vidro fosco: `APP_VIDRO=fosco php -S localhost:8081 -t public public/router.php`.
- `.env` é lido com `parse_ini_file(..., INI_SCANNER_RAW)` (bootstrap.php:13-15); comentários inline `# ...` do `.env.example` podem virar parte do valor; remover/conferir (ex.: `APP_NOINDEX=1            # ...` poderia quebrar a comparação `=== '1'` em bootstrap.php:48).
- **Windows:** o `ESTRUTURA.md` cita `brew`, `deploy.sh`, `rsync`, `python3 tools/img.py` (Pillow): são macOS/bash. `npm run serve` funciona com PHP instalado. `deploy.sh` precisa Git Bash/WSL + rsync; para imagens usar `sharp`/`cwebp` ou Python+Pillow.
- Se o `build:admin-*` falhar sem o admin, remover esses dois scripts do `build` ao apagar `assets/src/admin`.

### Dependência de banco
- Site público: **não precisa** de MySQL (`db()` devolve null sem `DB_NAME/DB_USER`; `repo_*` retornam null e `data()` cai em `app/data/{lojas,posts}.php`). Formulário de contato sem banco grava em `storage/contato/mensagens.jsonl` (e `mail()` não envia com `APP_ENV=local`).
- Admin, MCP, OAuth e API exigem MySQL (`database/schema.sql`, `instalar.php`).

### O que é dispensável para PJ (custo de manter vs remover)
| Módulo | Manter | Remover |
|---|---|---|
| `admin/` + `database/` | Exige MySQL, ADMIN_PATH, senha, hospedagem com banco; superfície de ataque; só vale se o cliente editar blog/mensagens | Baixo risco: apagar `admin/` e as linhas de roteamento `public/index.php:9-15`; `database/`, `app/db.php`, `lib/repo.php` podem ficar (repo devolve null) |
| `mcp/`, `api/` (OAuth/MCP/REST) | Específico para IA escrever rascunhos do blog Riveliny (`mcp/skill/SKILL.md` = regras editoriais de óptica) | Apagar `mcp/`, `api/` e `index.php:16-29`. Sem efeito no site público |
| Blog (`blog.php`, `artigo.php`, `post-card`, `app/data/posts.php`, `lib/conteudo.php`, HTMLPurifier/Parsedown em `vendor/`) | Bom para SEO local; sem admin, posts viram arquivo PHP editado à mão (fallback) | Remover rota `/blog*` (index.php:70, 108-110), seção blog da home (home.php:225-250), NAV, footer, sitemap (index.php:88-93), `$posts`; CSS `blog.css`/`artigo.css` |
| Lojas (`lojas.php`, `card-loja`, `app/data/lojas.php`, mapa SVG) | Reaproveitar como "Regiões atendidas" | Remover ou reescrever; dados atuais são de Picos-PI |
| Leitura ampliada (botão `data-a11y`) | Boa acessibilidade, custo zero | Remover botão do header.php:77-84 |
| Transição com cortina, liquid glass, Lenis, GSAP | Identidade "premium"; custo = bundle JS único | Dá para desligar sem quebrar: o CSS esconde só com `.anim` |
| Compliance / declarações legais | Reescrever (LGPD vale) | |
- Tamanho: `app.js` 910 linhas num bundle IIFE; `vendor/` já incluso. Hospedagem alvo era Hostinger compartilhada (PHP+MySQL, sem Node): **build roda local e `public/assets/dist/` sobe pronto.**

---
## 6. Roteamento

Tudo em `public/index.php` (front controller; `.htaccess` manda tudo que não é arquivo para ele, `RewriteRule ^ index.php [L,QSA]`). Local usa `public/router.php`.

- Ordem (index.php): admin secreto (9-15) -> OAuth (16-20) -> `/api/v1` (21-25) -> `/mcp` (26-29) -> `REDIRECTS` 301 (32-63) -> mapa `$routes` (65-75) -> `/robots.txt` (78-84) -> `/sitemap.xml` (85-100) -> `X-Robots-Tag` se noindex (101-103) -> resolução da view (105-113): `isset($routes[$path])`, ou regex `#^/blog/([a-z0-9-]+)$#` -> `artigo` com `$slug`, senão 404 com status 404 (120-122). Página carregada com `extract($params)` em closure (123-126).
- **Adicionar página fixa:** (1) criar `app/pages/<nome>.php` no padrão `$page/$meta/$schema` + `require layout-start.php` ... `layout-end.php`; (2) adicionar em `$routes` (index.php:65-75); (3) adicionar na lista do sitemap (index.php:88); (4) NAV se for menu (bootstrap.php:51-59: `['/rota','Rótulo','chave $page']`); (5) links hardcoded do rodapé (footer.php:128, 134), que não vêm da NAV.
- **Rotas aninhadas/dinâmicas** (`/servicos/limpeza-de-sofa`, `/regioes/alphaville`): o roteador só tem match exato + regex do blog. Recomendado: replicar o bloco do blog, ex.: `elseif (preg_match('#^/servicos/([a-z0-9-]+)$#', $path, $m)) { $view='servico'; $params['slug']=$m[1]; }` e idem `/regioes/<slug>`, com dados em `app/data/servicos.php` / `regioes.php` (via `data()` em helpers.php) e 404 se o slug não existir; incluir os slugs no loop do sitemap (como index.php:91-93 faz com posts) e definir `$page` para destacar o menu. O índice (`/servicos`, `/regioes`) entra como rota fixa. Alternativa mais simples: uma entrada em `$routes` por URL apontando para o mesmo arquivo (a página lê `$path`), pior para manutenção.
- `.htaccess` remove barra final e força HTTPS/sem www; `canonical` usa `REQUEST_URI` sem query (layout-start.php:211) concatenado a `SITE['url']`.
- **Redirects 301:** constante `REDIRECTS` (index.php:32-48, chave = path exato). Hoje são legados do WordPress/PHP antigo da Riveliny (`/sobre.php`, `/blogriveliny`...). Para PJ: esvaziar e usar o mesmo array para migrar URLs de um site antigo, se existir. Lógica especial do `/blog/post.php?slug=` (51-60).
- **Sitemap:** dinâmico, lista fixa duplicada (index.php:88) + posts publicados; `robots.txt` libera e anuncia o sitemap, ou `Disallow: /` se `APP_NOINDEX=1`.
- **NAV:** `bootstrap.php:51-59` (usada no header desktop, header.php:72, e no menu mobile, header.php:97). A chave deve igualar `$page` da página.

---
## 7. Pontos de atenção (hardcoded da Riveliny)

1. `app/bootstrap.php:22-33`: nome, URL, e-mail, WhatsApp (5589999900296), Instagram, Facebook, razão social, CNPJ 07.087.943/0001-42, endereço Picos-PI. Fuso `America/Fortaleza` (l.5). (O admin sobrescreve via tabela `settings`; sem banco valem estes padrões.)
2. `layout-start.php`: description padrão "Desde 1983... lojas no PI, PE e CE" (l.209); título da home "| Há mais de 40 anos cuidando da sua visão" (l.214); `og:image` `/assets/img/og.jpg` (l.210; arquivo `public/assets/img/og.jpg`; gerador `tools/og.mjs`); `theme-color #cf1111` (l.235); favicons `favicon.ico/-32/-192/-512`, `apple-touch-icon.png` (l.236-239; `favicon-512.png` existe em `public/`); JSON-LD `Organization` com `foundingDate 1983`, `logo.webp`, telefone (l.273-282): **trocar para `LocalBusiness`/`HomeAndConstructionBusiness` + `areaServed`**; cortina com `logo.webp` (l.290); nomes `riv-a11y`, `riv-tr`, `riv_consent`, `riv_sess` (funcionam, só renomear por higiene).
3. Analytics: GTM/GA4 por `.env` (`GTM_ID`/`GA4_ID`) ou tabela settings (bootstrap.php:40-45); sem id = desligado (bom). Quando há id, carrega por padrão com consent "granted" (layout-start.php:256-272).
4. Textos: toda a cópia está dentro dos `.php` (home, sobre, lojas, tecnologia, lentes, contato, legal); `$meta.description` de cada página cita Riveliny/ótica. `contato.php:27` tem telefone/e-mail Riveliny hardcoded na description. Mensagem WhatsApp "da Riveliny" (header.php:85, helpers.php:107).
5. Rodapé: "Compliance Riveliny" (l.155), selo "Lopes Castro&Co" com `v4-lopes.svg` (l.159-162), links hardcoded (128, 134).
6. Dados: `app/data/lojas.php` (14 lojas do Nordeste), `app/data/posts.php` (posts de óptica), `app/lib/contato.php:8` (assuntos de óptica), `database/seed.php` / `schema.sql` (lojas/categorias), `mcp/skill/SKILL.md` e `mcp/prompts.php` (tom de voz Riveliny). JSON-LD `Optician` em `lojas.php:14` e `BlogPosting` em `artigo.php`.
7. Mídia (toda da Riveliny, trocar): `public/assets/img/{home,sobre,lojas,tecnologia,lentes,blog,contato,marcas,deco,icons,flags}`, `logo.webp`, `logo-curta.webp`, `og.jpg`, `public/assets/video/tecnologia.mp4`, favicons. Mapas SVG, bandeiras e marcas (Ray-Ban...) = descartar. Convenção: `img('assets/img/pasta/nome')` sem extensão, WebP + variante `-sm` 800px.
8. Cor/identidade: hexes dispersos (seção 4); SVGs decorativos vermelhos; header assume fundo escuro.
9. `package.json` name "riveliny-site"; `deploy.sh`/`deploy.conf.example` ligados à Hostinger/Riveliny; `database/cron.php` e textos de privacidade (24 meses, dados de saúde). `public/.DS_Store` presente.
10. Páginas legais citam "ótica", receitas, dados de saúde: reescrever com apoio jurídico.
11. `.well-known` e arquivo do Google Search Console foram excluídos da cópia (certo: verificar o novo domínio).
12. `.htaccess` é Apache (nginx/IIS exigem regra equivalente). `public_html` é detectado automaticamente em produção (bootstrap.php:10).
13. Hero da home depende de medidas absolutas em px (`top:-406px`, `left:calc(50% + 36px)`, proporções 299/455 etc., `home.css:9-33`); trocar fotos por outras proporções exige ajustar esses valores.

---
## Apêndice: mapa de módulos JS (`assets/src/js/app.js`)
initHeader 54 | menu mobile ~146-167 | initAnchors 170 | initHero 200 | initReveal 218 (+stagger 233) | initParallax 243 | initGiant 255 | initDraw 279 | initCounters 294 | makeLoop 300 / initLoops 344 (marquee, carousel) | initAccordions 356 | initFilters 408 | initMagnetic 446 | initArticle 461 | initPageTransitions 487 | initVideos 533 | initCopyLink 553 | initLiquidGlass 567 | initA11y 678 | initFocoCards 711 | initMapaCarrossel 749 | initMapaClicavel 776 | initCookies 792 | boot 876 (reduced-motion pula as animações GSAP, mantém menu, vidro, acordeões, filtros, cookies).
