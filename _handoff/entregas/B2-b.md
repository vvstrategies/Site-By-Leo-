# B2 — Frente B: `site/app/data/servicos.php` (6 serviços, inglês americano)

`php -l` ok. Sem servidor, sem commit. Varredura: nenhuma ocorrência de WhatsApp/wa.me, PT, PJ, Riveliny, Mint, Herbo, preço, garantia, eco/non-toxic/pet-safe, sanitização/alérgenos, certificação, marca de produto ou prazo de secagem.

## Serviços, palavra-chave dona e tamanho
| slug | palavra-chave dona | palavras* | title (car.) | description (car.) | seção-assinatura |
|---|---|---|---|---|---|
| carpet-cleaning | steam carpet cleaning | ~1.690 | 53 | 154 | `cartoes` cômodo a cômodo (quartos, escada, corredor, sala, bonus room) + `comparativo` máquina alugada x extração |
| upholstery-cleaning | upholstery cleaning Orlando | ~1.485 | 51 | 154 | `teste` umidade controlada (4 passos, vídeos V09/V10) |
| couch-sectional-cleaning | sectional couch cleaning | ~1.510 | 50 | 152 | `tabela` tecido a tecido (microfiber, polyester, olefin, cotton, linen, couro/vinil sob orçamento) |
| area-rug-cleaning | area rug cleaning Orlando | ~1.310 | 49 | 147 | `perguntas` "4 perguntas antes de molhar" (teste de cor) |
| mattress-cleaning | mattress cleaning Orlando | ~1.260 | 53 | 151 | `camadas` (capa → quilting → espuma → núcleo; baixa umidade) |
| pet-stain-odor-treatment | pet stain and odor treatment | ~1.375 | 50 | 150 | `comparativo` por idade do acidente (spray em casa x Leo) |
\* contagem inclui hero, seções, FAQ, CTA e metadados. O carpet passa de 1.500 por causa dos 6 links de cidade.

"carpet cleaning Orlando" ficou **reservada para a página de região** `/carpet-cleaning-orlando` (evita canibalização); por isso o carpet de serviço é dono de "steam carpet cleaning".

Estrutura por serviço (Herbo): hero (H1 ≤ 14 palavras, intro 50–60 palavras, 4 benefícios, apoio) → bloco "o que resolve" (`lista` + citação real de avaliação) → avaliações → assinatura → materiais/tipos → como funciona (`etapas`, diferente em cada serviço) → por que profissional (objeção "faço em casa"/"troco o sofá") → FAQ própria (6–8) → CTA final. 24 mensagens de SMS, todas diferentes e citando o serviço. Objeções com limite honesto (mancha antiga, couro, tecido "S", urina no núcleo, tapete antigo → especialista).

Comparação com a Herbo (home + /servicos/limpeza-de-tapetes): igualei o H1 com diferencial ("…with a color test before any water", espelho do "com a fibra identificada antes"), a frase-tese no intro, o argumento "trocar custa mais" (couch) e "o que nunca se faz" (comparativos). A Herbo não usa mensagem pronta; aqui cada CTA tem SMS próprio. Nosso texto é mais longo que a página de tapete da Herbo (~1.150).

## Campos
- **Novo (não renderizado):** `palavra_chave` (SEO, para o B6/auditoria). Opcional: o template pode usá-lo em `<meta>`/schema `keywords`.
- Já existentes e usados: `objecao`, `nota`, `link`, `links`, `cta` por bloco; `sujeira`/`cuidado` em `cartoes`; `colunas`/`linhas` em `tabela` e `comparativo`; `itens[pergunta, texto]` em `perguntas`.
- `midia.pares` = `[]` em todos: `midia.php` não tem a chave `pares` (o bloco `comparador` quebraria). Não usei o tipo `comparador`.
- Mídia escolhida só entre IDs reais de `midia.php` (F01–F22, V01–V22). Card: carpet F06, upholstery F17, couch F14, rug F07, mattress F18, pet V12. Hero: V21, V08, V18, V01, F18, V11. Mattress só tem F13/F18; pet não tem mídia de urina (usei V11/V12/F08 de manchas, sem legenda dizendo que é pet).
- Links de região: `/carpet-cleaning-{orlando,kissimmee,winter-park,windermere,winter-garden,lake-nona}` (dependem dos slugs da Frente C; `orlando` já existe).

## Textos fixos em PT nos templates (não são meus; corrigir no B3/B4)
`pages/servico.php`: "Ver como funciona", "Perguntas frequentes", "Na mesma visita", "O que clientes dizem, nota". `_util.php`: "Saiba mais". `bloco-cartoes.php`: "O que aparece", "O cuidado". `bloco-camadas.php`: "De cima para baixo". `bloco-perguntas.php`: chip "Mande a foto da etiqueta" (sugestão: "Text Leo a photo of the back"). `bloco-comparador.php`: "Antes/Depois", aria "Arraste para comparar". `bloco-familias.php`: rótulos PT. Também: o selo do hero mostra `nota`/`total` vazios até o Leo confirmar.

## Fatos que faltaram (pendências do cliente) e o que liberaria
| Afirmação não escrita | Liberaria |
|---|---|
| Prazo de secagem por serviço (legado: 4–12 h, inconsistente) | Leo confirmar um prazo por serviço → FAQ "When can we walk/sit…" ganha número |
| Garantia de re-limpeza 48 h / "100% satisfaction" | Política escrita do Leo |
| Preço/promo ($99 3 quartos, sectional a partir de…) e mínimo de serviço | Tabela confirmada; FAQ "only some rooms" responde sem "Yes" porque o mínimo é desconhecido |
| Eco-friendly/non-toxic/pet-safe; produtos (pH, enzimas, marca) | Fichas técnicas (SDS) dos produtos → FAQ "pets during the visit" poderia dizer mais |
| Leo faz pessoalmente todo serviço ("runs every job personally") | Confirmação do Leo; hoje a copy só diz "Leo checks / Leo cleans", apoiada nas avaliações |
| Move móveis leves / o que não move | Política do Leo (hoje: "tell Leo what's in the room") |
| Couro e vinil (limpa e hidrata?) | Confirmar escopo; hoje "quoted case by case" |
| Throw pillows, rug pad, protetor de tecido, deodorização | Confirmar se oferece |
| Vacation rentals (escopo, recorrência) | Confirmar; hoje só parágrafo no mattress + "confirmed case by case" |
| Nota Google 5.0/29 | Leo confirmar no GBP (perfil "Temporarily closed") |
| Fotos antes/depois de pet stain e de colchão limpo | Mídia real do cliente |

Citações de avaliações usadas (texto fiel, sem nome): Corey D. (carpet), Kelsey M. e Ludmilla D. S. (upholstery), Lichelle W. (couch), Jonathan A. (rug), Paula C. (mattress), Paulo S. T. F. (pet). Nenhuma tradução automática do espanhol foi citada como fala do cliente.
