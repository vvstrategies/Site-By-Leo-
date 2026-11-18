# B6 passo 4: checagem interativa (Playwright, 390 toque / 1440)

Scripts descartáveis em `_handoff/b6-*.mjs`. Rotas: 19 do sitemap + 404. Prints em `_handoff/shots/b6-*.png`.

| Teste | Resultado |
|---|---|
| Erros de console / pageerror, todas as rotas, 390 e 1440 | ok (0) |
| Respostas HTTP >= 400 (mídia, JS, CSS) | ok (0) |
| Rolagem lateral, todas as rotas | ok |
| WhatsApp (wa.me) no site | ok (nenhum) |
| Links `tel:`/`sms:` (114 únicos) | ok: todos `+14074738876`; 59 corpos de SMS distintos, todos em inglês, "Hi Leo!..." |
| 404 | ok: status 404, página do site com header/rodapé |
| Header ao rolar (`is-scrolled`) | ok: liga em 600px e desliga no topo; altura 74 -> 65 (pílula compacta, comportamento desenhado), sem salto de conteúdo |
| Menu tela cheia (390): abre, botão fecha, Esc fecha, item navega | ok (390x844 cobre a tela; `aria-expanded`/`aria-hidden` corretos) |
| Menu: foco ao abrir / ao fechar | corrigido: o foco ficava no botão e, após Esc, ia para BODY. Agora o 1º link recebe foco (após o gsap liberar a visibilidade) e o foco volta ao botão ao fechar; Esc só age com menu aberto (`app.js`) |
| Menu: botão "Call (407)..." | corrigido: texto cinza escuro sobre cinza (ilegível). Agora contorno claro e texto branco (`components.css`, `.mobile-menu .btn--secundario`). Conferido no print |
| Comparador antes/depois (home) | ok: arrasto com mouse (1440) e pelo `input range` (390), teclado com setas; página não rola durante o arrasto. Obs.: `servico/bloco-comparador.php` não é incluído em nenhuma página (órfão, inofensivo) |
| FAQ desktop (painel fixo) home, serviço, região | ok: altura da seção não varia (var=0) ao abrir 4 itens |
| FAQ mobile (acordeão) | ok funcional (aria-expanded certo, abre/fecha um por vez); a seção cresce/diminui 25-266px ao trocar de item, o que é inerente ao acordeão (o brief só exige sem salto no desktop) |
| Fitas (6 na home) | ok: andam em 390 e 1440; pausam no hover (1440). As 2 fitas da galeria antes/depois em >=1024 são grade estática por decisão do B6 (animation:none) |
| Vídeos (65 nas rotas) | ok: todos `muted` + `playsinline`, sem erro de mídia, sem 404, com poster; os visíveis tocam (8/12 em 390 e 13/17 em 1440; os "não" são slides ocultos do carrossel hero/impermeabilização, `visibility:hidden`, esperado) |
| Formulário /contact, inválido (vazio e campos ruins) | ok: PRG, aviso geral + erro por campo em inglês, valores preservados (print conferido) |
| Formulário, válido | ok em 390 ("Message sent!"); em 1440 bloqueado pelo rate limit (esperado, mesma IP). Mensagem de teste removida de `storage/contato` |

Verificação depois das correções: `php -l` ok; `checar.mjs --paralelo=1` PASSOU 80/80 (20 rotas x 4 larguras).

Arquivos editados: `site/assets/src/js/app.js`, `site/assets/src/css/components.css`.
Pendência sem correção: nenhuma.
