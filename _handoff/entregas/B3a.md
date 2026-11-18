# B3a — faixa, antes/depois, cuidado técnico, grade, por-que, assinatura, galeria (18/11/2026)

Arquivos editados: `app/data/midia.php` (novo `pares`), partials `antes-e-depois`, `cuidado-tecnico`, `grade-servicos`, `por-que-a-pj`, `galeria-antes-depois`; CSS `antes-e-depois`, `cuidado-tecnico`, `grade-servicos`, `por-que-a-pj`, `galeria-antes-depois` (cores hard-coded azul -> preto/grafite). `faixa-rolante`, `impermeabilizacao` e `comparador.js` já funcionavam (tokens já em preto/dourado), sem mudança. Sem build, sem commit.
Novas imagens: `public/assets/img/pares/*.webp` (8 arquivos, recortes 4:5).

## Pares criados (origem 'cliente'; nenhuma foto "antes" aprovada existia)
- par01 sala/escritório: **F09** (foto "meio", mesmo quadro): lado sujo (direita) = antes, lado limpo (esquerda) = depois. Alinhamento por textura de carpete. É o par do comparador (`antes-e-depois.par = 'par01'`).
- par02 quarto cinza: **F02** (mesmo quadro): esquerda suja = antes, direita limpa (aparece úmida/escura, com listras) = depois.
- par03 escritório: quadros de vídeo **V13 (2,9 s) -> V14 (0,6 s)** (já SDR), mesma sala, enquadramentos diferentes (chão).
- par04 poltrona cinza: **V09 (13,3 s) -> V10 (7,6 s)**, mesma peça; enquadramentos diferentes (assento de perto x poltrona inteira). Por isso não usado no comparador, só na galeria.
- F14 (sectional meio) testado e descartado: diferença sutil demais.
- Galeria: 2 fitas, 2 pares cada (clones repetem na rolagem). Sem selo; sem nota (`nota` vazio). Legendas vêm de `pares[].legenda`.

## Outras mudanças
- `por-que-a-pj`: agora `.secao-preta` (única faixa preta do grupo), sem imagem G4; cartões com borda dourada; ícone de folha (eco, não confirmado) trocado por etiqueta de preço; botão secundário com contorno branco. Renderiza cta.
- `cuidado-tecnico`: fotos F14/F16/F15 em caixa vertical 4:5 (440 px em lg) alternando lado; fundo por pilar (branco, off-white, dourado claro); removido o bloco dourado-escuro (sem 2ª faixa escura).
- `grade-servicos`: render do `cta` (SMS + "See All Services"); cards 4:5 no mobile (acabou o aviso de mídia vertical); mapa `$trocas` impede mídia proibida (ver pendência).
- `antes-e-depois`: legenda testa `'cliente'`; recorte 50%/50%; comparador/objeção/cta já renderizavam.
- Rótulos "Before/After" e sombras em preto (antes azul-marinho).

## Validação
`checar.mjs --rotas=/ --layout --midias --proibidas=...` : 4/4 larguras sem problema, **0 avisos de layout** (antes 24); `--midias` lista só F01 F05 F08 F11 F13 F18 F19 F20 (as proibidas, justificado). Prints 390/1440 de cada seção olhados (768 só na checagem de overflow). Playwright (1440 e 390 toque): comparador arrasta (50 -> 80%) e teclado Home -> 0%; acordeão troca aria-expanded e vídeo ativo; sem rolagem lateral; sem erros de console. No 390 o acordeão altera a altura da seção em ~23 px (fundo da própria seção acompanha).

## Pendências / para o orquestrador
1. **`servicos.php`**: card mattress usa **F18** (e hero/fotos F18/F13), proibidas; cai no `$trocas` (V08). Não há mídia aprovada de colchão: corrigir no dono do arquivo (B4) ou pedir foto ao Leo.
2. **textos-home `galeria-antes-depois`** fala de "stairs... sectional cushions and dining chairs" e título "from carpet to sectionals", mas os 4 pares reais são só carpete e poltrona. Ajustar a copy (B2) ou adicionar pares.
3. `antes-e-depois.legenda` diz "A carpet Leo cleaned" (par01 é um quadro dividido, antes e depois lado a lado no mesmo carpete); considerar "Same carpet, same room: the dirty side and the cleaned side."
4. Confirmar com o Leo a ordem dos pares de vídeo (par03/par04) antes de publicar (`ordem_a_confirmar` implícito).
5. Ícone `line-red.svg` já é dourado; só o nome é legado.
