# PJ Higienização: site público

PHP 8 + Tailwind 4 (compilado) + GSAP/ScrollTrigger + Lenis. Sem framework, sem banco obrigatório.
Base: cópia enxuta do site da Riveliny (`PJ/export`, que fica intacto como referência).

## Rodar localmente (Windows)
```powershell
npm install                     # só na primeira vez
npx playwright install chromium # só na primeira vez (scripts de verificação)
npm run build                   # gera public/assets/dist (CSS e JS)
npm run serve                   # http://localhost:8080 (precisa do php no PATH)
```
Durante o desenvolvimento: `npm run watch:css` e `npm run watch:js` em terminais separados.
Prévia mobile (390px): http://localhost:8080/dev-mobile.html?u=/sobre (não vai para produção).
Verificação visual e gate de qualidade: ver `tools/LEIA-ME.md`.

## Estrutura
- `public/` — raiz web (`index.php` = roteador + sitemap/robots, `.htaccess`, assets, `assets/dist` compilado).
- `app/bootstrap.php` — dados da PJ (`SITE`), menu (`NAV`). `app/rotas.php` — lista central de rotas (sitemap).
- `app/pages/` — uma página por rota (`servico.php` e `regiao.php` são as rotas dinâmicas).
- `app/partials/` — header, rodapé, layout; `app/partials/home/<secao>.php` — uma por seção da home.
- `app/data/` — `servicos.php`, `regioes.php`, `avaliacoes.php`, `midia.php` (manifesto das fotos/vídeos).
- `app/helpers.php` — `img()`, `btn()`, `btn_wa()`, `icon()`, `wa()`, `data()`, `midia()`, `secao()`, `schema_negocio()`.
- `assets/src/css/app.css` — tokens (cores da PJ); `components.css`; `secoes/<secao>.css`; `pages/*.css`.
- `assets/src/js/app.js` — animações por atributo (`data-reveal`, `data-marquee`...); `modulos/*.js` por seção.
- `app/lib/contato.php` + `database/schema.sql` — formulário de contato (MySQL opcional; sem banco grava em `storage/contato/`).

## Rotas
`/`, `/servicos`, `/servicos/<slug>` (6), `/areas-atendidas`, `/limpeza-de-sofa-<regiao>` (11), `/sobre`,
`/como-trabalhamos`, `/contato`, `/politica-de-privacidade`, 404. Tudo no `/sitemap.xml`.

## Publicação
O domínio deve apontar para `public/`. Copie `.env.example` para `.env` (`APP_URL`, `APP_NOINDEX=0` em produção).
