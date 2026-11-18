# PROGRESSO (o orquestrador atualiza a cada tarefa; é o único estado necessário para retomar)

Cliente: **BY LEO** (ex-Mint Carpet & Upholstery Cleaning, Greater Orlando/FL) · Início: 18/11/2026 · Paleta: preto + dourado `#C9AA5C` (hero: B1)

## Blocos (marque `[x]` ao passar no `checar.mjs` e commitar)
- [x] **Fase 0** Reorganizar/condensar pasta (18/11/2026): `base-site`→`site`, MARCA.md, FICHA enxuta, docs p/ EN+SMS, arquivo em `E:\Apps\_arquivo\site-by-leo-kit\`, `docs/plano.md`
- [x] **B0** (coleta e FICHA fechadas 18/11/2026; falta só resposta do usuário à pergunta única) Ficha do cliente e plano — `docs/blocos/B0.md`
- [x] **B1** Fundação + hero (checkpoint aprovado 18/11: hero branca off-white, header quadrado; ver `docs/preferencias.md`) — `B1.md`
- [x] **B2** Copy (3 Opus em paralelo; aprovado por amostra 18/11, sem rodada extra) — `B2.md`
- [ ] **B3** Seções da home (B3a, B3b) — `B3.md`
- [ ] **B4** Serviços, hub e institucionais — `B4.md`
- [ ] **B5** Regiões e hub — `B5.md`
- [ ] **B6** Revisão final + correções (≤ 2 rodadas) — `B6.md`
- [ ] **B7** SEO e entrega — `B7.md`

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

## Regras novas do usuário (também copiadas para `docs/preferencias.md`)
-

## Pendências do cliente
- Ver `cliente/FICHA.md` §Pendências (senha Mint, horário, preços/garantia, anos de experiência, e-mail/domínio, nota GBP, autorização de mídia).

## Custo (anote ao fim de cada bloco: subagentes lançados, modelos, observação)
| Bloco | Agentes (modelo) | Rodadas de correção | Obs. |
|---|---|---|---|
| B2 | 3 × Opus (A ~191k, B ~216k, C ~228k tokens) | 0 | Orquestrador aprovou por amostra; php -l ok |
