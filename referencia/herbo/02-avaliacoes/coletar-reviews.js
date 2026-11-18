/*
 * COLETA DAS AVALIAÇÕES DO GOOGLE, DIRETO NO CONSOLE DO NAVEGADOR
 * ===============================================================
 *
 * É o caminho mais rápido e mais barato. Não usa print nem IA para ler a tela:
 * o script lê o HTML da página do Google Maps e devolve um JSON pronto.
 *
 * COMO USAR (2 minutos):
 *   1. Abra o perfil da empresa no Google Maps (google.com/maps, não o painel
 *      da Pesquisa).
 *   2. Clique na aba "Avaliações". Se quiser, ordene por "Mais recentes".
 *   3. Abra o DevTools (Cmd+Option+J no Mac), cole este arquivo inteiro no
 *      Console e aperte Enter.
 *   4. O script rola a lista até o fim, abre todos os "Mais", lê as avaliações e
 *      COPIA O JSON para a área de transferência.
 *   5. Cole o JSON num arquivo `reviews-raw.json` e rode:
 *        python3 baixar-fotos.py reviews-raw.json
 *        python3 build-reviews.py
 *
 * COM O CLAUDE FOR CHROME: peça para ele rodar ESTE script com a ferramenta
 * `javascript_tool` numa chamada só. Não peça para ele "ler as avaliações" nem
 * tirar print: cada print custa milhares de tokens, e com 50 avaliações ou mais
 * isso vira dezenas de prints. Uma chamada de JavaScript custa quase nada.
 *
 * ATENÇÃO: o Google muda os nomes de classe de tempos em tempos. Se algum campo
 * vier vazio, abra uma avaliação com "Inspecionar" e atualize o seletor em SEL.
 * Os seletores abaixo foram escritos para o layout do Maps em português.
 */
(async () => {
  const SEL = {
    lista: 'div.m6QErb.DxyBCb, div[role="feed"]', // painel que rola
    avaliacao: "div.jftiEf[data-review-id]",
    nome: ".d4r55",
    avatar: "img.NBa7we",
    estrelas: 'span.kvMYJc[role="img"], span[role="img"][aria-label*="estrela"]',
    data: ".rsqaWe",
    texto: "span.wiI7pd",
    botaoMais: "button.w8nwRe",
    fotos: "button.Tya61d",
    nota: "div.fontDisplayLarge",
  };

  const esperar = (ms) => new Promise((r) => setTimeout(r, ms));
  const painel = [...document.querySelectorAll(SEL.lista)].find(
    (el) => el.scrollHeight > el.clientHeight,
  );
  if (!painel) {
    console.error("Não achei a lista de avaliações. Abra a aba Avaliações primeiro.");
    return;
  }

  // 1. Rola até parar de aparecer avaliação nova.
  let anterior = -1;
  let parado = 0;
  while (parado < 4) {
    painel.scrollTo(0, painel.scrollHeight);
    await esperar(900);
    const agora = document.querySelectorAll(SEL.avaliacao).length;
    parado = agora === anterior ? parado + 1 : 0;
    anterior = agora;
  }

  // 2. Abre o texto completo de todas.
  document.querySelectorAll(SEL.botaoMais).forEach((b) => b.click());
  await esperar(600);

  // 3. Lê.
  const fotoDoEstilo = (el) => {
    const m = (el.getAttribute("style") || "").match(/url\("?([^")]+)"?\)/);
    return m ? m[1].replace(/=w\d+-h\d+[^&]*$/, "=s1200") : null;
  };

  const vistos = new Set();
  const reviews = [];
  document.querySelectorAll(SEL.avaliacao).forEach((el) => {
    const id = el.getAttribute("data-review-id");
    if (vistos.has(id)) return;
    vistos.add(id);

    const estrelasTxt = el.querySelector(SEL.estrelas)?.getAttribute("aria-label") || "";
    const avatar = el.querySelector(SEL.avatar)?.src || null;

    reviews.push({
      i: reviews.length,
      name: el.querySelector(SEL.nome)?.innerText.trim() || "",
      avatar: avatar ? avatar.replace(/=w\d+-h\d+.*$/, "=s120") : null,
      date: el.querySelector(SEL.data)?.innerText.trim() || "",
      stars: parseInt(estrelasTxt, 10) || 5,
      text: el.querySelector(SEL.texto)?.innerText.trim() || "",
      photos: [...el.querySelectorAll(SEL.fotos)].map(fotoDoEstilo).filter(Boolean),
    });
  });

  const nota = parseFloat(
    (document.querySelector(SEL.nota)?.innerText || "5").replace(",", "."),
  );

  const saida = {
    capturedAt: new Date().toISOString(),
    aggregate: { rating: nota, count: reviews.length },
    reviews,
  };

  const json = JSON.stringify(saida, null, 2);
  try {
    copy(json); // `copy()` existe no console do Chrome
    console.log(`✔ ${reviews.length} avaliações copiadas para a área de transferência.`);
  } catch {
    console.log(json);
  }
  return `${reviews.length} avaliações`;
})();
