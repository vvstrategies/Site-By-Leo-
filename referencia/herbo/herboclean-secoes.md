# Herbo Clean / Eco Clean: seções e páginas para portar à PJ

Fonte: `banco de imagens/codigo-das-secoes/` (kit Next.js + CSS Modules, sem Tailwind) e site ao vivo herboclean.com.br (home, /limpeza-de-sofa-jardins, /limpeza-de-sofa-pinheiros, /servicos/higienizacao-de-sofa), lido em 2026-11-13.

Cores a trocar em todas: `#044c3a` (verde), `#a7cf21` (lima), `rgba(4,36,27,..)` (verde-fundo), `rgba(8,59,46,..)`, `#d3e3d8/#c2d4cb/#9ab5ab` (verdes claros), `#75847f/#515554/#4a5551` (cinzas esverdeados). Tokens em `00-base/ec-fundacao.css` (`--ec-verde`, `--ec-lima`, `--ec-lima-texto`...); hardcode em SectionHeader, ReviewStrip, CardGrid (véu) e ImpermeabilizacaoSection. Fonte: Plus Jakarta Sans (woff2 não veio no kit). Classes globais `ec-env` (largura máxima + margens) e `ec-etiqueta` (selo/pílula). `Revela` usa `--ec-revela-*` da fundação.

## 1. Seções 01 a 06

### 01 Antes e depois ("O que muda depois da higienização")
- Visual: grade 12 col (texto 5 + comparador 7). Selo, H2 com 2ª linha em verde, resumo, 5 bullets com ponto lima. Comparador com fio lima, punho redondo lima com setas, pílulas ANTES/DEPOIS, cantos arredondados.
- JS: `<input type=range>` transparente cobrindo tudo (step any); `oninput` escreve `--pct` no wrapper; o CSS recorta a foto "antes" pela variável. `touch-action: pan-y`. Sem estado React.
- Dependências: nenhuma (CSS + ~10 linhas de JS).
- Complexidade: BAIXA. Em PHP vira partial + 1 listener `input` vanilla. Acessibilidade (toque, teclado, leitor de tela) vem do range nativo.
- Mídia: par antes/depois da MESMA peça, mesmo ângulo/luz/enquadramento, retrato (~591x744), recorte fechado na área que mudou (assento de peça clara). Foto real de atendimento, nunca banco/IA.

### 02 Avaliações Google (duas fitas)
- Visual: cabeçalho centrado "Nota X no Google, com N avaliações" + 2 fileiras de cards (avatar, nome, estrelas, data, texto) em sentidos opostos, bordas com máscara.
- JS: nenhum. Loop CSS: grupo desenhado 2x, `translateX(-50%)`, cópia `aria-hidden`; pausa no hover; `prefers-reduced-motion` para.
- Dependências: `reviews.ts` gerado por scripts; SectionHeader.
- Complexidade: BAIXA (marquee CSS) + trabalho de coleta de dados (item 4). PHP: `data/reviews.json` + loop.
- Mídia: avatares baixados localmente (`baixar-fotos.py`); fotos de review opcionais.
- Cores: ReviewStrip (cartão, estrelas) e SectionHeader.

### 03 Grade de serviços (hub)
- Visual: 4 colunas desktop / 2 mobile; card quadrado com foto de fundo + véu verde (gradiente `#044c3a33 -> #044c3a`) + título branco embaixo.
- JS: nenhum. Card é `<a>` real, e só vira link se a rota estiver em `ROTAS_PUBLICADAS` (evita 404). Lista única `servicos.ts` alimenta menu, rodapé e grade.
- Complexidade: BAIXA. PHP: array de serviços + flag/`file_exists` de publicada.
- Mídia: 1 foto quadrada por serviço, assunto centralizado/no alto (o véu escurece a metade de baixo), sem texto na imagem.
- Cores: véu em CardGrid.module.css.

### 04 Impermeabilização
- Visual: fundo com duas cópias da foto do par em `blur(72px)`, opacidade 0.3-0.5, mais véu; comparador na coluna larga + 2 painéis de vidro (`backdrop-filter`) empilhados ("O que ela faz" verde, "Como fazer durar" branco); ressalva + botão WhatsApp.
- JS: comparador da 01 + `Revela` (IntersectionObserver; o estado "pendente" só é escrito pelo JS, então sem JS o conteúdo fica visível; escalonamento por `--ec-revela-atraso`).
- Dependências: 01, Revela, IconeWhatsapp, contato.ts, impermeabilizacaoData.ts.
- Complexidade: MÉDIA. Lógica simples, mas o visual depende de blur/backdrop-filter (custo no mobile) e de um par de fotos colorido. GSAP ScrollTrigger pode substituir o Revela.
- Mídia: par "sem proteção/com proteção" da mesma cena (copo tombado, tecido claro, líquido escuro tipo vinho), mesmo tamanho (678x829, ~4:5). A cor da foto é o que dá cor ao fundo desfocado. Se for gerado por IA, as duas saem da mesma imagem-base e nunca se legenda como serviço feito para cliente. Manter a ressalva "não deixa à prova d'água".
- Cores: hardcode em ImpermeabilizacaoSection.module.css (verdes, rgba).

### 05 Galeria antes/depois (3 fitas de dípticos)
- Visual: 3 fileiras que andam (esq/dir/esq); cartão = díptico antes|depois com fio lima, pílulas e legenda numerada. Cartão 340px + gap 24px.
- JS: nenhum (CSS). Duração calculada = nº de cartões x 364px / velocidade (23.6, 25.6, 27.6 px/s), então em PHP calcular e injetar `--duracao` inline. Só abre 3 fitas com >=6 pares de >=3 atendimentos diferentes, senão 1 fita. Pausa no hover/foco; reduced-motion vira scroll manual.
- Complexidade: BAIXA/MÉDIA. CSS simples; o esforço é curar e exportar fotos (400x533, JPEG q82, `loading=lazy`).
- Mídia: pares reais 3:4, mesma peça reconhecível, sem rosto/telefone/marca d'água, `object-position: center 38%`. Campo `estado: verificado` controla o que é publicado.

### 06 Mural de vídeos ("Nas redes")
- Visual: fundo verde-escuro com halo; 2 fitas alternadas misturando reel (150px), foto (300px) e avaliação (340px), altura fixa 260px; botão com @ do Instagram.
- JS: `LazyVideo` com IntersectionObserver (toca ao entrar, pausa ao sair; `muted loop playsinline preload=none` + poster); `LazyImage` com fade-in. Distribuição entre as fitas equilibrada por tipo (`faixasDoMural`), a refazer em PHP. Mínimo 12 itens (cada fita precisa ser mais larga que a tela, senão abre buraco na emenda).
- Complexidade: MÉDIA (vídeo, peso, poster, lazy). Depende de reels próprios: originais sem marca d'água, 9:16, <2 MB (`ffmpeg -vf scale=720:-2 -crf 28 -an`), poster .jpg. Não raspar do Instagram.
- Cores: fundo escuro e rgba em RedesSociaisSection.module.css.

## 2. Página por serviço

Herbo Clean, rotas (10 páginas + 2 hubs): /servicos/higienizacao-de-sofa, higienizacao-de-colchao, impermeabilizacao-de-estofados, limpeza-de-tapetes, limpeza-de-carpetes, limpeza-de-couro, limpeza-de-cortinas-e-persianas, higienizacao-automotiva, limpeza-de-piso-vinilico, manutencao-preventiva-de-estofados. Hubs: /servicos-de-higienizacao-e-impermeabilizacao (residencial) e /limpeza-comercial-e-corporativa. Catálogo na home: 134 serviços em 12 categorias (sem URL própria).

Regras do `PAGINA-POR-SERVICO.md`:
- Cada card da grade = uma página (SEO, anúncio e dúvidas próprias). Lista única de serviços.
- Um H1 que diz o serviço (+cidade); title ~60 caracteres; description ~155; canonical próprio.
- Sem rota dinâmica `[slug]` com template único: o dono reprovou 4 páginas iguais ("ctrl+c ctrl+v"). Cada página tem seção-assinatura e ordem próprias (sofá: tabela de tecidos; colchão: linha do tempo da secagem; impermeabilização: comparador; carpete: atendimento fora do expediente; automotivo: mapa do carro).
- Não inventar preço, prazo, garantia, certificação ou percentual sem confirmação por escrito do dono.
- Ingredientes (ordem livre): hero (H1 + frase + WhatsApp) / o que resolve / materiais / como funciona / antes-depois real / avaliações filtradas / por que profissional / relacionados / onde atende / FAQ 5-8 com FAQPage / CTA final.
- Schema: `Service` (provider = `@id` do LocalBusiness da home) + `FAQPage`.

Ao vivo (/servicos/higienizacao-de-sofa, ~1580 palavras): hero; avaliações; assinatura "As seis partes de um sofá e o que sai de cada uma" (assentos, encostos, braços, costuras e vivos, base/pés/vão, verso); "Que sofá e que tecido este serviço atende" (tipos, tecidos, retrátil/reclinável); impermeabilização depois da higienização; "Como funciona o serviço feito no seu endereço"; FAQ (6 perguntas); "Outros serviços"; CTA. JSON-LD em @graph: LocalBusiness (aggregateRating 5,0 / 55, openingHours 7h-22h todos os dias, areaServed com lista de bairros e url das regiões), Service, BreadcrumbList, FAQPage. Title "Higienização de sofá em São Paulo a domicílio | Herboclean (telefone)".

## 3. Página por região (modelo: /limpeza-de-sofa-jardins, ~1150 palavras)

URLs planas `/limpeza-de-sofa-{regiao}`; existem jardins, pinheiros, brooklin, itaim-bibi, moema, vila-olimpia, mais o hub /areas-atendidas-pela-herbo-clean.

Ordem dos blocos:
1. Header: skip link, nav, CTA WhatsApp com mensagem pré-preenchida citando a região.
2. Hero: kicker com sub-bairros ("Jardim América, Europa, Paulista e Paulistano"); H1 "Limpeza de sofá em São Paulo, nos Jardins"; lead ~30 palavras com fato local; 3 bullets (casa e apartamento / 7h às 22h todos os dias / produto biodegradável); 2 CTAs (WhatsApp, Ver os serviços); foto própria da região.
3. Breadcrumb: Início / Áreas atendidas / Jardins.
4. Assinatura (~260 palavras): H2 "Antes de tudo, qual Jardins é o seu" + 6 cards H3 de ~30 palavras (4 "É Jardins"; 2 "Não é Jardins": Jardim São Paulo da Zona Norte e Jardim Paulista de outra cidade). Resolve intenção de busca ambígua.
5. Contexto do imóvel (~230 palavras): H2 "A peça está no térreo, com a porta do jardim ao lado"; imagem com alt descritivo; 3 parágrafos com fatos locais (tombamento de 1986 / Condephaat, decreto 3.227 de 1929, casas com jardim e sem elevador de serviço, Alameda Gabriel Monteiro da Silva, Rua Oscar Freire, tecidos vindos de lojas de decoração) e link interno contextual (limpeza de couro).
6. FAQ (~210 palavras): H2 + 5 H3 com respostas curtas e específicas do bairro (quais bairros; casa x elevador; tecido delicado/teste de cor; restauro (não faz); sala para o jardim + cachorro).
7. Serviços ("O que a Herboclean faz nesses endereços"): 4 cards curtos com link para /servicos/... (sofá, tapetes, couro, cortinas) + link para áreas atendidas.
8. Avaliações ("O que dizem sobre o cuidado"): nota 5,0, 55 avaliações, 3 reviews.
9. CTA final: H2 "Peça o orçamento da limpeza do seu sofá nos Jardins" + WhatsApp.
10. Footer (Empresa / Recursos / Contato), disclaimer de secagem e resultados, "São Paulo e Grande São Paulo".

Schema: LocalBusiness (mesmo `@id` global em todas as páginas, areaServed listando as regiões com url) + Service específico da região (areaServed = Place da região + bairros + São Paulo; provider por `@id`) + BreadcrumbList + FAQPage com as mesmas perguntas visíveis. Title "Limpeza de sofá nos Jardins, São Paulo | Marca (telefone)"; description cita os sub-bairros.

Anti-duplicação (confirmado comparando Jardins x Pinheiros): cada região tem H1, title, kicker, seção-assinatura, H2 de contexto e perguntas de FAQ próprios, e o ângulo muda conforme o perfil local. Jardins = qual "Jardim" é o seu + casa térrea com jardim. Pinheiros = "quem senta ali" (residência + escritório, cadeira de escritório, janela fora do expediente, apartamento que também é escritório, Vila Madalena/Sumarezinho, andar inteiro com link para limpeza comercial), ~1035 palavras. Só o esqueleto (hero, serviços, avaliações, CTA, rodapé) é comum.

Links internos: região -> 4 serviços, -> áreas atendidas, -> páginas temáticas (couro, limpeza comercial); regiões no menu/rodapé da home e no `areaServed` do LocalBusiness; serviço -> "Outros serviços". A página de região NÃO usa comparador, galeria nem grade pesada: é texto local forte + FAQ + 4 cards.

Sugestão de assinatura por região para a PJ (só fatos verificáveis; sem preço/prazo/% sem confirmação do dono):
- Alphaville / Granja Viana / Barueri: condomínios, casas grandes, portaria e agendamento de prestador, couro, tapetes, área gourmet.
- Vila Leopoldina / Pinheiros: apartamentos e escritórios, horário fora do expediente, elevador de serviço/reserva.
- Presidente Altino / Osasco e demais da zona oeste: rotina de apartamento e comércio, atendimento por bairro.

## 4. Coleta das avaliações do Google (02)

Fluxo do `COMO-COLETAR.md`:
1. Google Maps (google.com/maps, não o painel da Pesquisa) > aba Avaliações > colar `coletar-reviews.js` no console. O script acha o painel rolável (`div.m6QErb.DxyBCb` / `div[role=feed]`), rola até 4 ciclos sem novas avaliações (900 ms), clica em todos os "Mais" (`button.w8nwRe`), lê por seletores de classe (`div.jftiEf[data-review-id]`, `.d4r55` nome, `img.NBa7we` avatar, `.rsqaWe` data, `span.wiI7pd` texto, `button.Tya61d` fotos, `div.fontDisplayLarge` nota) e copia JSON {capturedAt, aggregate{rating,count}, reviews[]} via `copy()`.
2. `python3 baixar-fotos.py reviews-raw.json` baixa avatares/fotos para `public/reviews/`.
3. `python3 build-reviews.py` gera `reviews.ts`: remove "Novo"/chip de preço/contador de curtidas sem reescrever o texto, troca "há 2 meses" por mês/ano, marca as 25 mais longas como `featured`, gera iniciais.
Alternativa: Claude for Chrome roda o script com `javascript_tool` em uma chamada (sem prints).

Dá para coletar as da PJ? Sim, em tese. O `Link.txt` é o place do Google Maps "PJ Higienização - Limpeza e Impermeabilização de Estofados" e já tem `!9m1!1b1` (abre na aba de avaliações). Exige:
- Navegador real abrindo essa URL (Chrome do João ou extensão Claude for Chrome); WebFetch/curl não executam o JS do Maps.
- Colar o script ou chamar `javascript_tool`; provavelmente ajustar seletores (o Google muda as classes), testando primeiro com 1 avaliação.
- Adaptar os scripts Python (caminhos) e gerar `reviews.json`/`reviews.php` em vez de `.ts`.
- Atenção: o script usa `count` = avaliações carregadas, não o total do Google; conferir nota e total reais no perfil. Não reescrever texto nem nomes.
- Alternativa sem raspagem: Google Business Profile API ou o conector Windsor `google_my_business`, se a conta estiver conectada.
- Em aberto: quantas avaliações a PJ tem. Com poucas (<8-10), a fita dupla fica vazia; usar fita única ou cartões fixos.

## 5. Recomendação para a PJ

- Home: 03 (grade de serviços, 1 card por página), 02 (avaliações, se houver >=8-10 reais), 01 (antes/depois com comparador, precisa do par real), 05 (galeria, a prova de trabalho mais barata de portar; ~12+ pares reais), 04 (se a PJ vende impermeabilização e houver par bom), 06 (só com reels próprios sem marca d'água).
- Página de serviço: 01 com foto do serviço, 04 só na página de impermeabilização, 02 filtrada por serviço, 03 como "outros serviços", FAQ + Service/FAQPage; uma seção-assinatura por serviço.
- Página de região: NÃO levar as seções visuais pesadas. Texto local único + FAQ + 4 cards de serviço + 3 reviews + CTA; no máximo um comparador ou uma fita pequena da 05 como prova. A diferenciação vem do texto, não do layout.
- Prioridade custo/benefício: 03 > 02 > 01 > 05 > 04 > 06.
- Mídia a pedir ao dono: pares antes/depois no mesmo ângulo por tipo de peça (sofá claro, colchão, tapete, cadeira, couro); par com e sem proteção; reels originais.
- SEO: LocalBusiness com `@id` único e areaServed ligando as regiões; Service por página; sitemap com todas as regiões; página "áreas atendidas" como hub; não prometer certificado/percentual/prazo sem confirmação.
