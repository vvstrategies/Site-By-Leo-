# B2 · Frente C: regiões + hub /service-areas (18/11/2026)

Arquivos reescritos em inglês americano: `site/app/data/regioes.php` (6 regiões) e `site/app/data/areas-atendidas.php` (hub). `php -l` ok nos dois. Sem servidor, sem commit.

## Slugs e rotas
`orlando`, `kissimmee`, `winter-park`, `windermere`, `winter-garden`, `lake-nona` → `/carpet-cleaning-<slug>` (rotas.php). Os slugs de serviço em `servicos_destaque` seguem a FICHA: `carpet-cleaning`, `upholstery-cleaning`, `couch-sectional-cleaning`, `area-rug-cleaning`, `mattress-cleaning`, `pet-stain-odor-treatment`. Precisam bater com o `servicos.php` da Frente B; se o card não existir, o template pula o item.

## Campos
- **Nenhum campo novo.** Mantive as chaves que os templates leem: nome, prep, tipo, municipio, titulo, meta, kicker, intro, beneficios, hero_botao, angulo, assinatura, contexto, servicos_h2/intro/destaque, avaliacoes_intro/escolhidas, bairros_proximos, faq_h2, faq, cta (com `botao`), midia, fontes.
- Hub: tirei `demais.bairros_sp`, que era da PJ. O template usa `?? []`, então nada quebra. A lista de cidades fica toda em `demais.cidades`.
- `municipio` agora guarda o condado (Orange/Osceola County). Para Lake Nona, guarda "Orlando". O card do hub usa esse texto como rótulo.
- `avaliacoes_escolhidas` usa o formato "Nome I." (ex.: `Juliana S.`, `R G`). Precisa casar com o `nome` que o B3 gravar em `avaliacoes.php`. Hoje `itens` está vazio, então o template cai no fallback. Ficaram fora a avaliação que cita concorrente (Lauren M.), as que citam "Mint" (Elida T., Laura S., marcos l.) e as em espanhol (tradução automática).
- Mídia, só ids aprovados: Orlando F06/F09/V03 · Kissimmee F16/F12/V03 · Winter Park F07/F17/V18 · Windermere F15/F14/V18 · Winter Garden F03/F04/V03 · Lake Nona F10/F02/V18.

## Restos PT/SP nos TEMPLATES (fora do meu escopo; corrigir no B3)
- `pages/regiao.php:24`: `' - SP'`. Com Lake Nona (`tipo` = `regiao`), o schema sai "Lake Nona, Orlando - SP". Trocar por `', FL'`.
- `pages/regiao.php:42` e `pages/areas-atendidas.php:16`: breadcrumb `'Áreas atendidas'` → "Service Areas".
- `partials/regiao/hero.php:24`: `'Ver perguntas frequentes'` → "See common questions".
- `partials/regiao/avaliacoes.php:38/53`: `Ler mais` e `Ler menos` → "Read more" e "Read less".
- `partials/regiao/contexto.php:6`: fallback `'Sobre '`.
- Classes `text-navy`, `bg-vermelho` e `text-azul` são da PJ (só visuais, conferir no B3).

## Ângulo por região (nada repetido)
| Região | Ângulo / seção-assinatura | Palavras* |
|---|---|---|
| Orlando | Clima úmido (umidade controlada, AC, tempestade à tarde) e cidade de inquilinos (apartamentos) | 1.049 |
| Kissimmee | Casa de temporada entre hóspedes (escopo caso a caso) e casa de família inteira numa visita | 1.060 |
| Winter Park | Tapetes e tecidos finos: teste de solidez de cor, peça antiga avaliada, desbotamento explicado | 1.068 |
| Windermere | Casa grande orçada cômodo por cômodo, guarita, ruas de terra (areia), protetor solar no sectional | 1.056 |
| Winter Garden | Onde a casa de família gasta primeiro: escada, patamar, bonus room, quarto das crianças, cachorro | 1.033 |
| Lake Nona | Primeira limpeza da casa nova: corredores de passagem antes de aparecer, tecido de performance | 1.018 |
| Hub | Como funciona (4 passos), 6 regiões, 10 cidades sem página, FAQ (6) | 693 |

*Contagem só do texto visível, sem SMS, meta e notas. Com meta e SMS, cada região fica em ~1.100.

Cada região tem 6 a 8 FAQs, SMS diferente em hero, assinatura, contexto e CTA final (todos citam a cidade e a situação), e `cta.texto` com a ligação (407) 473-8876. Meta title tem 41 a 54 caracteres; description tem 144 a 154.

## Fontes dos fatos locais (também em `fontes` de cada região)
- **Orlando**: sede de Orange County; 307.573 hab. (Censo 2020); clima subtropical úmido; chuva de maio ao fim de outubro; 51,45 in/ano → https://en.wikipedia.org/wiki/Orlando,_Florida. ~60% dos domicílios alugados (39,7% próprios) → https://www.census.gov/quickfacts/fact/table/orlandocityflorida,US/PST045222 e https://orlando.gov/files/sharedassets/public/v/1/departments/edv/city-planning/acs-2023-1-year-summary-report-for-orlando.pdf. Tempestades à tarde → https://www.fox35orlando.com/news/florida-rainy-season-2025-guide. Baldwin Park na antiga base do Naval Training Center → https://epa.gov/fedfac/naval-training-center-orlando-site-spotlight. Bairros no mapa da cidade → https://gis.orlando.gov/PDF_Docs/NeighborhoodMaps/NeighborhoodMap36x45.pdf
- **Kissimmee**: maior cidade e sede de Osceola; 79.226 hab. (2020); margem noroeste do Lake Tohopekaliga; Walt Disney World aberto perto em 1971 → https://en.wikipedia.org/wiki/Kissimmee,_Florida. "Mais de 30.000 vacation homes em Osceola County" (DT Minich, CEO da Experience Kissimmee, News 13, jul/2026) → https://mynews13.com/fl/orlando/news/2026/07/01/tourism-bookings-up-ahead-of-fourth-of-july
- **Winter Park**: incorporada em 1887; Rollins College (1885); Chain of Lakes com canais navegáveis; ruas de tijolo e copa de carvalhos; 29.795 hab. (2020) → https://en.wikipedia.org/wiki/Winter_Park,_Florida e https://cityofwinterpark.org/government/about/history/
- **Windermere**: fundada em 1887 por John Dawe; istmo entre Lake Down e Lake Butler; centro com ruas de terra; 3.030 hab. (2020) → https://en.wikipedia.org/wiki/Windermere,_Florida. CDP Lake Butler cerca a cidade, 18.851 hab., inclui Isleworth → https://en.wikipedia.org/wiki/Lake_Butler,_Orange_County,_Florida
- **Winter Garden**: 34.568 (2010) → 46.964 (2020); citros; Lake Apopka; Plant Street e distrito histórico na West Orange Trail; comunidades grandes ao sul da SR 50; divisa com Windermere e Horizon West → https://en.wikipedia.org/wiki/Winter_Garden,_Florida. +35,9% → https://www.wintergardenvox.com/articles/census-shows-significant-population-growth-greater-racial-and-ethnic-diversity-in-the-region-from-ocoee-to-oakland
- **Lake Nona**: dentro dos limites de Orlando, a sudeste do aeroporto; 17 mi²; Medical City (UCF College of Medicine); USTA National Campus; Laureate Park e VillageWalk; ZIPs 32827 e 32824 → https://en.wikipedia.org/wiki/Lake_Nona
- Cuidado de geografia: Dr. Phillips e Celebration são comunidades não incorporadas, então o hub diz "cities and communities". Não afirmei nada sobre endereço postal "Windermere" fora da cidade (sem fonte).

## Fatos que faltaram (o que liberaria)
- **Vacation rentals** (Kissimmee): o escopo ainda não está confirmado, então a página diz "confirmed case by case" e não promete janela nem same day. Libera: Leo confirmar se atende casas de temporada, antecedência e se trabalha sem o dono presente (lockbox).
- **Secagem**: nenhuma página dá horas. As FAQs dizem que depende. Libera: Leo definir uma faixa consistente (o legado Mint é inconsistente).
- **Base em Kissimmee**: não escrevi "based in Kissimmee". Libera: Leo autorizar citar a cidade-base (o GBP mostra Kissimmee).
- **Lista de cidades do hub**: copiei a FICHA (10 cidades). Raio e ZIPs estão pendentes, por isso o hub manda "text your ZIP code". Libera: Leo confirmar a lista e o raio.
- **Nota e contagem do Google**: não citei (só trechos entre aspas das avaliações). Libera: confirmação 5.0/29 no GBP.
- **Fã/secagem rápida, mover móveis, frequência de limpeza**: não usei (só aparecem no legado Mint). Libera: Leo confirmar.
- **Couro e vinil**: sempre "quoted only after Leo sees them", conforme a FICHA.

## Comparação com a Herbo (página de Moema + home)
A Herbo estrutura a página de bairro em volta de uma tese local ("em Moema o endereço tem andar"), com números locais (condomínios, km²), FAQ de logística e CTA com mensagem pronta. Repliquei o modelo: cada região tem uma tese própria (umidade, temporada, teste de cor, cômodo por cômodo, onde a casa gasta, casa nova) sustentada por dado com fonte (chuva/ano, % de inquilinos, 30 mil vacation homes, 1887, 3.030 hab., +36%, 17 mi²). A objeção é respondida com limite honesto ("Old urine can leave a color change that cleaning only lightens"). Ficamos abaixo da Herbo em prova numérica da empresa (nota e nº de avaliações, horário, preço), que dependem do Leo.
