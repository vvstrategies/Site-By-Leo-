<?php
/**
 * Textos das páginas institucionais (BY LEO, inglês americano): /about, /how-we-work, /contact, /privacy-policy, 404.
 * Redator: B2 Frente A (18/11/2026). Campos novos e pendências: _handoff/entregas/B2-a.md.
 * SÓ FATOS DA FICHA: sem preço, prazo de secagem em horas, garantia, eco/non-toxic/pet-safe, seguro/licença/IICRC,
 * anos de experiência, data de início, horário, nota/nº de avaliações, "owner"/"founder"/"family-owned" (a confirmar).
 * Canais: SMS e ligação (só canais oficiais). Mint só como menção de transição (nome anterior, mesmas avaliações e telefone).
 * Uso: data('institucional')['sobre'] etc. Títulos com <strong> são impressos sem escape.
 * Citações = trechos literais de avaliações do Google (_handoff/dados/avaliacoes.json), nome abreviado; nunca a que cita concorrente.
 */
return [

    // ---------------------------------------------------------------- /about
    'sobre' => [
        'meta' => [
            'title' => 'About Leo | Carpet & Upholstery Cleaning in Orlando',
            'description' => 'Meet Leo, the carpet and upholstery cleaner behind BY LEO, formerly Mint Carpet & Upholstery Cleaning. Free quote by text in Orlando and Kissimmee.',
        ],
        'kicker' => 'About BY LEO',
        'titulo' => 'Meet Leo, the name and the person <strong class="font-bold">behind BY LEO</strong>',
        'intro' => 'BY LEO is carpet and upholstery care in Orlando, Kissimmee and Greater Orlando, with Leo as your direct contact from the first text to the final walk-through. Customers know him for the details: he replies fast, arrives on time, explains the process before he starts and leaves the house clean. The name on the logo tells you exactly who that is.',
        'botao' => ['texto' => 'Text Leo for a Quote', 'mensagem' => "Hi Leo! I read about you on your website and I'd like a free quote."],
        'linha' => [
            'kicker' => 'The story so far',
            'titulo' => 'Same Leo, same number, a name that says who you get',
            'marcos' => [
                ['quando' => 'The work', 'titulo' => 'Cleaning inside your home', 'texto' => 'Leo cleans wall-to-wall carpet, couches and sectionals, upholstered chairs, area rugs and mattresses at the customer\'s address, across Orlando, Kissimmee and nearby cities. The equipment comes to you, so nothing has to be hauled out of the house.'],
                ['quando' => 'Mint', 'titulo' => 'The first name', 'texto' => 'Many customers first met Leo as Mint Carpet & Upholstery Cleaning. That is the name on the earlier Google reviews, where customers mention him for pet hair, old stains and a house that smells clean again.'],
                ['quando' => 'Reviews', 'titulo' => 'What customers repeat', 'texto' => 'Punctual, thorough, careful with the furniture, and someone who explains the process before starting. Customers also write about coming back: the same sectional cleaned twice, mattresses added to an upholstery visit, the couch and chairs planned next after the carpet.'],
                ['quando' => 'BY LEO', 'titulo' => 'A name that says who you get', 'texto' => 'BY LEO puts Leo\'s name on the work. The phone number stays the same, (407) 473-8876. So does the way he works: inspect first, explain the plan, clean with care and tell you honestly what to expect.'],
            ],
        ],
        'metodo' => [
            'kicker' => 'How it works',
            'titulo' => 'From your first text to a clean room, <strong class="font-bold">in five steps</strong>',
            'intro' => 'The routine is the same in every home. What changes is the fiber, the stain and the care each piece needs.',
            'passos' => [
                ['icone' => 'sms', 'titulo' => 'Text a photo', 'texto' => 'Send a photo of the carpet or furniture, the size or number of seats, your ZIP code and what bothers you, like stains, odor or pet hair.'],
                ['icone' => 'gestao', 'titulo' => 'Free quote', 'texto' => 'Leo replies with a quote and you pick a day together. The final price is confirmed with you before any cleaning starts.'],
                ['icone' => 'logistica', 'titulo' => 'Leo comes to you', 'texto' => 'He brings the equipment to your home and looks at the fiber, the stains and the wear with you before he begins.'],
                ['icone' => 'gota', 'titulo' => 'The cleaning', 'texto' => 'Dry soil removal, pre-treatment, agitation, then hot water extraction and rinse. Upholstery and mattresses get controlled moisture; rugs get a color test first.'],
                ['icone' => 'selo-excelencia', 'titulo' => 'Final check', 'texto' => 'Leo goes over the result with you and explains how to help it dry and when the room is ready to use again.'],
            ],
        ],
        'metodo_cta' => ['titulo' => 'It all starts with a photo', 'texto' => 'Text it to Leo and get your quote for free, with no visit needed to price it.', 'botao' => 'Text Leo a Photo', 'mensagem' => "Hi Leo! I read how you work on your website. Here's a photo of what I need cleaned:"],
        'equipe' => [
            'kicker' => 'Who comes to your home',
            'titulo' => 'The person customers name in their reviews',
            'texto' => [
                'Leonardo Barros Guimaraes, Leo to his customers, is the person you text and the one who quotes your job. His is the name you will find in review after review. Customers describe him as friendly, punctual and informative, and they notice when he takes the time to explain what he is doing and why.',
                'During the visit, Leo checks the fiber before anything touches it and is careful with your furniture. When the work is done, he goes over the result with you. Customers write that he cleaned up afterward and even helped move items out of the way. A question after he leaves? Text the same number.',
            ],
            'legenda_f6' => 'Bedroom carpet drying with a fan after extraction',
            'legenda_f2' => 'Carpet halfway through extraction, cleaned side next to soiled side',
            'pontos' => [
                'Your text and your call go to Leo',
                'Free quote by photo, price confirmed before work starts',
                'Cleaning done at your home, across Greater Orlando',
            ],
            // Trechos literais de avaliações do Google, nome abreviado (sobre.php imprime "— nome, Google review").
            'citacoes' => [
                ['texto' => 'Leonardo was super friendly, polite, and informative throughout the entire process.', 'nome' => 'R. G.'],
                ['texto' => 'Took the time to explain the process and was careful with the fabric.', 'nome' => 'Ludmilla D.'],
                ['texto' => 'He was professional, friendly, careful with our furniture, and paid great attention to detail.', 'nome' => 'Elida T.'],
            ],
        ],
        'cta' => [
            'titulo' => 'Text Leo a photo and get your free quote',
            'texto' => 'Leo cleans carpet, couches, area rugs and mattresses at your home in Orlando, Kissimmee and Greater Orlando. Send a photo and your ZIP code, and he confirms the price with you before he starts.',
            'botao' => 'Text Leo for a Quote',
            'mensagem' => "Hi Leo! I'd like to book a cleaning. I'll send a photo and my ZIP code.",
        ],
    ],

    // ------------------------------------------------------- /how-we-work
    'como' => [
        'meta' => [
            'title' => 'How Carpet & Upholstery Cleaning Works | BY LEO',
            'description' => 'How Leo cleans carpet, couches, rugs and mattresses at your home in Orlando: fiber check, pre-treatment, hot water extraction and a final walk-through.',
        ],
        'kicker' => 'How we work',
        'titulo' => 'How Leo deep cleans your carpet and couch <strong class="font-bold">without moving them out</strong>',
        'intro' => 'The fiber is inspected, the buildup is loosened, and hot water extraction rinses it out and pulls the water back up. Then Leo walks you through the result. Here is what happens at each step and why it matters, with photos and videos taken on the job.',
        'botao' => ['texto' => 'Text Leo for a Quote', 'mensagem' => "Hi Leo! I read how your cleaning works and I'd like a quote."],
        'video_legenda' => 'Hot water extraction on carpet, filmed on the job.',
        'etapas_intro' => [
            'kicker' => 'Step by step',
            'titulo' => 'What happens <strong class="font-bold">in your home</strong>, and why',
        ],
        'etapas' => [
            [
                'titulo' => 'Inspection and fiber check',
                'texto' => 'Before any product goes on, Leo looks at the fiber, the color, the stains and the wear. Microfiber, polyester, olefin, cotton and linen react differently to water and cleaning solution, and that inspection decides the method. Area rugs get a colorfastness test before cleaning. If something needs special care, you hear it before he starts.',
                'midia' => 'V17',
                'legenda' => 'Checking upholstered dining chairs before cleaning',
            ],
            [
                'titulo' => 'Dry soil comes out first',
                'texto' => 'Loose sand, grit and hair are removed dry before any water is used. Taking them out first keeps the rinse from turning dry dirt into mud inside the fiber, and lets the cleaning reach what is stuck deeper down.',
                'midia' => 'V22',
                'legenda' => 'Carpet cleaning in progress',
            ],
            [
                'titulo' => 'Pre-treatment and agitation',
                'texto' => 'Stains and traffic lanes get a pre-treatment matched to what caused them. For pet accidents, that can be an enzyme product when the stain calls for it. Agitation then works the solution into the fiber, so oils and ground-in dirt let go.',
                'midia' => 'V11',
                'legenda' => 'Pre-treating a carpet stain',
            ],
            [
                'titulo' => 'Hot water extraction and rinse',
                'texto' => 'Hot water rinses the fiber and the wand vacuums it back up in the same pass, with the dirt it loosened. Each pass leaves a lighter stripe next to the part still waiting. The carpet is left damp, not soaked.',
                'midia' => 'V03',
                'legenda' => 'The wand leaving a clean stripe on light carpet',
            ],
            [
                'titulo' => 'Controlled moisture on upholstery',
                'texto' => 'Couches, sectionals, chairs and mattresses are cleaned with controlled moisture. The fabric gets rinsed while the foam underneath is not soaked, which helps the piece dry and keeps you from losing your living room for long.',
                'midia' => 'F15',
                'legenda' => 'Extraction on a sectional cushion',
            ],
            [
                'titulo' => 'Final check and drying tips',
                'texto' => 'Leo goes over the piece with you, checks the treated stains and explains how to help it dry: airflow, fans and air conditioning. Drying depends on the fiber, the thickness and the humidity that day. A question later? Text the same number.',
                'midia' => 'F06',
                'legenda' => 'Bedroom carpet drying with a fan after cleaning',
            ],
        ],
        // Comparativo no estilo "o jeito comum x o método" da Herbo. Tabela de 3 colunas.
        'comparativo' => [
            'kicker' => 'Why extraction',
            'titulo' => 'Spot cleaning at home and hot water extraction',
            'colunas' => ['', 'At home, with a spray and a towel', 'Hot water extraction by Leo'],
            'linhas' => [
                ['How deep it cleans', 'The top of the fiber, where the towel reaches', 'Down the fiber, where the rinse loosens buildup and the wand pulls it out'],
                ['Odor', 'A scented spray tends to cover the smell for a while', 'The residue that causes the odor is rinsed out with the water'],
                ['Water', 'Stays in the carpet or cushion until it dries on its own', 'Vacuumed back up in the same pass, leaving it damp'],
                ['Residue', 'Soap left behind can attract new dirt to the spot', 'The rinse carries cleaning solution out with the dirt'],
                ['The fabric', 'Product picked without knowing the fiber', 'Method chosen after a fiber check, with a color test on rugs'],
            ],
        ],
        // Antigo bloco "Produtos" (eco/non-toxic NÃO confirmado): virou "método por tipo de peça".
        'produtos' => [
            'kicker' => 'One method per piece',
            'titulo' => 'The right method for each fiber, <strong class="font-bold">not one recipe for all</strong>',
            'texto' => 'A wall-to-wall carpet, a linen sofa and a wool rug do not take the same cleaning. Leo adjusts the moisture, pre-treatment and extraction to the piece in front of him. If it needs special care, he tells you before he starts.',
            'itens' => [
                ['icone' => 'gota', 'titulo' => 'Carpet and stairs', 'texto' => 'Hot water extraction for bedrooms, living rooms, stairs and traffic lanes.'],
                ['icone' => 'selo-excelencia', 'titulo' => 'Couches and mattresses', 'texto' => 'Controlled moisture, so the fabric is rinsed and the foam is not soaked.'],
                ['icone' => 'folha', 'titulo' => 'Area rugs', 'texto' => 'A colorfastness test first. Antique pieces are evaluated before any quote.'],
            ],
        ],
        'equipamento' => [
            'kicker' => 'Equipment',
            'titulo' => 'Extraction that reaches <strong class="font-bold">below the surface</strong>',
            'texto' => 'Hot water extraction sprays a rinse into the fiber and vacuums it back through the hoses to the machine, with the dirt it loosened. That is why it reaches what a household vacuum and a towel cannot: the grit, oils and spills that settled below the surface.',
            'legenda' => 'Wand cleaning stair carpet.',
            'itens' => [
                'Reaches the grit and oils that settled below the surface',
                'Pulls the water back up in the same pass',
                'Leaves a visible stripe where each pass has cleaned',
            ],
            'botao' => ['texto' => 'Get Your Quote by Text', 'mensagem' => "Hi Leo! I read about hot water extraction on your website. Here's a photo of my carpet:"],
        ],
        // 3 receios respondidos antes do CTA final (acordeão).
        'duvidas' => [
            ['pergunta' => 'Could the cleaning damage the fabric?', 'resposta' => 'That is what the inspection and the color test are for. Leo picks the method after checking the fiber, cleans upholstery with controlled moisture and quotes leather and vinyl only after seeing them. If a piece needs special care, you know before he starts.'],
            ['pergunta' => 'How long before I can use the room?', 'resposta' => 'It depends on the fiber, the thickness, the airflow and the humidity that day. Extraction pulls most of the water back up, so the piece is left damp, and Leo tells you when it should be ready before he leaves.'],
            ['pergunta' => 'Do I need to prepare anything?', 'resposta' => 'Clear small items and anything fragile off the floor and the furniture to be cleaned. If anything else needs to move, Leo tells you when you book.'],
        ],
        'cta' => [
            'titulo' => 'Want to see that stripe on your carpet?',
            'texto' => 'Text Leo a photo of the room or piece and your ZIP code. The quote is free, he comes to your home, and the price is confirmed with you before he starts.',
            'botao' => 'Text Leo for a Quote',
            'mensagem' => "Hi Leo! I'd like a quote. I'll send a photo of the room and my ZIP code.",
        ],
    ],

    // ---------------------------------------------------------------- /contact
    'contato' => [
        'meta' => [
            'title' => 'Free Carpet & Upholstery Cleaning Quote in Orlando',
            'description' => 'Text or call Leo at (407) 473-8876 for a free quote on carpet, upholstery, sectional, area rug and mattress cleaning in Orlando, Kissimmee and nearby.',
        ],
        'kicker' => 'Free quote',
        'titulo' => 'Text Leo for a <strong class="font-bold">free quote</strong>',
        'intro' => 'The fastest way is a text. Send a photo of the carpet or furniture and your ZIP code, and Leo replies with your quote and the next steps. The price is confirmed with you before any cleaning starts. Rather talk? Call (407) 473-8876, or use the form below.',
        'o_que_mandar' => [
            'titulo' => 'To get your quote faster, send',
            'itens' => [
                'A photo of the whole piece and a close-up of the stain or problem spot',
                'The size of the room or rug, or how many seats the couch has',
                'Your ZIP code or neighborhood',
                'What you want fixed: stains, odor, pet hair or a general refresh',
            ],
        ],
        'assuntos_titulo' => 'Pick a service and your text is ready to send',
        // rótulo do chip => assunto do formulário (CONTATO_ASSUNTOS; NÃO mudar 'assunto') e mensagem sugerida
        'assuntos' => [
            ['rotulo' => 'Carpet', 'assunto' => 'Carpet cleaning', 'msg' => "Hi Leo! I'd like a quote for carpet cleaning. Number of rooms: "],
            ['rotulo' => 'Upholstery', 'assunto' => 'Upholstery cleaning', 'msg' => "Hi Leo! I'd like a quote for upholstery cleaning. I'll send photos of the pieces."],
            ['rotulo' => 'Couch or sectional', 'assunto' => 'Couch or sectional cleaning', 'msg' => "Hi Leo! I'd like a quote for my couch or sectional. Number of seats: "],
            ['rotulo' => 'Area rug', 'assunto' => 'Area rug cleaning', 'msg' => "Hi Leo! I'd like a quote for area rug cleaning. The rug size is "],
            ['rotulo' => 'Mattress', 'assunto' => 'Mattress cleaning', 'msg' => "Hi Leo! I'd like a quote for mattress cleaning. Mattress size: "],
            ['rotulo' => 'Pet stain and odor', 'assunto' => 'Pet stain and odor treatment', 'msg' => "Hi Leo! I need help with a pet stain or odor. I'll send a photo of the spot."],
            ['rotulo' => 'Something else', 'assunto' => 'Something else', 'msg' => 'Hi Leo! I have a question about a cleaning: '],
        ],
        'depois_envio' => 'Leo will get back to you soon. For the fastest quote, text him a photo of the piece at (407) 473-8876.',
    ],

    // ------------------------------------------------------- /privacy-policy
    // NOVO (opcional): hoje o texto é fixo em pages/politica-de-privacidade.php (já em inglês, rascunho B1a,
    // revisar com o Leo). Estes campos substituem só a hero e o meta, se o B4 quiser ler daqui.
    'privacidade' => [
        'meta' => [
            'title' => 'Privacy Policy',
            'description' => 'How BY LEO handles the information you share by text, phone or the contact form, which cookies the site uses and how to reach Leo about your privacy.',
        ],
        'kicker' => 'Privacy',
        'titulo' => 'Privacy <strong class="font-bold">Policy</strong>',
        'intro' => 'In plain language: what this website receives when you text, call or send the form, why we use it, and how you stay in control of it.',
    ],

    // ---------------------------------------------------------------- 404
    '404' => [
        'kicker' => 'Error 404',
        'titulo' => 'We could not find <strong class="font-bold">this page</strong>',
        'texto' => 'The address may have changed with our new name and site. Pick one of the links below, or text Leo a photo of what needs cleaning and get your quote.',
        'botao' => ['texto' => 'Text Leo for a Quote', 'mensagem' => "Hi Leo! I landed on a missing page on your website, but I'd still like a quote."],
    ],
];
