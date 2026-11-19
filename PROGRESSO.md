# PROGRESSO (o orquestrador atualiza a cada tarefa; é o único estado necessário para retomar)

Cliente: **BY LEO** (ex-Mint Carpet & Upholstery Cleaning, Greater Orlando/FL) · Início: 18/11/2026 · Paleta: preto + dourado `#C9AA5C` (hero: B1)

## Blocos (marque `[x]` ao passar no `checar.mjs` e commitar)
- [x] **Fase 0** Reorganizar/condensar pasta (18/11/2026): `base-site`→`site`, MARCA.md, FICHA enxuta, docs p/ EN+SMS, arquivo em `E:\Apps\_arquivo\site-by-leo-kit\`, `docs/plano.md`
- [x] **B0** (coleta e FICHA fechadas 18/11/2026; falta só resposta do usuário à pergunta única) Ficha do cliente e plano — `docs/blocos/B0.md`
- [x] **B1** Fundação + hero (checkpoint aprovado 18/11: hero branca off-white, header quadrado; ver `docs/preferencias.md`) — `B1.md`
- [x] **B2** Copy (3 Opus em paralelo; aprovado por amostra 18/11, sem rodada extra) — `B2.md`
- [x] **B3** Seções da home (B3a ∥ B3b Sonnet; checar 4/4, 0 avisos de layout; montagem 390 olhada 18/11) — `B3.md`
- [x] **B4** Serviços, hub e institucionais (1 Sonnet; checar 13 rotas ok, avisos de layout = recortes de cards olhados e aprovados 18/11) — `B4.md`
- [x] **B5** Regiões e hub (1 Sonnet; checar 80/80, avisos = recortes de card já aceitos; montagens 390 Orlando + hub olhadas 18/11) — `B5.md`
- [x] **B6** Revisão final + correções (Opus reprovou → 1 rodada Sonnet resolveu tudo; interação ok, 2 bugs de menu corrigidos; checar 80/80) — `B6.md`
- [x] **B7** SEO e entrega (schema provider corrigido, og/twitter, title carpet sem canibalizar, README+.env.example, órfão arquivado; checar 80/80) — `B7.md`

## Plano (B0)
Serviços (6): Carpet, Upholstery, Couch & Sectional, Area Rug, Mattress, Pet Stain & Odor · Regiões (6): Orlando, Kissimmee, Winter Park, Windermere, Winter Garden, Lake Nona · Proibidas: ver `cliente/FICHA.md` · Detalhe: `docs/plano.md`

## Tarefa em andamento / próximo passo
B0 em andamento (18/11/2026): **A1 feito** (`_handoff/dados/avaliacoes.json` 29×5★, `mint.md`; GBP mostra "Temporarily closed" e 2 endereços → confirmar com cliente; não publicar a avaliação que cita concorrente). **A3** (folhas de contato em `_handoff/folhas/`) rodando. A4 feito (`_handoff/dados/inventario-midia.md`). FICHA fechada; usuário respondeu (ver `HANDOFF.md`: senha do site Mint, Codex p/ imagens, recortar logo nos vídeos, serviços/regiões confirmados). Próximo: coletar site Mint e iniciar **B1**.

**18/11 — Coleta Mint concluída** (`_handoff/dados/mint.md`, foto do Leo em `_handoff/dados/leo-about-mint.jpg`; FICHA atualizada; sem tela de senha). B1-mídia (Haiku) em andamento; depois B1a/B1b.

**18/11 — B1a concluído** (fundação EN, tokens, logos, rotas, SMS/ligação; relatório `_handoff/entregas/B1a.md`). Próximo: B1b (header + hero, 2 variantes) com servidor e watchers.

**18/11 — B1 fechado.** Próximo: **B2** (copy, 2 Opus em paralelo). Seções/páginas alternadas em fundo preto (estilo hero escuro). Pendências: reconferir privacidade em resolução cheia de F09/F10/F16 (aprovadas pelo usuário), "family-owned"/"Leo" como owner a confirmar com o cliente.

**18/11 — B2 iniciado:** 3 Opus em paralelo (A: textos-home + institucional; B: servicos; C: regioes + areas-atendidas). Relatórios em `_handoff/entregas/B2-{a,b,c}.md`. Ao voltar: aprovar por amostra (hero + 1 serviço + 1 região vs Herbo/copy.md), `php -l`, commit.
- **Frente A concluída e aprovada pelo orquestrador** (amostra lida: fatos batem com FICHA/mint.md; hero intacto). Pendências p/ B3 no relatório B2-a (campos novos, `par01` em midia.php, mural com fotos aprovadas, Instagram vazio → ocultar). Aguardando B e C.
- **Frente B concluída e aprovada** (amostra carpet/upholstery/couch ok). Para B4: templates de serviço com textos fixos PT; `servicos.php` cita vídeos V08/V09/V10/V16 → conferir se aprovados (HANDOFF só cita V03/V18) antes de exibir; `midia.pares` inexistente. Aguardando C.
- **Frente C concluída e aprovada** (Kissimmee lido: vacation homes "case by case", fontes em `fontes`). Campos `angulo`/`fontes` são internos (PT) e não podem ser renderizados. Para B3/B5: `' - SP'` em `pages/regiao.php:24` (schema); textos PT em breadcrumb/hero/avaliações/contexto; `avaliacoes_escolhidas` no formato "Nome I." deve casar com `avaliacoes.php`.
- **B2 FECHADO e commitado.** Próximo: **B3** (seções da home, B3a ∥ B3b Sonnet). Ler antes: `_handoff/entregas/B2-a.md` (campos novos da home, `par01`, mural, Instagram vazio).

**18/11 — B3 iniciado** (orquestrador): todas as seções ligadas em `home.php`; classe compartilhada `.secao-preta` criada no fim de `components.css` (seções pretas: `por-que-a-pj` e `chamada-final`). Sem par de fotos com "antes" aprovado → pares reais saem de quadros de vídeo (V13→V14, V09→V10) ou fotos "meio" (F02/F09/F14).
- B3a (Sonnet): faixa, antes-e-depois, cuidado-tecnico, grade, por-que, assinatura, **galeria** + dono de `midia.php` (`pares`) e comparador.js → `_handoff/entregas/B3a.md`.
- B3b (Sonnet): quem-somos, avaliações, regiões, mural, FAQ, chamada-final, rodapé + dono de `fitas.js` → `_handoff/entregas/B3b.md`.
- **B3b concluído** (checar 4/4; avaliações.php reescrito com 20 reais EN; pendências p/ B5: `partials/regiao/avaliacoes.php` imprime "Rated  on Google" com nota vazia e "Ler mais" PT; `mesAno` relativo envelhece). Aguardando B3a.
- **B3a concluído**: `midia.php['pares']` par01 F09 e par02 F02 (fotos "meio", sujo/limpo no mesmo quadro), par03 V13→V14 e par04 V09→V10 (quadros de vídeo; ordem a confirmar com o Leo), recortes em `public/assets/img/pares/`.
- **B3 FECHADO e commitado.** Orquestrador: copy da galeria ajustada aos 4 pares reais; `checar` em série 4/4 (em paralelo o servidor PHP embutido falha por concorrência → usar `--paralelo=1`); mídias não usadas = só as 8 proibidas.
- **Para o B4:** `servicos.php` ainda referencia fotos PROIBIDAS (F18/F13 em mattress, F20 em upholstery?, F08 em outro serviço; linhas ~520, 564, 659-688, 803, 855) → trocar por aprovadas; o card de mattress na grade da home está mascarado no partial (V08) até lá.
- **Para o B5:** `partials/regiao/avaliacoes.php` imprime "Rated  on Google" com nota vazia e "Ler mais" em PT; `mesAno` relativo envelhece.
- **Próximo: B4** (serviços, hub e institucionais).

**18/11 — B4 iniciado:** 1 Sonnet (serviços + hub + institucionais + troca das fotos proibidas em `servicos.php` + desmascarar card mattress). Relatório em `_handoff/entregas/B4.md`. Ao voltar: ler relatório, conferir montagem 390 de 1 serviço, `checar` B4, commit.
- **B4 FECHADO e commitado.** Fotos proibidas fora de `servicos.php`; V08/V09/V10/V16 só como quadro (`SV_SO_QUADRO`). Mattress usa **F23 gerada via Codex** (nota "illustrations" acima do CTA) → pendência do cliente: foto real ou aprovação. Contato grava em `storage/contato/mensagens.jsonl` (testado). Slug do pet = `pet-stain-odor-treatment`.
- **Para o B5:** `pages/regiao.php` defaulta F11 (proibida) e `posCard` antigo; `partials/regiao/avaliacoes.php` "Rated  on Google"/"Ler mais"; `partials/regiao/cta.php` cita WhatsApp em comentário; comentários HTML em PT disparam `--proibidas`.
- **Próximo: B5** (regiões e hub `/service-areas`).

**18/11 — B5 iniciado:** 1 Sonnet (6 regiões + hub; correções "Para o B5"). Relatório em `_handoff/entregas/B5.md`. Ao voltar: ler relatório, olhar montagem 390 de 1 região + hub, `checar` rotas de região, commit.
- **B5 FECHADO e commitado.** Defaults F11/F08 → F06/F09/V03; schema "<Cidade>, FL"; partials de região em EN (sem nota Google vazia); fix de rolagem lateral em Windermere @360 (`regiao.css`). Hub lista só as candidatas da FICHA. Pendências do cliente: vacation rentals (Kissimmee), cidade-base, lista/raio do hub, faixa de secagem; `mesAno` relativo envelhece (tratar no B6/B7).
- **Próximo: B6** (revisão final Opus, ≤ 2 rodadas).

**18/11 — B6 iniciado.** Passo 1 (mecânico): `checar` completo 5 larguras + proibidas → `_handoff/b6-checar.txt`. Grep: 32 arquivos com sobras só no código (comentários Riveliny/PJ/WhatsApp; classes `por-que-a-pj`, `prose-pj`, `como-cmp__lado--pj`, `origem 'pj'`); `public/assets/img/deco/` com SVGs Riveliny (ver quais são usados). E-mail `carpetcleaning.mint@gmail.com` = legado, pendência do cliente. Próximo: 1 Sonnet limpa sobras → revisor Opus.
- **Passo 1 FEITO e commitado** (7859f4c): classes renomeadas (`por-que`, `prose-plain`, `--destaque`, origem `real`), 11 SVGs deco arquivados, 0 sobras no código, 19 rotas 200, checar 80/80 (só falso positivo "V4" no path SVG). Relatório `_handoff/entregas/B6-limpeza.md`.
- **Passo 2 FEITO:** revisor Opus REPROVOU (2 bloqueiam: legenda trocada no /about; F23 gerada sem nota fora da página mattress; 9 deveriam: title duplicado, og.jpg 404, etc.) → `_handoff/entregas/B6.md`.
- **Passo 3 rodada 1 FEITA e commitada** (baa1f15): todos bloqueia/deveria aplicados; orquestrador conferiu grade (nota F23), galeria 2×2, /about, og 200, titles; subtítulo da galeria ajustado aos 4 pares. Decisão: sem 2ª rodada. Pendência p/ Leo: par03 (V13→V14) "after" parece mais escuro → confirmar ordem; GBP "Temporarily closed"; JSON-LD Kissimmee 34741 sem rua, `founder` removido.
- **Passo 4 FEITO:** interações ok em 390/1440 (menu, header, comparador, FAQ, fitas, vídeos, 114 links sms/tel com +14074738876, form, 404, console limpo). Corrigidos: foco do menu (app.js) e botão Call cinza no menu (components.css). Órfão: `partials/servico/bloco-comparador.php` (remover no B7). Relatório `_handoff/entregas/B6-interacao.md`.
- **B6 FECHADO e commitado.** Próximo: **B7** (SEO e entrega).

**18/11 — B7 iniciado:** 1 Sonnet (auditoria seo + correções + build + README + remover órfão `bloco-comparador.php`). Repo sem remote → só commit, sem push. Relatório em `_handoff/entregas/B7.md`.

## Ajustes pós-entrega (uma linha por ajuste: data, o quê, commit)
- 19/11/2026 · Lote 1 (17 itens + varredura): faixa/antes-depois/favicon/cards em PROTÓTIPO (?faixa=a|b, ?ad=1|2, ?cards=quadrado, favicon-opcoes/) aguardando escolha; cuidado-tecnico preto com orbe + pilares meia-tela Riveliny; por-que com copy do João + selfie F27 (logo Mint→BY LEO) + balão SMS; flex cards na extração; Meet Leo line art limpa + selo quadrado; balão flutuante Text Leo; galeria 8 pares (3 gerados, nota *); FAQ estilo Herbo com abas (componente global); avaliações/mural enxutos; sem 'real jobs' e sem nota do colchão; varredura em serviços/regiões/about/how-we-work. checar 80/80.
- 19/11/2026 · Escolhas do João: favicon opção 1, faixa B, antes/depois protótipo 1, cards horizontais (variáveis CSS + ferramenta local /ajustes/cards que salva app/data/por-que-ajustes.json); About com as fitas de avaliações da home (componente partials/avaliacoes-fitas.php).
- 19/11/2026 · Why BY LEO: lados alternados (foto à esquerda nos cartões 1 e 3), borda da foto suavizada, balão de SMS em vidro líquido saindo parcialmente do cartão com ponta à direita; valores finais salvos pelo João em site/app/data/por-que-ajustes.json.
-
- 19/11/2026 lote 2: serviços 2×2 no celular com seta de clique; Why BY LEO com CTA no fim (botões na mesma linha), cartões horizontais e de mesma altura no celular, balão menor; logo quadrada no header desktop; hero mobile ocupa a tela toda (faixa só depois do scroll), carrossel maior e botões Text Leo/Call Leo numa linha; header mobile estilo qoves (barra cheia → pílula no 1º scroll, CTA "Text Leo" em pílula).

## Regras novas do usuário (também copiadas para `docs/preferencias.md`)
-

## Pendências do cliente
- Ver `cliente/FICHA.md` §Pendências (senha Mint, horário, preços/garantia, anos de experiência, e-mail/domínio, nota GBP, autorização de mídia).

## Custo (anote ao fim de cada bloco: subagentes lançados, modelos, observação)
| Bloco | Agentes (modelo) | Rodadas de correção | Obs. |
|---|---|---|---|
| B2 | 3 × Opus (A ~191k, B ~216k, C ~228k tokens) | 0 | Orquestrador aprovou por amostra; php -l ok |
| B3 | 2 × Sonnet (B3a ~189k, B3b ~181k) | 0 | Orquestrador: montagem 390 + 1 print; ajuste de copy da galeria |
| B4 | 1 × Sonnet (~182k) | 0 | Orquestrador: hero mattress 390 + cards carpet 1440; checar 13 rotas |
| B5 | 1 × Sonnet (~103k) | 0 | Orquestrador: montagens 390 Orlando + hub; checar 20 rotas (80/80) |
| B6 | Sonnet limpeza (~75k) + Opus revisor (~222k) + Sonnet corretor (~142k) + Sonnet interação (~114k) | 1 | Orquestrador: amostra de prints + subtítulo galeria |
| B7 | 1 × Sonnet (~106k) | 0 | Auditoria 19 URLs; schema provider corrigido; checar 80/80; sem push (repo sem remote) |

- **B7 FECHADO e commitado** (18/11). Kit concluído; falta só pendências do cliente (`_handoff/entregas/B7.md`). APP_NOINDEX=1 até aprovação.
