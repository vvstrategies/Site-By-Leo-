# Seção de avaliações: como coletar e como montar

![referência](../referencias/02-avaliacoes.png)

## Resposta curta

**Não use print.** Use o `coletar-reviews.js` no console do navegador. Ele lê o
HTML do Google Maps e devolve um JSON com todas as avaliações, numa tacada só.

| Jeito | Tempo | Custo em token | Quando usar |
| --- | --- | --- | --- |
| **Você cola o script no console** | 2 min | **zero** | Sempre que der. É o padrão |
| Claude for Chrome roda o script (`javascript_tool`, 1 chamada) | 2 min | baixo | Quando não quiser abrir o DevTools |
| Claude for Chrome lendo a tela / tirando print | 20+ min | **alto**, cada print custa milhares de tokens | Nunca. Só se o Google bloquear o script |

No projeto Eco Clean as avaliações saíram exatamente assim: uma leitura do HTML
da página, guardada em JSON, e o `build-reviews.py` transformou isso no
`reviews.ts`. O `build-reviews.py` desta pasta é o mesmo script, só com os caminhos
ajustados.

## Passo a passo

```bash
# 1. No Google Maps, aba "Avaliações", cole coletar-reviews.js no console.
#    O JSON vai para a área de transferência. Salve como reviews-raw.json.

# 2. Baixa avatares e fotos para public/reviews/ e gera reviews-local.json
python3 baixar-fotos.py reviews-raw.json

# 3. Gera o reviews.ts que a seção lê
python3 build-reviews.py
```

Se pedir pelo Claude for Chrome, a frase é:

> Abra o Google Maps da empresa X na aba Avaliações e rode o arquivo
> `coletar-reviews.js` com o javascript_tool, numa chamada só. Não tire print.

## O que o `build-reviews.py` faz por você

- **Não reescreve o texto do cliente.** Só tira o "lixo" que o Google mistura no
  texto: o selo "Novo", o chip "Ótimo preço | R$ 200–300" e o contador "❤️1".
- Troca "há 2 meses" por "setembro de 2026". O relativo envelhece e passa a mentir.
- Marca as 25 avaliações mais longas como `featured`. Elas são as que a fita da
  home mostra, porque texto longo é o que tem detalhe.
- Gera as iniciais para quem não tem foto de perfil.

## Como a seção funciona (`AvaliacoesSection.tsx`)

- Duas fileiras que andam em sentidos opostos (`data-direction`).
- O loop infinito é **só CSS**. Cada fileira desenha os cards duas vezes e anda
  exatamente `-50%`, então a emenda cai num quadro idêntico e não dá salto.
- A cópia leva `aria-hidden`, para o leitor de tela ler cada avaliação uma vez só.
- Passar o mouse pausa a fita, e `prefers-reduced-motion` para a animação.
- O título usa os números reais: `Nota {rating} no Google, com {count} avaliações`.
  **Nunca escreva esses números à mão.**

Arquivos: `AvaliacoesSection.tsx`, `AvaliacoesSection.module.css`,
`ReviewStrip.module.css` (card, estrelas, animação) e
`../00-base/SectionHeader.module.css` (selo, título e subtítulo).
