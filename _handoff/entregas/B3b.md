# B3b: quem-somos, avaliações, regiões, mural, FAQ, chamada final, rodapé (18/11/2026)

Arquivos editados: `app/partials/home/{quem-somos,avaliacoes,regioes,mural-videos,faq,chamada-final}.php`, `app/data/avaliacoes.php` (itens: 20 avaliações reais em inglês), CSS `secoes/{quem-somos,avaliacoes,regioes,mural-videos,faq,chamada-final}.css`. `faq-painel.php`, `faq.js`, `fitas.js`, `footer.php` e `rodape.css` conferidos e sem necessidade de mudança (API das fitas intacta).

## O que mudou
- **Quem somos:** F22 (Leo) + F15, vazado "BY LEO", sem selo de nota; `midia` lida da copy; bug de precedência do `$selos` corrigido.
- **Avaliações:** `avaliacoes.php` agora tem 20 itens (fiéis; `trecho` com "…" para as longas). Fora: Lauren M. (cita concorrente), as 6 em espanhol, a sem texto, Paulo S. T. Filho ("Paulo" é termo proibido). Nomes "Nome I." casam com `avaliacoes_escolhidas` das regiões (17 nomes conferidos). Avatares: 8 cores distintas AA (av-2 e av-7 eram duplicatas do dourado). Sem nota/contagem. Cartões `mural` ficam só no mural (sem repetição).
- **Regiões:** foto F06 no lugar da F08, caixa 4/5 (sem corte horizontal); CTA SMS (ZIP).
- **Mural:** rótulos de `$t['rotulos']`, V01–V22 (todos), fotos aprovadas (F07, F03, F16, F14, F17, F10, F02), botão Instagram oculto com href vazio, CTA SMS visível; véu preto no lugar do navy.
- **FAQ:** faq-painel intacto; borda azul residual trocada por dourado.
- **Chamada final:** `.secao-preta`, `curvas.svg` removido, botão de ligação adicionado (SMS + call), contorno claro legível.
- **Rodapé:** já BY LEO (logo, SMS/call, regiões, toque 44px); sem alteração.

## Validação
- `checar.mjs --rotas=/ --layout --midias --proibidas=...` passou (4/4, sem console/404/alt/proibidas). Avisos de `--layout` restantes são de seções do B3a (cuidado técnico/assinatura: f14/f15/f16/f17/v08/v12), não das minhas. Mídias não usadas: apenas as proibidas (F01, F05, F08, F11, F13, F18, F19, F20).
- Prints 360/390/768/1440 olhados (`_handoff/shots/b3b/`): sem vazio, sem corte, sem rolagem lateral.
- Playwright: FAQ desktop sem salto (altura da seção constante em 4 trocas); mobile cresce como acordeão (esperado); fitas animam nos dois sentidos, sem erro de JS.

## Pendências / avisos
- `mesAno` das avaliações usa a data relativa do Google em 18/11/2026 ("3 months ago"); envelhece. Trocar por datas reais ao coletar do GBP.
- `nota`/`total` do GBP seguem vazios: `partials/regiao/avaliacoes.php` (B3c) renderiza "Rated  on Google" e tem "Ler mais" em português; precisa tratar.
- Instagram BY LEO: href vazio (botão e selos ocultos).
- A avaliação de Laura S. e Marcos L. citam "Mint"; ficam fora do mural/fita? Laura está na fita (a copy explica o nome Mint); Marcos também. Revisão do Leo desejável.
