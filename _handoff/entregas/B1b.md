# B1b — Header + hero (2 variantes) — 18/11/2026
- Variantes: `/?hero=branco` (padrão) e `/?hero=escuro`. `app/pages/home.php` define `$heroVariante` e `$headerTema` (branco: texto/logo pretos; escuro: texto branco, logo dourada); passa a variante ao partial `hero`. CSS no fim de `assets/src/css/secoes/hero.css` (o checkpoint remove a variante não escolhida).
- Mídia do hero: F02, V03, F15, F19 (col. A) e F21, V18, F01, F17 (col. B). Privacidade conferida em resolução cheia nas fotos (F02, F15, F19, F21, F01, F17). Descartadas por porta-retrato visível ou tema natalino: F07, F06, V08, V06, V02, F12, F03. Vídeos V03/V18 conferidos só pelo poster.
- Copy EN (em `app/data/textos-home.php`, chave `hero`, mais `meta`): kicker área, H1 "Carpet and upholstery cleaning that comes to your home", subtítulo, CTAs "Text Leo for a Quote" (SMS) e "Call (407) 473-8876". Sem preço, garantia, nota ou anos. Removido o selo de estrelas (nota não confirmada).
- Home: avisos PHP resolvidos desligando (comentadas em `home.php`) as seções abaixo do hero até o B3; hero renderiza sem erro. `checar.mjs --rotas=/ --layout` verde, 0 avisos.
- Comparação com a Riveliny: grade de 2 colunas rolando em sentidos opostos, mobile com fotos acima e texto sobreposto, header transparente que vira pílula ao rolar (não alterado). Não rodei `frames.mjs` da rolagem (header herdado já era a pílula); menu mobile (tela cheia) não foi reprintado.
- Ajuste mobile: fotos esmaecem sob a logo e os botões do header.
- Pendência: menu mobile ainda com gradiente preto/charcoal herdado; revisar no B3 se quiser reprint.
