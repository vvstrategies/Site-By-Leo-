# HANDOFF — leia isto primeiro

**ATUALIZAÇÃO: B7 concluído; todos os blocos fechados.** **Estado (18/11/2026):** Fase 0, B0, B1, B2 (copy EN), B3 (home), B4 (serviços, institucionais) B5 (6 regiões + hub `/service-areas`) e **B6 (revisão final, correções e teste de interação) concluídos e commitados**. **Próximo: B7 (SEO e entrega; `docs/blocos/B7.md`; ver notas do B6 em `PROGRESSO.md` e `_handoff/entregas/B6*.md`).** Mattress usa imagem gerada (F23) até o Leo mandar foto real. Seções pretas usam a classe `.secao-preta` (`components.css`). Pares antes/depois reais em `midia.php['pares']`.

**Decisões do usuário (definitivas; detalhe em `docs/preferencias.md` §Decisões do checkpoint B1):**
- Hero **branca** aprovada, fundo off-white `#FAF9F6`. Variante escura removida da home, mas o CSS (`.home-hero--escuro` em `site/assets/src/css/secoes/hero.css`: preto → marrom quase preto, brilho dourado muito leve, grão anti-banding) é o **padrão para seções/páginas alternadas em fundo PRETO**.
- Header **quadrado** (raio 12 barra / 6 CTAs), 2 estados: solto/transparente no topo → recolhe numa barra de vidro escuro no 1º scroll (estilo qoves.com). Sem botão de "leitura ampliada". Sem sobras Riveliny: `public/assets/img/deco/` ainda tem SVGs Riveliny não usados no hero; `curvas.svg` ainda é usado em `chamada-final.php` (tratar no B3).
- Hero: H1 "Carpet & Upholstery Cleaning in Orlando, Florida" (3 linhas), descrição curta, kicker com região, sem linha "Serving…". Fotos em loop (~25% mais lentas).
- Fotos aprovadas: F02, F03, F04, F06, F07, F09, F10, F12, F14, F15, F16, F17, F21 + **F22 = retrato do Leo** (foto real, logo Mint trocada pela logo BY LEO por composição; `site/public/assets/img/home/leo-retrato*.webp`). **Não usar:** F01, F05, F08, F11, F13, F18, F19, F20. Vídeos V03 e V18 ok.
- Imagens geradas só via **Codex CLI** (nesta versão: `codex exec --sandbox workspace-write --enable image_generation "..."`; `--full-auto` não existe).

**Decisões fixas:** cliente nos EUA → site em **inglês americano**; **canais só SMS e ligação, nunca WhatsApp**; preto `#000` + dourado `#C9AA5C` (gold-700 `#7D6119` para texto sobre claro), branco/off-white predominante; Playfair Display + Montserrat; rotas EN (`/services/<slug>`, `/carpet-cleaning-orlando`, `/service-areas`, `/about`, `/how-we-work`, `/contact`, `/privacy-policy`) + 301 dos slugs Mint; só fatos confirmados (`cliente/FICHA.md`). Serviços (6) e regiões (6) confirmados.

**Pendências / a confirmar com o Leo:** "family-owned" e Leo como owner; garantia 48 h / "100% satisfaction" (NÃO publicar); eco-friendly; comercial; horário, anos de experiência, IICRC/seguro/licença, e-mail BY LEO; nota Google 5.0/29 (só após confirmar); reconferir privacidade em resolução cheia de F09/F10/F16 (aprovadas); política de privacidade é rascunho. Coleta do site Mint feita (`_handoff/dados/mint.md`; sem senha).

**Ambiente (religar se caiu; `docs/ambiente.md`):** em `site/`: `npm run serve` (localhost:8080), tailwind e esbuild em `--watch`. Disco E: ~11 GB. Subagentes não sobem servidor nem build.

**Sobras PT/PJ ainda no `site/`** (a reescrever no B2–B5): `app/data/{textos-home,servicos,regioes,areas-atendidas}` e `institucional` (exceto 404/contato) ainda em PT/PJ com slugs PJ; partials das seções da home; rodapé e `/services` mostram PT até o B2.

**Estrutura:** `CLAUDE.md HANDOFF.md PROGRESSO.md` · `docs/` · `cliente/` (FICHA, MARCA, logos, midia bruta) · `referencia/` · `site/` · `_handoff/` (dados, entregas, shots). Arquivo morto: `E:\Apps\_arquivo\site-by-leo-kit\`.
