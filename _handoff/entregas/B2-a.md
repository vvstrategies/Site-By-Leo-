# B2 — Frente A (textos-home.php + institucional.php) · 18/11/2026

Arquivos: `site/app/data/textos-home.php`, `site/app/data/institucional.php` (ambos `php -l` OK). Sem servidor, sem commit.
Hero **intocado** (kicker, titulo, destaque, subtitulo, botao, apoio idênticos ao HEAD; conferido por diff).
Destaques conferidos por script (todo `destaque` é substring exata do `titulo`). Varredura: zero WhatsApp/PT/PJ/Riveliny/Herbo/travessão/exclamação fora das mensagens de SMS ("Hi Leo!").

## Comparação com a Herbo (home, seção a seção)
| Herbo | BY LEO |
|---|---|
| "O que muda depois da higienização" + 5 benefícios | antes-e-depois: "It looks clean until you see the after" + de onde vem a sujeira + 5 benefícios + objeção "What if the stain is old?" com citação real |
| "Jeito comum x jeito Herbo" | /how-we-work `comparativo` (5 linhas: profundidade, odor, água, resíduo, tecido) |
| "Fatores de avaliação" (fibra, sujeira, manchas...) | pilar 1 + FAQ "Could cleaning damage..." + etapa "Inspection and fiber check" |
| Impermeabilização (o que faz / como durar / limite) | seção-assinatura = **hot water extraction** (protetor NÃO é ofertado): "Each pass of the wand leaves a clean stripe behind." + What extraction does / How to keep it clean longer / "Why do some stains come back?" (wicking) + ressalva honesta |
| Equipe | por-que (cartões: contato direto, pontual, preço antes) + quem-somos "Meet Leo" + /about |
| Avaliações 5,0/55 | avaliações SEM nota/contagem (pendente), temas em aspas literais |
| "Vale limpar ou trocar?" | FAQ "Is it worth cleaning my couch, or should I just replace it?" |
| Cobertura / pagamento / pós-serviço | regiões (6 cidades com página + ZIP por SMS); pagamento omitido (sem dado); pós-serviço em pilar 3, etapa final e FAQ de secagem |
| FAQ 36 | FAQ 9 (preço, dano, secagem, mancha antiga, urina de pet, preparo/móveis, limpar x trocar, vacation rentals, área) |

## Campos novos / mudanças que os templates (B3/B4) precisam tratar
**textos-home.php**
- `grade-servicos.cta` (SMS abaixo da grade) — novo, opcional.
- `mural-videos.cta` (SMS) e `mural-videos.rotulos` (V01–V22 em EN) — novos. O partial tem rótulos PT/PJ fixos (`V1`…`V16`) e fotos F1/F5/F8/F11 (F01/F05/F08/F11 **não aprovadas**): ler `$t['rotulos']` e trocar as fotos.
- `mural-videos.botao.href` = `''` (Instagram BY LEO pendente; `SITE['instagram']` vazio): o partial deve **esconder o botão do Instagram quando href vazio** e mostrar o `cta`. Não linkar o IG da Mint sem decisão.
- `galeria-antes-depois.nota` = `''` (mídia real) + `nota_banco` (usar só se entrar par de banco).
- `antes-e-depois.par` = `'par01'`: `midia.php` ainda **não tem `pares`**; B3 cria o par real (sugestões na FICHA: 5033/5035→5059/5053, 4842→4845, 5034→5066/5064, 4600→4616; ou vídeo V13→V14). O partial testa `origem === 'pj'` para escolher a legenda: trocar para `'cliente'`.
- `quem-somos.vazado` = `'BY LEO'`; `selos` sem nota Google (o fallback do partial usa `SITE['nota_google']`, vazio). `midia` = `['F22','F15']` (partial lê F6/F2 fixos: trocar para F22 retrato do Leo + F15).
- `impermeabilizacao` (chave mantida) agora é a seção-assinatura de **extração**: itens com V11, V03, V18; `botao` → `/services/carpet-cleaning`.
- `por-que-a-pj` (chave mantida): o partial usa `midia('G4')` (imagem gerada PJ) e `g4-...` fixos: trocar fundo (sugestão `V22` ou foto real nítida).
- `cuidado-tecnico.pilares[].midia` = F14, F16, F15 (todas aprovadas).
- `faq.texto` começa com "Did not find yours? " (o partial remove esse prefixo no rodapé, mantido).
- Partials ainda com classes/cores PJ (`text-azul`, `bg-vermelho`, `bg-navy`, `curvas.svg`): fora do escopo da copy (B3).

**institucional.php**
- `privacidade` (NOVO: meta, kicker, titulo, intro). Hoje `politica-de-privacidade.php` tem o texto fixo (já EN); ler daqui se o B4 quiser.
- `sobre.equipe.legenda_f6/legenda_f2` agora descrevem **F22 (Leo)** e **F15**: `sobre.php` lê `midia('F6')`/`F2`/`F1` fixos → trocar para F22/F15 e uma foto aprovada na hero.
- `sobre.linha.marcos[].quando` sem anos (rótulos: The work / Mint / Reviews / BY LEO), porque ano de início não está confirmado.
- `como.produtos` deixou de ser "produtos eco" (não confirmado) e virou "método por peça" (ícones gota/selo-excelencia/folha).
- `como.etapas[].midia`: V17, V22, V11, V03, V08, F06; `como.equipamento` continua com V02 no template (legenda já descreve escada).
- `contato.assuntos[].msg`: cada chip com mensagem própria (pede nº de cômodos/lugares/tamanho). `assunto` inalterado.

## Mensagens de SMS (todas diferentes)
hero (inalterada) · antes-e-depois (foto da mancha) · cuidado-tecnico (dúvida antes de agendar) · grade (o que limpar) · por-que (agendar) · assinatura (extração + nº de cômodos) · avaliações · regiões (ZIP) · mural · FAQ (pergunta) · chamada final (foto + ZIP) · galeria · about ×3 · how-we-work ×3 · contact ×7 chips · 404.

## Fatos que faltaram (ficaram de fora) e o que os liberaria
- **Nota/nº de avaliações (5.0 / 29)**: Leo confirmar no GBP → liberar selos de quem-somos, título das avaliações ("29 reviews, all five stars") e `SITE['nota_google']`.
- **Leo como owner/founder, "family-owned", "faz todo serviço pessoalmente"**: texto evita os termos; usa "o nome nas avaliações" e "contato direto". Confirmação escrita do Leo libera "Leo runs every job himself" (forte para a landing).
- **Anos de experiência / história do nome BY LEO**: liberaria a linha do tempo com datas e o "vazado" com ano.
- **Prazo de secagem em horas**: hoje "depends on fiber, thickness, airflow, humidity". Faixa confirmada pelo Leo libera resposta objetiva na FAQ (objeção nº 1 da Herbo).
- **Preço / promo US$99 / combos**: sem preço; "free quote, price confirmed before work starts". Tabela ou "a partir de" do Leo liberaria âncora de preço.
- **Garantia 48 h / 100% satisfaction**: omitida. Política escrita libera reversão de risco no CTA final.
- **Eco-friendly / non-toxic / pet-safe / sanitização / alérgenos**: omitidos (inclusive FAQ de pets fala só do processo). Ficha técnica dos produtos + OK do Leo libera.
- **Seguro / licença / IICRC**: omitidos. Certificados libera bloco de confiança.
- **Comercial / vacation rentals**: só FAQ "Do you clean vacation rentals…" sem prometer escopo. Escopo confirmado libera seção própria.
- **Horário**: omitido (nenhuma menção). **Instagram/Facebook BY LEO**: pendente (botão do mural vazio). **E-mail BY LEO**: contato usa o legado via SITE.
- **Menção a Mint**: usada 3× como transição (quem-somos, avaliações, /about e meta do /about) para explicar que as avaliações citam "Mint". Revisão manual no `checar --proibidas`.

## Contagem de palavras (texto visível; sem mensagens de SMS/ids)
textos-home: **~2.500** (meta 35 · hero 49 · faixa 55 · antes-e-depois 208 · pilares 298 · grade 71 · por-que 202 · assinatura 426 · quem-somos 84 · avaliações 67 · regiões 108 · mural 116 · FAQ 655 · chamada final 67 · galeria 66).
institucional: **~1.960** (about 740 · how-we-work 937 · contact 182 · privacy 60 · 404 42).
