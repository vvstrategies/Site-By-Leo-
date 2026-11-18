<?php
/**
 * Textos das páginas institucionais: /sobre, /como-trabalhamos, /contato, 404.
 * Escritos por P4 (Fase 3); passada de conversão por CW (16/11), seguindo _handoff/briefs/guia-de-copy.md.
 * SÓ FATOS REAIS (desde 2020, 5,0 e 52 avaliações no Google, todas com 5 estrelas, Osasco, seg–sáb 8h–19h,
 * produtos biodegradáveis e não tóxicos, orçamento sem custo). Sem preço, prazo, garantia, certificação,
 * marca ou equipamento citado pelo nome. A foto F6 é "técnico da PJ": nenhuma fonte diz que é o Paulo.
 * Uso: data('institucional')['sobre'] etc. A política de privacidade tem o texto na própria página.
 * Títulos com <strong> são impressos sem escape (como antes). Campos marcados "NOVO (opcional)" ainda não são
 * renderizados: ver _handoff/entregas/cw-institucional.md.
 */
return [

    // ---------------------------------------------------------------- /sobre
    'sobre' => [
        'meta' => [
            'title' => 'Sobre: higienização em Osasco desde 2020',
            'description' => 'A PJ Higienização limpa e impermeabiliza sofás, colchões e tapetes no seu endereço desde 2020, em Osasco e na Zona Oeste de SP. Nota 5,0 no Google.',
        ],
        'kicker' => 'Sobre a PJ',
        'titulo' => 'Desde 2020 higienizando estofados em Osasco, <strong class="font-bold">com nota 5,0 no Google</strong>',
        'intro' => 'A PJ Higienização limpa, higieniza e impermeabiliza sofás, colchões, tapetes, cadeiras e persianas no endereço do cliente, em Osasco, na Zona Oeste de São Paulo e em cidades vizinhas. Nas 52 avaliações do Google, todas com cinco estrelas, os clientes elogiam o que vem junto da limpeza: pontualidade, educação e a casa em ordem no fim.',
        // NOVO (opcional): botão da hero (hoje fixo "Pedir orçamento").
        'botao' => ['texto' => 'Pedir orçamento sem custo', 'mensagem' => 'Olá! Conheci a PJ pelo site e quero um orçamento de higienização.'],
        'linha' => [
            'kicker' => 'Nossa história',
            'titulo' => 'De Osasco para a Zona Oeste, desde 2020',
            'marcos' => [
                ['quando' => '2020', 'titulo' => 'A PJ começa', 'texto' => 'A PJ Higienização começa a atender em 2020, com Paulo Jorge Freitas de Lima à frente e um propósito: ambientes mais limpos, saudáveis e confortáveis, com a limpeza feita dentro da casa do cliente e produtos biodegradáveis e não tóxicos.'],
                ['quando' => 'Osasco', 'titulo' => 'Sede no Rochdale', 'texto' => 'A PJ fica na Rua Manaus, no Rochdale, em Osasco. Dali saem os atendimentos para a cidade, para os bairros da Zona Oeste de São Paulo e para cidades vizinhas como Barueri e Santana de Parnaíba.'],
                ['quando' => '2021', 'titulo' => 'Clientes que voltam', 'texto' => 'As avaliações mais antigas no Google já falam em contratar de novo e indicar para a família. Uma cliente voltou para lavar pelúcias grandes e almofadas depois do sofá e das cadeiras, e tinha chegado por indicação da tia.'],
                ['quando' => 'Serviços', 'titulo' => 'De sofás a persianas', 'texto' => 'Sofás, colchões, cadeiras, poltronas, tapetes, carpetes e persianas, além da impermeabilização de estofados, em casas, apartamentos e empresas. Parte do trabalho aparece em vídeo no Instagram @pjhigienizacaosp.'],
                ['quando' => 'Nov. 2026', 'titulo' => 'Nota 5,0 no Google', 'texto' => 'São 52 avaliações, todas com cinco estrelas. Nos comentários, o que mais aparece é "recomendo" e "profissional", seguido de elogios ao atendimento atencioso e pontual.'],
            ],
        ],
        'metodo' => [
            'kicker' => 'O método',
            'titulo' => 'Do WhatsApp à peça limpa, <strong class="font-bold">em cinco passos</strong>',
            'intro' => 'O roteiro é o mesmo em toda casa. O que muda é o tecido, a mancha e o cuidado que cada peça pede.',
            'passos' => [
                ['icone' => 'sms', 'titulo' => 'Foto pelo WhatsApp', 'texto' => 'Você manda uma foto da peça e conta o tamanho, o bairro e o que incomoda, como mancha, cheiro ou pelos.'],
                ['icone' => 'gestao', 'titulo' => 'Orçamento sem custo', 'texto' => 'Com a foto e o endereço, passamos o valor e combinamos o dia e o horário, de segunda a sábado, das 8h às 19h.'],
                ['icone' => 'logistica', 'titulo' => 'Visita no seu endereço', 'texto' => 'A equipe vai até você com o equipamento. A peça é limpa ali mesmo, com o piso forrado com lona.'],
                ['icone' => 'gota', 'titulo' => 'Limpeza com teste antes', 'texto' => 'O produto é testado num ponto escondido do tecido. Depois vêm a aplicação, a escovação e a extração, que puxa a sujeira de dentro da espuma.'],
                ['icone' => 'selo-excelencia', 'titulo' => 'Orientações', 'texto' => 'No fim, você recebe a orientação de como ventilar, quando voltar a usar a peça e como cuidar dela no dia a dia.'],
            ],
        ],
        'metodo_cta' => ['titulo' => 'Mande a foto da sua peça', 'texto' => 'É por ela que o orçamento começa, sem custo e sem compromisso.', 'botao' => 'Chamar no WhatsApp', 'mensagem' => 'Olá! Conheci a PJ pelo site e quero um orçamento de higienização. Vou mandar a foto da peça.'],
        'equipe' => [
            'kicker' => 'Quem atende você',
            'titulo' => 'Quem vai até a sua casa',
            'texto' => [
                'O Paulo é o responsável pela PJ e está no atendimento com a equipe, nas casas e nas empresas. É o mesmo Paulo que os clientes citam nas avaliações do Google quando falam em pontualidade, educação e cuidado com o sofá.',
                'Durante o serviço, a equipe explica o que está fazendo e por quê. Os clientes contam que a casa fica organizada, sem sujeira e sem água no chão, e que, fora o barulho da máquina, quase não se nota a presença da equipe. Ficou alguma dúvida depois? É só chamar no WhatsApp.',
            ],
            'legenda_f6' => 'Técnico da PJ Higienização',
            'legenda_f2' => 'Equipe da PJ durante a extração de um sofá',
            'pontos' => [
                'Produtos biodegradáveis e não tóxicos',
                'Atendimento no seu endereço, de segunda a sábado',
                'Orçamento sem custo pelo WhatsApp',
            ],
            // NOVO (opcional): trechos literais de avaliações do Google (avaliacoes.json), com nome abreviado.
            'citacoes' => [
                ['texto' => 'O Paulo que faz o serviço foi muito pontual, educado e cuidadoso com meu sofá.', 'nome' => 'Maria F.'],
                ['texto' => 'não deixaram nenhuma bagunça ou sujeira no local, nem se quer uma gota de água no chão', 'nome' => 'Luciana M.'],
                ['texto' => 'o Paulo é muito atencioso e explica certinho o serviço', 'nome' => 'Adriel R.'],
            ],
        ],
        'cta' => [
            'titulo' => 'Mande uma foto e receba o orçamento sem custo',
            'texto' => 'Atendemos Osasco, a Zona Oeste de São Paulo e cidades vizinhas, de segunda a sábado, das 8h às 19h. A visita é marcada no dia e horário combinados com você.',
            // NOVO (opcional): texto e mensagem do botão (hoje fixo "Pedir orçamento").
            'botao' => 'Pedir orçamento sem custo',
            'mensagem' => 'Olá! Conheci a PJ pelo site e quero um orçamento de higienização.',
        ],
    ],

    // ------------------------------------------------------- /como-trabalhamos
    'como' => [
        'meta' => [
            'title' => 'Como é feita a higienização de sofá',
            'description' => 'O passo a passo da higienização de estofados da PJ no seu endereço: avaliação do tecido, teste, extração e impermeabilização. Osasco e Zona Oeste de SP.',
        ],
        'kicker' => 'Como trabalhamos',
        'titulo' => 'Como a PJ higieniza o seu sofá <strong class="font-bold">sem tirar ele de casa</strong>',
        'intro' => 'O tecido é avaliado, o produto é testado, a sujeira é solta e puxada de volta pela extratora, e a sala fica do jeito que estava. Veja o que acontece em cada etapa e por que ela existe, com fotos e vídeos de atendimentos da PJ.',
        // NOVO (opcional): botão da hero (hoje fixo "Pedir orçamento").
        'botao' => ['texto' => 'Pedir orçamento sem custo', 'mensagem' => 'Olá! Vi no site como funciona a higienização e quero um orçamento.'],
        'video_legenda' => 'Técnico da PJ borrifando o produto no sofá.',
        'etapas_intro' => [
            'kicker' => 'Passo a passo',
            'titulo' => 'O que acontece <strong class="font-bold">na sua casa</strong>, e por quê',
        ],
        'etapas' => [
            [
                'titulo' => 'Avaliação do tecido',
                'texto' => 'Antes de qualquer produto, olhamos o tecido, a cor, o tipo de mancha e o estado da espuma. Veludo, linho e chenille reagem de jeitos diferentes à água e ao produto, e é essa avaliação que define o método. O produto é testado num ponto escondido antes de ir para a frente da peça.',
                'midia' => 'F3',
                'legenda' => 'Técnico da PJ no atendimento',
            ],
            [
                'titulo' => 'Proteção e preparo',
                'texto' => 'O piso é forrado com lona e o equipamento é montado ao lado da peça, que é limpa ali mesmo. Os móveis em volta ficam protegidos, e a sala continua organizada durante todo o serviço.',
                'midia' => 'V6',
                'legenda' => 'Preparo do equipamento sobre a lona',
            ],
            [
                'titulo' => 'Aplicação e escovação',
                'texto' => 'O produto é aplicado e trabalhado no tecido com escova ou politriz, conforme a peça. É nessa etapa que a sujeira grudada nas fibras, a oleosidade e o encardido se soltam.',
                'midia' => 'V9',
                'legenda' => 'Politriz escovando o sofá',
            ],
            [
                'titulo' => 'Extração da sujeira',
                'texto' => 'A extratora puxa de volta a solução junto com a sujeira que estava dentro do estofado, e a água que chega ao reservatório mostra o que estava acumulado. Como a água é recolhida na hora, a peça fica só úmida, o que ajuda na secagem.',
                'midia' => 'V11',
                'legenda' => 'Extração em chaise',
            ],
            [
                'titulo' => 'Impermeabilização, se você quiser',
                'texto' => 'Com o tecido limpo, a proteção pode ser aplicada na mesma visita. No teste com água, o líquido forma gotas na superfície e dá tempo de ser recolhido com papel toalha antes de manchar. A proteção se desgasta com o uso e precisa ser reaplicada de tempos em tempos.',
                'midia' => 'V15',
                'legenda' => 'Teste com água depois da impermeabilização',
            ],
            [
                'titulo' => 'Orientações finais',
                'texto' => 'Organizamos o ambiente e explicamos como ventilar, quando voltar a usar a peça e como cuidar dela no dia a dia. Ficou alguma dúvida depois? É só chamar no WhatsApp.',
                'midia' => 'F8',
                'legenda' => 'Sofá limpo e pronto para uso',
            ],
        ],
        // NOVO (opcional): comparativo no estilo "o jeito comum x o método" da Herbo. Tabela de 3 colunas.
        'comparativo' => [
            'kicker' => 'Por que extração',
            'titulo' => 'Limpeza caseira e higienização por extração',
            'colunas' => ['', 'Em casa, com pano e produto de mercado', 'Na higienização da PJ'],
            'linhas' => [
                ['Até onde limpa', 'Na superfície do tecido', 'No tecido e na espuma, de onde a extratora puxa a sujeira'],
                ['Mau cheiro', 'O perfume do produto costuma só disfarçar', 'A sujeira que causa o odor sai junto com a água'],
                ['Água', 'Fica no estofado e demora a sair', 'É recolhida na hora, e a peça fica só úmida'],
                ['Tecido', 'Produto escolhido sem teste', 'Método definido pelo tecido, com teste num ponto escondido'],
            ],
        ],
        'produtos' => [
            'kicker' => 'Produtos',
            'titulo' => 'Limpeza forte para a sujeira, <strong class="font-bold">leve para a sua casa</strong>',
            'texto' => 'Os produtos usados pela PJ são biodegradáveis e não tóxicos. E o cheiro que fica depois também aparece nas avaliações do Google: uma cliente conta que, além dos sofás novinhos, “a casa ficou extremamente cheirosa”.',
            'itens' => [
                ['icone' => 'folha', 'titulo' => 'Biodegradáveis', 'texto' => 'Produtos que se degradam no meio ambiente depois do uso.'],
                ['icone' => 'selo-excelencia', 'titulo' => 'Não tóxicos', 'texto' => 'Produtos não tóxicos, aplicados no estofado em que a sua família senta e deita todo dia.'],
                ['icone' => 'logistica', 'titulo' => 'No seu endereço', 'texto' => 'A equipe leva o equipamento e faz tudo no local. Você não precisa levar a peça a lugar nenhum.'],
            ],
        ],
        'equipamento' => [
            'kicker' => 'Equipamento',
            'titulo' => 'Extração que tira a sujeira <strong class="font-bold">de dentro da espuma</strong>',
            'texto' => 'A extração aplica a solução de limpeza no tecido e recolhe a sujeira junto com a água, pelas mangueiras, até o reservatório. Por isso ela alcança o que o pano e a escova sozinhos não alcançam, como a poeira, o suor e os resíduos que desceram para a espuma.',
            'legenda' => 'Equipamento de extração.',
            'itens' => [
                'Alcança a poeira e o suor que desceram para a espuma',
                'A água volta pelas mangueiras na hora, e a peça fica só úmida',
                'O reservatório mostra a sujeira que saiu',
            ],
            'botao' => ['texto' => 'Pedir orçamento sem custo', 'mensagem' => 'Olá! Vi no site como funciona a extração e quero um orçamento. Vou mandar a foto da peça.'],
        ],
        // NOVO (opcional): 3 receios respondidos antes do CTA final (acordeão ou cartões).
        'duvidas' => [
            ['pergunta' => 'A higienização pode estragar o tecido?', 'resposta' => 'É para isso que existem a avaliação e o teste num ponto escondido. Se o tecido pedir um cuidado especial, você fica sabendo antes de começar.'],
            ['pergunta' => 'Quanto tempo fico sem usar o sofá?', 'resposta' => 'Depende do tecido, da espuma, da ventilação e do clima do dia. Como a extração recolhe a água na hora, a peça fica só úmida, e no fim você recebe a orientação de quando voltar a usar.'],
            ['pergunta' => 'Preciso preparar alguma coisa?', 'resposta' => 'Se houver algo a preparar, como tirar objetos de cima da peça, a gente avisa ao combinar a visita. O piso é forrado com lona e a equipe traz o equipamento.'],
        ],
        'cta' => [
            'titulo' => 'Quer ver isso na sua sala?',
            'texto' => 'Mande uma foto da peça pelo WhatsApp e receba o orçamento sem custo. A visita é combinada com você, de segunda a sábado, das 8h às 19h.',
            // NOVO (opcional)
            'botao' => 'Pedir orçamento sem custo',
            'mensagem' => 'Olá! Vi no site como funciona a higienização e quero um orçamento. Vou mandar a foto da peça.',
        ],
    ],

    // ---------------------------------------------------------------- /contato
    'contato' => [
        'meta' => [
            'title' => 'Free Carpet & Upholstery Cleaning Quote in Orlando',
            'description' => 'Text or call Leo at (407) 473-8876 for a free quote on carpet, upholstery, sectional, area rug and mattress cleaning in Orlando, Kissimmee and Greater Orlando, FL.',
        ],
        'kicker' => 'Free quote',
        'titulo' => 'Text Leo for a <strong class="font-bold">free quote</strong>',
        'intro' => 'The fastest way is a text: send a photo of the carpet or furniture and your neighborhood, and Leo will reply with next steps. A photo also helps confirm the price before the visit. Prefer to talk? Call (407) 473-8876, or use the form below.',
        'o_que_mandar' => [
            'titulo' => 'To get your quote faster, send',
            'itens' => [
                'A photo of the whole piece and a close-up of the stain or problem spot',
                'The size of the room, rug or sofa (or how many seats)',
                'Your neighborhood or ZIP code',
                'What you want to fix: stains, odor, pet hair or a general refresh',
            ],
        ],
        'assuntos_titulo' => 'Pick a service and your text is ready to send',
        // rótulo do chip => assunto do formulário (CONTATO_ASSUNTOS; NÃO mudar 'assunto') e mensagem sugerida
        'assuntos' => [
            ['rotulo' => 'Carpet', 'assunto' => 'Carpet cleaning', 'msg' => "Hi Leo! I'd like a quote for carpet cleaning. I'll send photos."],
            ['rotulo' => 'Upholstery', 'assunto' => 'Upholstery cleaning', 'msg' => "Hi Leo! I'd like a quote for upholstery cleaning. I'll send photos."],
            ['rotulo' => 'Couch or sectional', 'assunto' => 'Couch or sectional cleaning', 'msg' => "Hi Leo! I'd like a quote for cleaning my couch or sectional. I'll send photos."],
            ['rotulo' => 'Area rug', 'assunto' => 'Area rug cleaning', 'msg' => "Hi Leo! I'd like a quote for area rug cleaning. I'll send photos."],
            ['rotulo' => 'Mattress', 'assunto' => 'Mattress cleaning', 'msg' => "Hi Leo! I'd like a quote for mattress cleaning. I'll send photos."],
            ['rotulo' => 'Pet stain and odor', 'assunto' => 'Pet stain and odor treatment', 'msg' => "Hi Leo! I'd like a quote for pet stain and odor treatment. I'll send photos."],
            ['rotulo' => 'Something else', 'assunto' => 'Something else', 'msg' => "Hi Leo! I have a question about cleaning and I'd like to talk with you."],
        ],
        'depois_envio' => 'Leo will get back to you soon. For the fastest quote, text him a photo of the piece at (407) 473-8876.',
    ],

    // ---------------------------------------------------------------- 404
    '404' => [
        'kicker' => 'Error 404',
        'titulo' => 'We could not find <strong class="font-bold">this page</strong>',
        'texto' => 'The address may have changed with our new site. Pick one of the links below, or text Leo for a quote.',
        'botao' => ['texto' => 'Text Leo for a Quote', 'mensagem' => "Hi Leo! I found you on your website and I'd like a free quote."],
    ],
];
