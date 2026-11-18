# BY LEO: site público (Carpet & Upholstery Care, Orlando/FL)

PHP 8 + Tailwind 4 (compilado) + GSAP/ScrollTrigger + Lenis. Sem framework, sem banco obrigatório.
Site em **inglês americano**; canais **só SMS e ligação** (nunca WhatsApp). Marca: `../cliente/MARCA.md`.

## Rodar localmente (Windows)
Ver `../docs/ambiente.md` (o orquestrador sobe servidor e watchers; subagentes não).
```powershell
npm install                     # só na primeira vez
npx playwright install chromium # só na primeira vez (scripts de verificação)
npm run build                   # gera public/assets/dist (CSS e JS)
npm run serve                   # http://localhost:8080 (precisa do php no PATH)
```
Verificação visual e gate de qualidade: `tools/LEIA-ME.md`.

## Estrutura
- `public/` — raiz web (`index.php` = roteador + 301 + sitemap/robots, `.htaccess`, assets, `assets/dist` compilado).
- `app/bootstrap.php` — dados da empresa (`SITE`), menu (`NAV`). `app/rotas.php` — lista central de rotas (sitemap).
- `app/pages/` — uma página por rota (nomes de arquivo internos em português; `servico.php` e `regiao.php` são as dinâmicas).
- `app/partials/` — header, rodapé, layout; `app/partials/home/<secao>.php` — uma por seção da home.
- `app/data/` — `servicos.php`, `regioes.php`, `avaliacoes.php`, `midia.php` (manifesto: `fotos` F01–F21, `videos` V01–V22), textos.
- `app/helpers.php` — `img()`, `btn()`, `btn_sms()`, `btn_tel()`, `icon()`, `sms()`, `tel()`, `data()`, `midia()`, `secao()`, `schema_negocio()`.
- `assets/src/css/app.css` — tokens (preto + dourado `#C9AA5C`, Playfair Display + Montserrat); `components.css`; `secoes/`; `pages/`.
- `assets/src/js/app.js` — animações por atributo (`data-reveal`, `data-marquee`...); `modulos/*.js` por seção.
- `app/lib/contato.php` + `database/schema.sql` — formulário de contato (MySQL opcional; sem banco grava em `storage/contato/`).

## Rotas (URLs em inglês)
`/`, `/services`, `/services/<slug>` (6), `/service-areas`, `/carpet-cleaning-<city>` (6), `/about`, `/how-we-work`,
`/contact`, `/privacy-policy`, 404. 301 dos slugs antigos da Mint (`/carpetcleaningfl` etc.) em `public/index.php`.
Tudo no `/sitemap.xml`. `.env` com `APP_NOINDEX=1` em teste.
