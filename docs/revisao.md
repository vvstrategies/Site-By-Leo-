# Revisão: critérios e checklist

## Ordem de verificação (barato → caro)
1. **Script:** `node tools/checar.mjs [--rotas=...] --layout [--midias] --proibidas=<termos>` (sem rolagem lateral em 360/390/768/1440, sem erro de console, sem 404 de mídia, `alt` em toda `img`, sem termos proibidos, 404 correto; `--layout` lista **avisos** de vazio e de mídia vertical recortada).
2. **Prints olhados** (não basta gerar): `node tools/shot.mjs <rota> --secao=<seletor> --larguras=390,768,1440 --sem-header`. Compare com a referência (`docs/referencia.md`). Para muitas larguras/seções, junte numa montagem.
3. **Interação** com Playwright rápido (acordeão, FAQ, comparador, fitas, menu) em desktop e em 390 com toque.
4. **Revisor humano-modelo só no B6**, depois que 1–3 estão verdes.

## Critérios de layout (o usuário reprovou tudo isto antes)
1. **Nada de vazio grande**, em 360/390/430/768/1024/1440: nenhuma coluna termina muito antes da vizinha deixando buraco; nenhum cartão mais baixo que o da mesma linha; nenhum bloco curto "solto" com meia tela vazia ao lado. Soluções: `align-items: stretch`, mídia com `height:100%` + `object-fit`, mover conteúdo para a coluna curta, 1 coluna + faixa, `sticky` na mídia, mesmo nº de itens por coluna, vídeo maior, lista alinhada à altura do vídeo.
2. **Mídia vertical bem tratada:** caixa vertical, ou outra mídia, ou `object-position` conferido no print. Nunca técnico/rosto cortado, nem ampliação borrada. Vídeo 576p não esticado em moldura larga.
3. **Fundos nítidos:** nada de imagem borrada/pixelada ampliada. Sólido/gradiente sutil ou imagem boa.
4. **Interações sem salto:** abrir acordeão/FAQ não pode empurrar o fundo nem quebrar a seção (use `faq-painel`).
5. **Sem selos** "imagem ilustrativa" sobre foto.
6. **Cor:** branco predominante; escuro só pontual; destaque só em detalhe. Avatares de avaliação com cores diferentes.
Aviso do `--layout` ≠ erro: olhe o print; se for intencional (ex.: miniatura em cartão), justifique em uma linha no relatório.

## Checklist (ordem de prioridade)
1. **Mobile (360/390/430):** nada cortado, sem rolagem lateral, centralização como a Riveliny, margens 20px, `section-y`, toque ≥ 44px (inclui rodapé e ícones sociais).
2. **Fidelidade à Riveliny:** estrutura, proporções, raios, tipografia, animações `data-reveal`, header em pílula.
3. **Identidade do cliente** (paleta, logo) e nada da Riveliny/cliente anterior.
4. **Mídia:** nitidez, recorte sem cortar assunto, `loading="lazy"` abaixo da dobra, vídeos mudos com poster, `-sm`, fitas montadas só perto da tela (zero requisição pesada na abertura), **todas** as mídias principais usadas (`--midias` zerado).
5. **Conteúdo:** só fatos reais, português correto, persuasão (comparar com a Herbo), CTA com mensagem de SMS própria por seção, texto em inglês americano sem sobra de português, nenhum WhatsApp, sem "não é X, é Y".
6. **Acessibilidade:** `alt`, contraste AA, foco visível, `prefers-reduced-motion`, teclado.
7. **SEO básico:** title/description únicos, H1 único, JSON-LD, sitemap, canonical.

## Relatório do construtor / parecer do revisor (curtos)
Construtor: arquivos editados, mídias usadas, o que conferiu em cada largura, avisos justificados, pendências. Revisor: `APROVADO` ou `REPROVADO` + correções (bloqueia/deveria/detalhe, rota, largura, arquivo), ≤ 15 linhas. Detalhe não reprova sozinho.
