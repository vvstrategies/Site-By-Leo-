<?php
/**
 * Textos da home, por seção, NA ORDEM DA home.php (D1 + D5). Redator: CW-home (passada de conversão, 16/11).
 * A home funciona como landing page de anúncio: promessa → prova → benefício → objeção → CTA de WhatsApp.
 * Uso nos partials de app/partials/home/: $t = data('textos-home')['<secao>'];
 * Detalhes, porquês e campos novos que cada partial precisa renderizar: _handoff/entregas/cw-home.md.
 * Guia de voz para as próximas páginas: _handoff/briefs/guia-de-copy.md.
 *
 * Convenções:
 *   'titulo' + 'destaque'  O 'destaque' é um trecho EXATO do título que vai em <strong class="font-bold">.
 *                          Em cuidado-tecnico e por-que-a-pj o destaque é o INÍCIO do título (o partial assume isso).
 *   'botao'                ['texto' => string, 'href' => string]  ou, para WhatsApp,
 *                          ['texto' => string, 'whatsapp' => true, 'mensagem' => string]
 *                          (passar em btn_wa($texto, ['msg' => $mensagem])).
 *   'cta'                  CTA de WhatsApp da seção (mesmo formato de 'botao' com 'whatsapp' => true). Campo novo.
 *   'midia'                ids de app/data/midia.php (F#, V#, par##), só sugestão.
 *   Os cards da grade de serviços vêm de app/data/servicos.php (chave 'card' de cada serviço).
 * SÓ FATOS REAIS: números permitidos = 5,0 no Google, 52 avaliações, desde 2020. Sem prazo de secagem em horas,
 * preço, garantia, percentual, certificação, marca de produto ou de equipamento. "Orçamento sem custo": vídeo V2.
 */
return [

    // 0. Meta da home (pedido ao orquestrador: home.php usa só SITE['name'] no title).
    'meta' => [
        'title' => 'Higienização de Sofá a Domicílio em Osasco | PJ Higienização',
        'description' => 'Higienização e impermeabilização de sofás, colchões e estofados no seu endereço, em Osasco e na Zona Oeste de SP. Nota 5,0 no Google. Orçamento sem custo.',
    ],

    // 1. Hero (dono: H). H1 com benefício + palavra-chave; local no kicker e no subtítulo.
    'hero' => [
        'kicker' => 'Osasco, Zona Oeste de SP e cidades vizinhas',
        'titulo' => 'Higienização de sofá a domicílio que deixa seu estofado limpo e cheiroso de novo',
        'destaque' => 'limpo e cheiroso de novo',
        'subtitulo' => 'Sofás, colchões, tapetes, cadeiras e persianas higienizados no seu endereço, com extração que puxa a sujeira de dentro do tecido e produtos biodegradáveis. Desde 2020.',
        'botao' => ['texto' => 'Pedir orçamento sem custo', 'whatsapp' => true, 'mensagem' => 'Olá! Vim pelo site e quero um orçamento de higienização.'],
        'apoio' => 'Mande uma foto da peça pelo WhatsApp. Atendimento de segunda a sábado, das 8h às 19h.',
        'selo' => '5,0 no Google · 52 avaliações',
    ],

    // 2. Faixa rolante. Itens curtos, sem ponto final: serviço (palavra-chave) alternado com prova/garantia.
    'faixa-rolante' => [
        'rotulo' => 'Serviços e diferenciais',
        'itens' => [
            'Higienização de sofá a domicílio',
            'Orçamento sem custo pelo WhatsApp',
            'Higienização de colchão',
            '5,0 no Google',
            'Impermeabilização de estofados',
            'Produtos biodegradáveis e não tóxicos',
            'Cadeiras e poltronas',
            'Atendimento no seu endereço',
            'Tapetes e carpetes',
            'Segunda a sábado, das 8h às 19h',
            'Persianas e cortinas',
            'Osasco e Zona Oeste de SP',
            'Residências e empresas',
            'Desde 2020',
        ],
    ],

    // 3. Antes e depois (Herbo 01). Logo abaixo da faixa rolante (D5): primeira prova da página.
    //    Nível da Herbo "Por que higienizar · O que muda depois da higienização" (print 5): parágrafo + benefícios em lista.
    'antes-e-depois' => [
        'kicker' => 'Por que higienizar',
        'titulo' => 'Parece limpo até você ver o depois',
        'destaque' => 'até você ver o depois',
        'texto' => 'Sofá e colchão acumulam suor, oleosidade da pele, poeira, pelos e restos de comida que descem para dentro do tecido e da espuma. O aspirador e o pano só alcançam o que está por cima. Na higienização da PJ, o produto solta essa sujeira e a extratora puxa de volta a água com tudo o que ela carregou. A diferença aparece na cor, no toque e no cheiro.',
        'beneficios' => [
            'Tira a poeira, o suor e a sujeira impregnados na fibra e na espuma',
            'Remove a origem do mau cheiro em vez de cobrir com perfume',
            'Devolve ao tecido a cor que a sujeira tinha escurecido',
            'Prolonga a vida do estofado e adia a troca do móvel',
            'Deixa a casa cheirosa, como contam as avaliações',
        ],
        // Quebra da objeção "e se a mancha for antiga?" (abaixo da lista, texto menor).
        'objecao' => [
            'pergunta' => 'E se a mancha for antiga?',
            'resposta' => 'Muitas clareiam bastante, e algumas saem por completo, como as manchas de anos que uma cliente achava que nunca mais sairiam. Mande uma foto e a gente diz o que esperar antes de você fechar.',
        ],
        'cta' => ['texto' => 'Quero esse resultado em casa', 'whatsapp' => true, 'mensagem' => 'Olá! Vi o antes e depois no site e quero um orçamento de higienização.'],
        'rotulos' => ['antes' => 'Antes', 'depois' => 'Depois'],
        'aria' => 'Arraste para comparar a foto de antes com a de depois',
        'par' => 'par12',
        'legenda' => 'Colchão de casal higienizado pela PJ, antes e depois.',
        // Para pares do banco (origem banco-terceiros), nunca dizer que é trabalho da PJ:
        'legenda_banco' => 'Higienização de estofado: antes e depois.',
    ],

    // 4. Cuidado técnico em cada etapa (3 pilares). Cada pilar responde a um receio de quem nunca contratou.
    //    O 'destaque' é o início do título (o partial imprime só o destaque + o resto).
    'cuidado-tecnico' => [
        'titulo' => 'Cuidado técnico em cada etapa, com o tecido e com a sua casa',
        'destaque' => 'Cuidado técnico em cada etapa,',
        'subtitulo' => 'Quem nunca contratou uma higienização costuma ter três receios: estragar o tecido, bagunçar a casa e ficar dias sem poder usar o sofá. O atendimento da PJ foi montado para responder a cada um deles.',
        'pilares' => [
            [
                'objecao' => 'Medo de estragar o tecido?',
                'titulo' => 'O tecido é avaliado antes do primeiro borrifo',
                'texto' => 'Cada tecido reage de um jeito. O veludo tem direção do pelo, o linho pode encolher e soltar tinta, a chenille puxa fio. Por isso o atendimento começa olhando o tecido, as manchas e o estado da espuma, e o produto é testado num ponto escondido antes de chegar à frente da peça. O método vem dessa avaliação.',
                'midia' => 'G1',
            ],
            [
                'objecao' => 'Receio de bagunça em casa?',
                'titulo' => 'Sua casa fica do jeito que estava',
                'texto' => 'O piso é forrado com lona antes de começar e os móveis em volta ficam protegidos. Nas avaliações, os clientes repetem a mesma coisa: casa organizada, nenhuma sujeira no local e nem uma gota de água no chão. Você acompanha o serviço sem precisar arrumar nada depois.',
                'midia' => 'G2',
            ],
            [
                'objecao' => 'Vai ficar dias sem usar o sofá?',
                'titulo' => 'Extração que limpa por dentro sem encharcar',
                'texto' => 'A solução de limpeza é aplicada, escovada e puxada de volta pela extratora, levando junto a sujeira que estava na espuma. Como a água é recolhida na hora, o estofado fica só úmido, e a secagem anda com a sala ventilada. No fim, você recebe a orientação de quando voltar a usar a peça.',
                'midia' => 'G3',
            ],
        ],
        'cta' => ['texto' => 'Tirar uma dúvida pelo WhatsApp', 'whatsapp' => true, 'mensagem' => 'Olá! Antes de agendar, quero tirar uma dúvida sobre a higienização do meu estofado.'],
    ],

    // 5. Grade de serviços (Herbo 03, véu azul). Cards: servicos.php['<slug>']['card'].
    'grade-servicos' => [
        'kicker' => 'Serviços',
        'titulo' => 'Higienização de sofá, colchão, tapete e mais, no seu endereço',
        'destaque' => 'no seu endereço',
        'texto' => 'Cada peça pede um método. Escolha a sua para ver como o serviço é feito, o que esperar do resultado e as dúvidas mais comuns sobre ela.',
        'botao' => ['texto' => 'Ver todos os serviços', 'href' => '/servicos'],
        'link_card' => 'Ver como é feito',
    ],

    // 6. Por que a PJ (fundo V1 + 3 cartões). Título = tagline do próprio cliente (voz dele, mantida).
    'por-que-a-pj' => [
        'kicker' => 'Por que a PJ',
        'titulo' => 'Profissionalismo que você percebe. Cuidado que você sente.',
        'destaque' => 'Profissionalismo que você percebe.',
        'texto' => 'Desde 2020, a PJ higieniza estofados em casas e empresas de Osasco e da Zona Oeste de São Paulo. O que os clientes mais elogiam é o que acontece em volta da limpeza: horário cumprido, explicação clara do que vai ser feito e a casa em ordem no fim. Está nas 52 avaliações do Google, com nota 5,0.',
        'botao' => ['texto' => 'Como trabalhamos', 'href' => '/como-trabalhamos'],
        'midia' => 'V1',
        'cartoes' => [
            [
                'titulo' => 'Quem atende é o dono',
                'texto' => 'O Paulo, responsável pela PJ, está no atendimento e acompanha o serviço até a entrega. Nas avaliações, o nome dele aparece ao lado de "pontual", "educado" e "cuidadoso".',
            ],
            [
                'titulo' => 'Pontual e organizado',
                'texto' => 'Horário combinado é horário cumprido, com educação do primeiro contato ao fim do serviço e a casa arrumada como estava. É o que as avaliações mais destacam.',
            ],
            [
                'titulo' => 'Produtos biodegradáveis',
                'texto' => 'Os produtos são biodegradáveis e não tóxicos. O que fica no ambiente é cheiro de limpeza: "a casa ficou extremamente cheirosa", contou uma cliente nas avaliações.',
            ],
        ],
        'cta' => ['texto' => 'Falar com a PJ no WhatsApp', 'whatsapp' => true, 'mensagem' => 'Olá! Quero agendar uma higienização com a PJ.'],
    ],

    // 7. Impermeabilização. Design e acordeão de vídeos mantidos (print 6); copy no nível da Herbo (print 7):
    //    kicker com a palavra, parágrafo honesto, "O que ela faz", "Como fazer durar", ressalva e CTA.
    'impermeabilizacao' => [
        'kicker' => 'Impermeabilização de estofados',
        'titulo' => 'O copo virou e o sofá continua seco.',
        'destaque' => 'continua seco.',
        'texto' => 'A impermeabilização é aplicada logo depois da higienização, com o tecido limpo, na mesma visita. Ela forma uma proteção sobre as fibras que faz o líquido derramado ficar em gotas por cima, em vez de entrar no tecido e descer para a espuma. Nos vídeos desta seção, dá para ver o teste da água em estofados impermeabilizados.',
        // Acordeão: cada item troca o vídeo da moldura (V15, V16, V3).
        'itens' => [
            [
                'titulo' => 'A água forma gotas por cima',
                'texto' => 'Um copo de água despejado no assento. Em vez de escurecer o tecido e sumir para dentro, a água fica em bolinhas na superfície.',
                'midia' => 'V15',
            ],
            [
                'titulo' => 'Papel toalha resolve',
                'texto' => 'As gotas saem com papel toalha ou pano, só pressionando, sem esfregar. Passada a mão, o assento está seco, porque a água não chegou à espuma.',
                'midia' => 'V16',
            ],
            [
                'titulo' => 'Tempo para agir antes da mancha',
                'texto' => 'Com café, suco ou um acidente do pet, o princípio é o mesmo: a proteção segura o líquido por cima por um tempo. Recolhido logo, ele sai antes de virar mancha.',
                'midia' => 'V3',
            ],
        ],
        'o_que_faz' => [
            'titulo' => 'O que ela faz',
            'itens' => [
                'O líquido fica em gotas na superfície em vez de entrar no tecido',
                'Café, suco e xixi do pet ganham tempo para ser recolhidos antes de manchar',
                'A limpeza do dia a dia fica mais simples, com aspirador e pano',
            ],
        ],
        'como_durar' => [
            'titulo' => 'Como fazer durar',
            'itens' => [
                'Caiu alguma coisa? Recolha logo com papel toalha, pressionando sem esfregar. É esse o tempo que a proteção dá.',
                'No dia a dia, aspirador com bocal de escova e pano levemente úmido bastam. Álcool, água sanitária e removedores fortes gastam a proteção.',
                'O uso e as limpezas desgastam a proteção com o tempo. Quando a água pingada num canto do assento parar de formar gotas, é hora de reaplicar junto com a próxima higienização.',
            ],
        ],
        // Quebra da objeção "vale a pena impermeabilizar?".
        'vale_a_pena' => [
            'pergunta' => 'Vale a pena impermeabilizar?',
            'resposta' => 'Vale mais em sofá de tecido claro, em casa com criança pequena ou com pet que sobe no sofá, e em cadeira de jantar, que recebe respingo em toda refeição. Logo depois da higienização é o melhor momento, porque a proteção ajuda a manter o limpo por mais tempo.',
        ],
        'ressalva' => 'A impermeabilização não deixa o sofá à prova d\'água. Ela dá tempo para agir, e líquido esquecido por muito tempo ou esfregado acaba entrando no tecido.',
        'cta' => ['texto' => 'Quero higienizar e impermeabilizar', 'whatsapp' => true, 'mensagem' => 'Olá! Quero um orçamento de higienização com impermeabilização do meu sofá.'],
        'botao' => ['texto' => 'Ver como funciona a impermeabilização', 'href' => '/servicos/impermeabilizacao-de-estofados'],
    ],

    // 8. Quem somos (texto gigante vazado "DESDE 2020").
    'quem-somos' => [
        'vazado' => 'DESDE 2020',
        'titulo' => 'Desde 2020 cuidando dos estofados de Osasco e da Zona Oeste',
        'destaque' => 'Desde 2020',
        'texto' => 'A PJ Higienização é de Osasco e leva limpeza, higienização e impermeabilização de estofados a casas, apartamentos e empresas da região. O atendimento é do Paulo e da equipe, com produtos biodegradáveis e não tóxicos. Tem cliente que só faz a higienização do sofá com a PJ e cliente que chegou por indicação da família, depois de ver o colchão da tia como novo.',
        'selos' => ['5,0 no Google', '52 avaliações'],
        'botao' => ['texto' => 'Conheça a PJ', 'href' => '/sobre'],
        'midia' => ['F6', 'F2'],
    ],

    // 9. Avaliações do Google (Herbo 02, fita dupla). Textos das avaliações: app/data/avaliacoes.php.
    'avaliacoes' => [
        'kicker' => 'Avaliações do Google',
        'titulo' => '52 avaliações no Google, todas com cinco estrelas',
        'destaque' => 'todas com cinco estrelas',
        'texto' => 'Pontualidade, cuidado com a casa, o cheiro bom depois do serviço e o sofá "como novo outra vez" são os assuntos que mais aparecem. Os textos estão como os clientes escreveram, sem edição.',
        'botao' => ['texto' => 'Ver todas no Google', 'href' => 'https://www.google.com/maps/place/PJ+Higieniza%C3%A7%C3%A3o+-+Limpeza+e+Impermeabiliza%C3%A7%C3%A3o+de+Estofados/@-23.5049361,-46.7807683,17z/data=!4m8!3m7!1s0x8f9d823dc37b6f5:0x58dbc94723f2276e!8m2!3d-23.5049361!4d-46.7781934!9m1!1b1'],
        'cta' => ['texto' => 'Pedir o meu orçamento', 'whatsapp' => true, 'mensagem' => 'Olá! Li as avaliações no site e quero um orçamento de higienização.'],
    ],

    // 10. Regiões atendidas (pílulas com link de app/data/regioes.php).
    //     Barueri, Alphaville, Santana de Parnaíba e Granja Viana são "cidades vizinhas", nunca "Zona Oeste".
    'regioes' => [
        'titulo' => 'Higienização de sofá a domicílio em Osasco e na Zona Oeste de SP',
        'destaque' => 'em Osasco e na Zona Oeste de SP',
        'paragrafos' => [
            'A PJ vai até você: casa, apartamento, escritório ou loja. A sede fica em Osasco, e o atendimento cobre a cidade inteira, de Presidente Altino aos outros bairros, os bairros da Zona Oeste de São Paulo, como Pinheiros, Lapa, Vila Leopoldina, Alto de Pinheiros e Perdizes, e cidades vizinhas como Barueri, Alphaville, Santana de Parnaíba e a Granja Viana.',
            'Mora em outro lugar? Mande o seu bairro pelo WhatsApp. Outros endereços são atendidos sob consulta.',
        ],
        'caixa' => [
            'titulo' => 'Horário de atendimento',
            'texto' => 'Segunda a sábado, das 8h às 19h. O orçamento é feito pelo WhatsApp, sem custo, a partir de uma foto da peça.',
        ],
        'botao' => ['texto' => 'Ver áreas atendidas', 'href' => '/areas-atendidas'],
        'cta' => ['texto' => 'Atendem o meu bairro?', 'whatsapp' => true, 'mensagem' => 'Olá! Quero saber se vocês atendem o meu bairro. Moro em: '],
    ],

    // 11. Mural de vídeos (Herbo 06) + Instagram.
    'mural-videos' => [
        'kicker' => 'Nas redes',
        'titulo' => 'Veja a higienização acontecendo, nos nossos atendimentos',
        'destaque' => 'acontecendo',
        'texto' => 'A água escura saindo do sofá na extração, o copo de água no estofado impermeabilizado e o acabamento de cada peça, gravados nas casas de clientes. Tem mais no Instagram @pjhigienizacaosp.',
        'botao' => ['texto' => 'Seguir @pjhigienizacaosp', 'href' => 'https://www.instagram.com/pjhigienizacaosp/'],
        'midia' => ['V1', 'V2', 'V3', 'V4', 'V5', 'V7', 'V11', 'V15'],
    ],

    // 12. FAQ (vira JSON-LD FAQPage). Até 8 perguntas, nas objeções de quem chega pelo anúncio.
    'faq' => [
        'kicker' => 'Dúvidas frequentes',
        'titulo' => 'O que perguntam antes de higienizar o sofá',
        'destaque' => 'antes de higienizar o sofá',
        'texto' => 'Não achou a sua? Pergunte pelo WhatsApp. Respondemos de segunda a sábado, das 8h às 19h.',
        'botao' => ['texto' => 'Perguntar no WhatsApp', 'whatsapp' => true, 'mensagem' => 'Olá! Tenho uma dúvida sobre a higienização.'],
        'perguntas' => [
            [
                'pergunta' => 'Quanto custa a higienização de sofá?',
                'resposta' => 'O valor depende do tamanho da peça, do tecido e de como está a sujeira, por isso o orçamento é feito caso a caso. Mande uma foto do sofá pelo WhatsApp (11) 99402-4408 e conte o número de lugares e o que incomoda, como manchas, cheiro ou pelos. O orçamento não tem custo. Atendemos Osasco, a Zona Oeste de São Paulo e cidades vizinhas como Barueri, Alphaville, Santana de Parnaíba e a Granja Viana.',
            ],
            [
                'pergunta' => 'A higienização pode estragar ou manchar o meu sofá?',
                'resposta' => 'O cuidado começa antes da limpeza. O tecido é avaliado, porque veludo, linho e chenille pedem cuidados diferentes, e o produto é testado num ponto escondido antes de ir para a frente da peça. A extração recolhe a água na hora, o que evita encharcar a espuma. Se o tecido pedir um cuidado especial, você fica sabendo antes de começar.',
            ],
            [
                'pergunta' => 'Quanto tempo vou ficar sem usar o sofá?',
                'resposta' => 'Não existe um tempo fixo: depende do tecido, da espessura da espuma, da ventilação e do clima do dia. A extração deixa a peça úmida, não encharcada, e janelas abertas ajudam a secar. No fim do serviço você recebe a orientação de quando voltar a usar.',
            ],
            [
                'pergunta' => 'Vai fazer bagunça ou molhar o chão?',
                'resposta' => 'O piso é forrado com lona e os móveis em volta ficam protegidos durante todo o serviço. Os clientes costumam comentar nas avaliações que a casa ficou organizada e sem água no chão.',
            ],
            [
                'pergunta' => 'Tenho criança e pet em casa. Os produtos são seguros?',
                'resposta' => 'Os produtos usados pela PJ são biodegradáveis e não tóxicos. Mesmo assim, o ideal é manter crianças e animais longe da peça até ela secar. Se o problema for xixi de pet, a extração tira a urina que chegou à espuma, que é de onde vem o cheiro, e quanto antes for feita, melhor o resultado.',
            ],
            [
                'pergunta' => 'Mancha antiga sai?',
                'resposta' => 'Depende do que causou a mancha e de quanto tempo ela tem. Muitas clareiam bastante na higienização, e algumas saem por completo, mesmo depois de anos. Outras ficam mais claras sem desaparecer. Mande uma foto pelo WhatsApp e a gente diz o que esperar antes de você fechar.',
            ],
            [
                'pergunta' => 'O cheiro ruim do sofá sai? Fica cheiro de produto?',
                'resposta' => 'O mau cheiro costuma vir de suor, comida, umidade ou urina que desceram para a espuma. A extração tira essa sujeira de lá, em vez de cobrir o odor com perfume. O que fica no ambiente é um cheiro leve de limpeza, que os clientes citam bastante nas avaliações.',
            ],
            [
                'pergunta' => 'Vale a pena impermeabilizar depois da limpeza?',
                'resposta' => 'Costuma valer quando o sofá é claro ou divide a sala com criança e pet. A impermeabilização faz o líquido derramado ficar em gotas por cima do tecido, o que dá tempo de recolher com papel toalha antes de manchar. Ela não deixa o sofá à prova d\'água e se desgasta com o uso, então precisa ser reaplicada de tempos em tempos. É aplicada logo depois da higienização, na mesma visita.',
            ],
        ],
    ],

    // 13. Chamada final (fecho centralizado). A tagline do cliente vira assinatura abaixo do botão.
    'chamada-final' => [
        'titulo' => 'Mande uma foto do seu sofá e receba o orçamento pelo WhatsApp',
        'destaque' => 'receba o orçamento pelo WhatsApp',
        'texto' => 'O orçamento não tem custo. Atendemos Osasco, a Zona Oeste de SP e cidades vizinhas, de segunda a sábado, das 8h às 19h, no seu endereço.',
        'botao' => ['texto' => 'Pedir orçamento sem custo', 'whatsapp' => true, 'mensagem' => 'Olá! Quero um orçamento de higienização. Vou mandar a foto da peça.'],
        'assinatura' => 'Seu ambiente. Nosso cuidado.',
    ],

    // 14. Galeria de antes e depois (Herbo 05). Usa pares do banco: nada de "trabalho da PJ" aqui.
    'galeria-antes-depois' => [
        'kicker' => 'Galeria',
        'titulo' => 'Mais antes e depois de sofás, colchões, tapetes e cadeiras',
        'destaque' => 'antes e depois',
        'texto' => 'Manchas, encardido e marcas de uso em tipos diferentes de estofado. Se o seu está parecido com algum destes, mande uma foto pelo WhatsApp e veja o que a higienização pode fazer por ele.',
        'rotulos' => ['antes' => 'Antes', 'depois' => 'Depois'],
        'cta' => ['texto' => 'Mandar a foto do meu estofado', 'whatsapp' => true, 'mensagem' => 'Olá! Vi a galeria de antes e depois no site e quero um orçamento. Vou mandar a foto da peça.'],
        // Obrigatória enquanto a galeria usar pares do banco (origem banco-terceiros):
        'nota' => 'Algumas imagens são ilustrativas.',
    ],
];
