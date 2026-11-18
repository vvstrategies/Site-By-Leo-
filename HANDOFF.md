# HANDOFF — leia isto primeiro

**Estado (18/11/2026):** Fase 0 e **B0 concluídos** (coleta de avaliações GBP, folhas de contato e inventário de mídia em `_handoff/`; FICHA fechada). Nada do site BY LEO foi construído ainda.

**Respostas do usuário à pergunta única do B0 (definitivas):**
1. **Coleta Mint concluída** (18/11/2026): fatos em `_handoff/dados/mint.md`; foto do Leo em `_handoff/dados/leo-about-mint.jpg`.
2. **Logo Mint:** imagens geradas só via **Codex CLI** (CLAUDE.md §5; ex.: retrato do Leo/logo na polo gerado/retocado por Codex, salvando em `./public/images/`, confirmar que o PNG existe). **Vídeos: tentar recortar a logo do enquadramento** (ffmpeg crop; F809D006 tem selo recortável, IMG_4993 é o mesmo clipe sem marca; polo do Leo em IMG_5014/5015/5019 → reenquadrar em rosto/ombros ou crop).
3. **Serviços (6) e regiões (6) confirmados** como em `cliente/FICHA.md`.
- O GBP "Temporarily closed" é porque o negócio está em retrabalho/rebranding (o site legado também); **não é problema**.

**Próximo passo (`/model sonnet`):** "Leia CLAUDE.md e HANDOFF.md e siga" → (opcional, antes do B1) coletar o site Mint com a senha acima (fatos, textos, foto do Leo → `_handoff/dados/mint.md`; completar FICHA) → **B1** (`docs/blocos/B1.md`; B1-mídia Haiku, B1a fundação EN, B1b header+hero) → checkpoint com o usuário. Orquestrador em Sonnet; Opus só B2 e B6.

**Decisões fixas:** cliente nos EUA → site em **inglês americano**; **canais só SMS e ligação, nunca WhatsApp**; preto `#000` + dourado `#C9AA5C`, branco predominante; fontes Playfair Display + Montserrat; rotas EN (`/services/<slug>`, `/carpet-cleaning-orlando`, `/service-areas`, `/about`, `/how-we-work`, `/contact`, `/privacy-policy`) + 301 dos slugs Mint; só fatos confirmados (`cliente/FICHA.md`); imagens geradas só via Codex CLI (CLAUDE.md §5), Magnific ignorado.

**Estrutura:** `CLAUDE.md HANDOFF.md PROGRESSO.md` · `docs/` (preferencias, referencia, revisao, copy, ambiente, plano, skill-copywriting, blocos/B0–B7) · `cliente/` (FICHA.md enxuta, MARCA.md, logos/ 2 SVG, midia/ intacta: 80 HEIC + 70 MOV) · `referencia/` (riveliny: prints 390+1440 por seção + riveliny-codigo.md; herbo: seções.md, referencias/*.png, 02-avaliacoes/ coleta) · `site/` (ex-base-site; `app/data/*` = esqueleto de 1 exemplo da PJ para regioes/servicos/avaliacoes/midia; textos-home/institucional/areas-atendidas ainda com texto PJ completo, a reescrever no B2; `public/assets/img/home/` vazio).
Arquivo morto (nada apagado): `E:\Apps\_arquivo\site-by-leo-kit\` (código Riveliny/Herbo, prints grandes, fotos Riveliny, dados PJ completos, manual PDF, logos PNG, FICHA original, HANDOFF original).

**Bloqueios reais conhecidos:** Magnific não conectado (aceitar recorte do logo Mint na polo); `git` não inicializado (B1a faz `git init`); disco E: ~12 GB livres (converter mídia direto para `site/public`).

**Sobras PT/PJ no `site/`:** textos fixos em ~25 arquivos (partials, JS, cookies, 404, formulário), `wa()`/`btn_wa()` em `app/helpers.php`, Manrope, cores azul/branco, favicons/logo PJ → tratados no B1a.
