# Plano de execução B0→B7 (extraído do HANDOFF; Fase 0 concluída)
Caminhos: `site/` agora é `site/`. Contexto/Fase 0 originais em `E:\Apps\_arquivo\site-by-leo-kit\kit\HANDOFF-sessao1-plano-original.md`.

## Modelos e economia (regra geral)
- **Orquestrador em Sonnet** (`/model sonnet` antes de começar; hoje o padrão salvo é Opus). Opus só na copy (B2) e no revisor final (B6). Haiku para mecânico.
- Um subagente por bloco/frente, brief ≤ 8 linhas apontando para arquivos, resposta ≤ 10 linhas, relatório em `_handoff/entregas/`.
- Estado só em `PROGRESSO.md`; `/clear` ao fim de cada bloco (“Leia CLAUDE.md e PROGRESSO.md e siga”).
- Visão barata: **folhas de contato** (montagens) para mídia e prints; nunca abrir 155 arquivos um a um nem página inteira 1440 sem necessidade; do manual PDF (48 MB) ler só as páginas de cor/tipo/logo.
- Script antes de modelo: `checar.mjs --layout --midias --proibidas=...`. Incluir na lista de proibidas **palavras PT** (`Higienização, orçamento, você, sofá, região, serviços, Fale`) e **`WhatsApp`, `wa.me`** → detecta automaticamente sobra de português e de canal errado.
- Sem `seo-audit` completo (dispara até 15 agentes): no B7 só `seo-technical`, `seo-schema`, `seo-local`.
- `riveliny-codigo.md` (28 KB): cada construtor lê só a seção dele (Grep pelo título), não o arquivo inteiro.


## Execução por bloco (≈ 17 lançamentos de subagente; 4–5 em Opus)

| Bloco | Agentes | O que fazem |
|---|---|---|
| **B0** | Orquestrador + **3** (A1 ∥ A3, depois A4) | Manual de marca já extraído na Fase 0. **A1 Sonnet (Chrome)**: site da Mint com senha (home, About, serviços, FAQ, galeria, contato) + avaliações do GBP (iniciais, texto fiel, data, URL; `referencia/herbo/avaliacoes/COMO-COLETAR.md`) → `_handoff/dados/mint.md`, `avaliacoes.json`, foto do Leo. **A3 Haiku**: script que gera folhas de contato (fotos HEIC em grades de 20 com nome; vídeos com 4 quadros cada, 12 por folha) — sem visão. **A4 Sonnet**: olha as ~11 folhas e escreve o inventário (serviço, uso, pares antes/depois, logo Mint visível → recorte, descartes, duplicados). Orquestrador fecha FICHA, decide serviços/regiões/proibidas e faz **a única pergunta em lote** ao usuário. |
| **B1** | **3** (Haiku ∥ Sonnet, depois Sonnet) | **B1-mídia Haiku**: converte o que o inventário aprovou (`tools/img.py` + pillow-heif; ffmpeg H.264 CRF 28, faststart, sem áudio, tonemap HDR→SDR, crop para tirar logo Mint, poster WebP) e gera `app/data/midia.php`. **B1a Sonnet “fundação EN”**: `npm install`, `git init`, tokens/fontes/logo/favicons, `bootstrap.php` (NAP, nav, JSON-LD), rotas EN + 301, `sms()`/`btn_sms()`, localização de todos os textos fixos, `lang="en-US"`. **B1b Sonnet “header + hero”**: abre prints `header-topo/hero/menu-mobile` + `frames.mjs` da Riveliny, faz `?hero=branco` e `?hero=escuro`, compara lado a lado. Orquestrador sobe PHP + 2 watchers uma vez. → **CHECKPOINT** (2 prints × 2 larguras + paleta). |
| **B2** | **3 Opus em paralelo** (arquivos disjuntos) | A: `textos-home.php` + `institucional.php`. B: `servicos.php` (6 serviços × ~1.300 palavras). C: `regioes.php` + `areas-atendidas.php` (6–8 regiões × ~1.100, fato local só com WebSearch). Separar B e C (o kit diz 2) porque são ~16 mil palavras em inglês; cada um fica com contexto limpo. Fontes: Mint (fatos/vocabulário) + Herbo (nível de persuasão) + `docs/copy.md` aplicado em inglês. Orquestrador aprova por amostra; ≤ 1 rodada extra. |
| **B3** | **2 Sonnet em paralelo** | B3a e B3b conforme `docs/blocos/B3.md` (adaptar partials existentes, não reescrever). Orquestrador edita `home.php`/`app.css`/`app.js`. |
| **B4** | **1 Sonnet** | Serviços, hub, institucionais (About Leo com foto do Leo), contato funcional, privacidade, 404. |
| **B5** | **1 Sonnet** | Regiões + hub `/service-areas`, JSON-LD por região. |
| **B6** | **Haiku → Opus → Sonnet** (≤ 2 rodadas) | Mecânico (checar completo + grep de sobras PJ/Riveliny/PT/Mint indevido), revisor Opus com montagens, corretor Sonnet; checagem interativa única. |
| **B7** | **1 Sonnet** | SEO (3 skills), og.jpg, build, README do cliente, relatório final de pendências. Push só se houver remoto (perguntar). |

Paralelismo só com arquivos disjuntos; nunca mais de um agente usando o Chrome; no máximo 2 Chromium ao mesmo tempo (16 GB RAM).


## Decisões padrão (entram na pergunta única do B0 só para confirmação)
- **Serviços com página (6):** Carpet, Upholstery, Couch & Sectional, Area Rug, Mattress, Pet Stain & Odor. Commercial e vacation rentals como seções/FAQ até haver escopo confirmado. Seção-assinatura por serviço (ex.: processo de extração em acordeão, teste de cor do tapete, baixa umidade no colchão).
- **Regiões com página (6):** Orlando, Kissimmee, Winter Park, Windermere, Winter Garden, Lake Nona; demais só na lista do hub.
- **Fora da copy até confirmar:** preços/promo US$99, prazos de secagem, garantia 48 h, eco/non-toxic/sanitização, seguro/licença, horário, endereço completo, anos de experiência. Nota Google só depois de conferida no GBP (hoje 5.0/29).
- Sem páginas em espanhol na fase 1.


## Pergunta única ao usuário (fim do B0, em lote)
1. Senha do site legado da Mint (pedida a Victor; não fica em arquivo).
2. Magnific: conectar o MCP **ou** aceitar recorte/reenquadramento da foto do Leo sem a logo por enquanto.
3. Confirmar serviços e regiões acima (e o que mais estiver no inventário de mídia sem resposta).


## Verificação
- Por bloco: `node tools/checar.mjs --rotas=<rotas do bloco> --layout --proibidas=<lista da FICHA + palavras PT>` verde; prints em montagem 360/390/768/1440 **olhados** e comparados com `referencia/riveliny/prints/`; interação (menu, header-pílula, comparador, acordeões, FAQ, fitas, vídeos, links `sms:`/`tel:`) por Playwright.
- Final: `--midias` zerado, revisor Opus `APROVADO`, auditoria SEO reauditada uma vez, `npm run build` ok, 301 dos slugs antigos respondendo.
- `PROGRESSO.md` atualizado a cada tarefa (inclusive a tabela de custo) e commit por bloco.

