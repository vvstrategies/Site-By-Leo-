# BY LEO: site público (Carpet & Upholstery Care, Orlando/FL)

PHP 8 + Tailwind 4 (compilado) + GSAP/ScrollTrigger + Lenis. Sem framework, sem banco obrigatório.
Site em **inglês americano**; canais **só SMS e ligação** (nunca WhatsApp). Marca: `../cliente/MARCA.md`.

## Rodar localmente (Windows)
```powershell
npm install                     # so na primeira vez
npm run build                   # gera public/assets/dist (CSS e JS)
npm run serve                   # http://localhost:8080 (precisa do php 8.x no PATH)
```
Copie `.env.example` para `.env` (o `.env` nunca vai para o Git). Para desenvolver com recarga automatica, rode tambem `npm run watch:css` e `npm run watch:js`.
Verificacao: `npx playwright install chromium` (uma vez) e `node tools/checar.mjs --layout --paralelo=1` (ver `tools/LEIA-ME.md`).

## Publicar (hospedagem PHP com Apache, ex.: Hostinger)
**Deploy por Git na Hostinger (como esta hoje):** o repositorio inteiro vai para `public_html`; o `.htaccess` da raiz do repositorio forca HTTPS e reescreve tudo para `site/public/` (nada fora dela fica acessivel pela web). `public/assets/dist/` esta no Git: rode `npm run build` antes de cada push. Sem `.env` no servidor, o site usa o dominio do proprio acesso e fica `noindex` (prévia segura); para o dominio final, crie o `.env` em `public_html/site/` (passo 3).

1. `npm run build` na sua maquina (`public/assets/dist/` precisa estar atualizada).
2. Envie para o servidor a pasta `site/` inteira, **menos** `node_modules/`, `tools/`, `storage/contato/*` e `.env` local. A raiz web (document root) do dominio deve apontar para `site/public/`. Sem essa opcao (hospedagem compartilhada), renomeie `public/` para `public_html/` (o `bootstrap.php` ja reconhece) e deixe `app/`, `storage/`, `database/` e `.env` ao lado dela.
3. Crie `.env` no servidor (modelo em `.env.example`): `APP_ENV=production`, `APP_URL=https://dominio-final`, `MAIL_TO=<e-mail que recebe os contatos>`, `GTM_ID`/`GA4_ID` se houver. Dê permissao de escrita em `storage/`.
4. O `.htaccess` ja forca HTTPS, tira `www` e a barra final; precisa de `mod_rewrite` ligado. Ative o certificado SSL antes.
5. **Indexacao:** deixe `APP_NOINDEX=1` ate o cliente aprovar o site. Com 1, o site manda `noindex, nofollow` (meta e cabecalho) e o `robots.txt` bloqueia tudo. Na aprovacao, mude para `APP_NOINDEX=0`, confira `/robots.txt` (deve listar o Sitemap) e envie `https://dominio-final/sitemap.xml` no Google Search Console.
6. Depois de publicar: teste o formulario de /contact, os botoes de SMS e de ligacao no celular e uma URL inexistente (deve dar 404).
7. Redirecionamentos do site antigo (Mint) ja estao em `public/index.php`; mantenha o dominio antigo apontando para o novo, se houver.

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
Tudo no `/sitemap.xml`.
