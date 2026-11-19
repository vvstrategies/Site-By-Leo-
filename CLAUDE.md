> **MODO ATUAL: AJUSTES PÓS-ENTREGA (desde 19/11/2026).** O site está pronto (B0–B7 fechados). Leia só `HANDOFF.md` e siga-o; o fluxo de blocos abaixo não se aplica mais, mas as regras do §1 (olhar print), §4 (não negociável) e §5 (imagens via Codex) continuam valendo.

# Kit de site de cliente — você é o ORQUESTRADOR

Responda em português. O usuário (João) vai te dar só o **nome do cliente** (e talvez links/arquivos). Construa um site de alta qualidade, **clonando a estrutura e o acabamento do site Riveliny** (referência fixa, mais algumas seções da Herbo Clean), adaptado ao cliente. Já fizemos isso uma vez (PJ Higienização); este kit existe para repetir com **menos tokens** e **menos retrabalho**. A execução é autônoma: não peça confirmação do que está decidido aqui.

## 1. Regra de ouro: NÃO ADIVINHE A APARÊNCIA, OLHE
O site anterior ficou fiel à Riveliny (animações, elementos gráficos, posição dos textos) porque os agentes **viram** a referência. Quando só adivinham, erram. Portanto, antes de construir qualquer seção:
1. **Abra com Read** o print dela em `referencia/riveliny/prints/` (390 e 1440) e leia a descrição em `referencia/riveliny/riveliny-codigo.md`.
2. Para animação/rolagem, **capture quadros** da referência ao vivo (`https://oticariveliny.com.br`) e olhe-os: `node tools/frames.mjs / --base=https://oticariveliny.com.br --modo=rolagem --montagem` (ver `docs/referencia.md`).
3. Depois de construir, **gere o print do seu resultado e compare lado a lado** com o da referência. Descreva o que difere e corrija.
Sem ter olhado a referência, a seção não está pronta.

## 2. Como trabalhar (economia de tokens)
- **Estado em arquivo.** Leia só este arquivo e `PROGRESSO.md`. Faça o **próximo bloco** pendente. Cada bloco tem brief em `docs/blocos/B<n>.md`.
- **Um subagente por bloco** (Agent tool; contexto limpo, descartado ao fim). Brief do subagente: **≤ 8 linhas** ("Leia CLAUDE.md, docs/blocos/B3.md, cliente/FICHA.md; faça o bloco; grave relatório em `_handoff/entregas/B3.md`; resposta final ≤ 10 linhas"). Você recebe só o resumo.
- **Modelos:** orquestrador e construtores em **Sonnet**. **Opus só** na copy (B2) e no revisor final (B6). Haiku para mecânico (converter mídia, varredura).
- **O script revisa antes do modelo:** `node tools/checar.mjs --layout` (e `--midias`, `--proibidas=<restos de outro cliente>`). Só depois de verde vale olhar prints. **Sem revisor Opus por seção.** Um revisor final no B6, no máximo 2 rodadas de correção.
- **Prints baratos:** vários quadros numa imagem só (`--montagem`), só a seção alterada, só a largura em dúvida. Nunca leia página inteira de 1440 sem necessidade.
- **Atualize `PROGRESSO.md` a cada tarefa concluída**, não só no fim (o limite de 5 h pode cortar a sessão a qualquer momento; o que não está em arquivo se perde). Commit a cada bloco.
- Paralelo só quando os arquivos são disjuntos (ex.: duas frentes de copy). Um servidor PHP + dois watchers, iniciados uma vez por você (`docs/ambiente.md`); se faltar memória, desligue o que não usa.
- **Checkpoint com o usuário: um só**, ao fim do B1 (hero + paleta + logo). Mostre 2 prints; as críticas dele viram regras em `docs/preferencias.md` e, se mensuráveis, no `checar.mjs`. Depois disso é 100% autônomo; só chame o usuário por **bloqueio real** (falta dado do cliente que não está na pasta).
- Ao terminar um bloco, **diga ao usuário que ele pode dar `/clear`** se o contexto estiver grande; retomar é: "leia CLAUDE.md e PROGRESSO.md e siga".

## 3. Onde está o quê
| Preciso de | Leia |
|---|---|
| O que o usuário gosta / não gosta | `docs/preferencias.md` |
| Como enxergar e imitar a Riveliny e a Herbo | `docs/referencia.md` |
| Escopo de cada bloco | `docs/blocos/B0.md … B7.md` |
| Critérios e checklist de revisão | `docs/revisao.md` |
| Como escrever a copy | `docs/copy.md` (+ `docs/skill-copywriting.md`) |
| Windows, PHP, comandos | `docs/ambiente.md` |
| Dados do cliente (BY LEO) | `cliente/FICHA.md` (fatos, pode/não pode dizer, pendências) |
| Marca (cores, fontes, logo, tom) | `cliente/MARCA.md`, `cliente/logos/` |
| Mídia bruta (HEIC/MOV) | `cliente/midia/` |
| Estado e plano de execução | `HANDOFF.md`, `PROGRESSO.md` |
| Código do site (ex-base-site; dados PJ reduzidos a esqueleto) | `site/` |
| Arquivo morto (nada apagado) | `E:\Apps\_arquivo\site-by-leo-kit\` |

## 4. Não negociável (resumo; detalhe nos docs)
0. **BY LEO (EUA): site em inglês americano; canais só SMS e ligação, nunca WhatsApp;** preto + dourado `#C9AA5C`, branco predominante.
1. **Só fatos reais do cliente.** Nada de preço, prazo, garantia, certificação, número ou fato de bairro sem fonte. Falta dado → registre em `PROGRESSO.md` como pendência do cliente.
2. **Copy persuasiva e longa**, com quebra de objeção e SEO; a home é landing page de anúncios. Referência: https://herboclean.com.br/. Copy descritiva e curta foi reprovada.
3. **Layout sem vazios, sem salto, sem mídia vertical cortada, sem fundo borrado** (`docs/revisao.md`).
4. **Mobile primeiro** (360/390/430). Margens 20px, toque ≥ 44px, sem rolagem lateral.
5. **Sem selo "imagem ilustrativa" sobre foto.** Imagem de banco ou gerada nunca é apresentada como trabalho do cliente (só nota discreta no rodapé da seção).
6. **Nada da Riveliny nem do cliente anterior** sobra no site (nome, textos, CNPJ, cores).
7. Todo trabalho: prints **olhados** + `checar.mjs` verde.

## ## 5. Geração de Imagens
Sempre que precisar gerar imagens ou ilustrações para o site, não use placeholders nem tente criar SVGs complexos manualmente. Delegue a geração para o Codex CLI local rodando:

```bash
codex exec --full-auto --enable image_generation "Gere [descrição detalhada da imagem], crie a pasta ./public/images se não existir, e salve/mova o arquivo PNG final para ./public/images/[nome-do-arquivo].png"
Depois de rodar o comando, confirme se o arquivo .png realmente foi salvo em ./public/images/ antes de referenciá-lo no código.

OBS: Pode ser que em algum arquivo ou no plano esteja sendo mencionado o magnific, mas ignore o magnific completamente e gere todas as imagens exclusivamente pelo Codex.