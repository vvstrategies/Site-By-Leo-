# Preferências do usuário (calibradas na PJ Higienização; BY LEO = preto `#000` + dourado `#C9AA5C`, inglês, SMS)

Estas são as preferências já descobertas à custa de muito retrabalho. Trate como requisitos. Se o usuário corrigir algo novo, **acrescente aqui** (e, se der para medir, vire regra no `tools/checar.mjs`).

## O que ele quer
- **Fidelidade à Riveliny:** mesma estrutura, mesmas animações, mesmos elementos gráficos, mesmo posicionamento de texto, mesmo acabamento. Mobile "muito inspirado no mobile da Riveliny" (centralização, espaçamentos, detalhes). Ver `docs/referencia.md`.
- **Identidade do cliente por cima:** o site é **predominantemente branco**; na BY LEO o **preto** é a cor forte, só em **blocos pontuais** (no máximo uma faixa por grupo de seções); off-white/areia de apoio; o **dourado** só em **detalhes** (filete curto acima dos títulos, foco, selo). Na PJ, a primeira tentativa deixou metade da home escura por trocar o vermelho da Riveliny 1:1 pelo navy: **evite** (na BY LEO: não deixe metade da home preta); fundos grandes vão para branco ou off-white.
- **Hero:** ele escolheu a versão de **fundo branco** (header com texto escuro, logo colorida). Apresente 2 variantes no checkpoint do B1 (branca e escura) e deixe ele escolher.
- **Seções extras da Herbo Clean** (adaptadas ao layout Riveliny, cor da Herbo trocada pela do cliente): antes e depois (comparador logo abaixo da faixa rolante), avaliações do Google em fita, grade de serviços, impermeabilização/seção-assinatura em acordeão com vídeos, galeria antes/depois (logo abaixo das avaliações), mural de vídeos.
- **Páginas por serviço** (cada uma com sua seção-assinatura, vídeo vertical no hero) e **por região** (estilo `herboclean.com.br/limpeza-de-sofa-jardins`), texto caprichado e SEO. Institucionais (rotas EN): `/services`, `/service-areas`, `/about`, `/how-we-work`, `/contact`, `/privacy-policy`, 404.
- **Usar todas as mídias do cliente** (fotos e vídeos principais). Banco de imagens de terceiros só quando fizer sentido; nunca fotos/rostos de avaliações de terceiros.
- **Robustez:** se o JS falhar o conteúdo aparece; respeitar `prefers-reduced-motion`.

## O que ele NÃO gosta (já aconteceu, não repita)
1. **Copy simplista, descritiva e curta** ("esta seção é sobre…", "arraste para comparar"). Quer persuasão, objeções respondidas, SEO. Ver `docs/copy.md`.
2. **Espaços em branco no layout:** coluna que termina muito antes da vizinha, vazio ao lado de vídeo, cartões de alturas diferentes, bloco curto "solto". Seção "jogada".
3. **Mídia vertical forçada em caixa horizontal** (técnico cortado, ampliado, borrado). Ou caixa vertical, ou outra mídia, ou `object-position` conferido no print.
4. **Fundo de imagem borrado/ampliado.** Prefira sólido/gradiente sutil ou imagem nítida.
5. **Seção que "salta"** ao abrir dropdown/FAQ (a seção inteira cresce, o fundo não acompanha). Use o componente `faq-painel` + `faq.js` do `site`.
6. **Avatar de avaliação todo da mesma cor.** Paleta de 6–8 cores harmônicas, por nome, contraste AA com texto branco.
7. **Selo/rótulo "Imagem ilustrativa" sobre foto.** No máximo nota discreta no rodapé da seção.
8. **Ter de mandar print por print** para o agente corrigir: o sistema precisa **olhar sozinho** (prints + `checar.mjs`) antes de entregar.
9. Faixa de toque < 44px no mobile (rodapé, ícones sociais).

## Imagens geradas (Codex CLI, ver CLAUDE.md §5), quando faltar foto boa
- **Sem pessoas.** Prompt **em inglês**, bem explicativo. **O mais real possível: parecer foto de celular**, nada de estúdio/stock.
- Salvar em `site/public/assets/img/by-leo/gerada/` (WebP + `-sm`), registrar em `app/data/midia.php` com `origem => 'gerada-ia'`, alt neutro. Nunca como trabalho real do cliente.

## Como ele critica (para antecipar)
Olha o print final e reage ao que "está jogado", "tem buraco", "ficou azul demais", "não seguiu a referência". Critica **layout e persuasão**, raramente código. Se três seções repetem o mesmo problema, é sinal de que faltou olhar a referência ou rodar `checar.mjs --layout`.

## Decisões do checkpoint B1 (18/11/2026)
- **Hero branca aprovada**, fundo off-white `#FAF9F6`. Cabeçalho **quadrado** (raio 12 barra / 6 CTAs), 2 estados: solto no topo → recolhe em barra de vidro escuro no 1º scroll (estilo qoves.com), logo à esquerda com o mesmo respiro (8px) do CTA à direita.
- **Seções/páginas alternadas usam fundo PRETO** como a variante escura do hero (gradiente suave preto→marrom quase preto + realce dourado muito leve, grão anti-banding; CSS em `hero.css` `.home-hero--escuro`, reaproveitar).
- Hero: H1 em 3 linhas, parágrafo ≤ 4 linhas, sem repetir a região (já está no kicker). Fade branco das fotos termina rente à base da tela, sem borda dura.
- Remover do site sobras Riveliny (ícone de olho/curvas/lentes). Sem botão de "leitura ampliada".
- Fotos aprovadas pelo usuário: F02, F03, F04, F06, F07, F09, F10, F12, F14, F15, F16, F17, F21 + retrato do Leo (F22). **Não aprovadas** (não usar): F01, F05, F08, F11, F13, F18, F19, F20.
- Retrato do Leo: foto real com a logo Mint trocada pela logo BY LEO (composição, não gerada).

## Ajustes pós-entrega (19/11/2026) — regras novas
- **Kicker nunca em pílula:** sempre filete dourado curto + caixa-alta dourada.
- **Nada de "real jobs", "real customers", "real reviews", "nothing staged":** soa suspeito. Prova vem da própria mídia, sem anunciar que é real.
- **Sem nenhum aviso de "imagem ilustrativa/gerada"** no site (nem legenda, nem asterisco, nem nota de rodapé): decisão do João em 19/11/2026. Imagem gerada continua sem pessoas, com cara de foto de celular e alt neutro.
- **Seções escuras com vida:** fundo preto com orbe/gradiente dourado se movendo devagar (referência mhmoraesoficial.com.br). Título dourado, texto branco.
- **Blocos imagem/texto no estilo Riveliny:** foto ocupando meia tela, encostada na borda, sem raio nem sombra; lados alternados; pode haver uma metade preta.
- **Cards com foto que se funde no escuro** (título + texto + 2 tags, sem CTA dentro). Card do Leo com balão de SMS animado (estilo do balão da contato da Riveliny).
- **Copy da seção Why BY LEO escrita pelo João em 1ª pessoa do Leo** — não reescrever.
- **Antes/depois tem de estar na mesma perspectiva** (girar/recortar o "antes" se preciso).
- **Seções de prova (mural) podem ser só título em 2 linhas** (2ª mais clara), sem texto nem CTA, mais baixas.
- **Nada de CTA solto com vazio grande embaixo de seção:** o botão entra na seção e aparece por último.
- **FAQ no estilo Herbo:** abas por assunto, hairlines, +/−.
- **Balão flutuante "Text Leo"** no canto inferior direito a partir de Meet Leo.
