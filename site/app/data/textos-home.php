<?php
/**
 * Textos da home (BY LEO, inglês americano), por seção, NA ORDEM DA home.php. Redator: B2 Frente A (18/11/2026).
 * A home é landing page de anúncio: promessa → prova → benefício → objeção → CTA (SMS ou ligação; NUNCA WhatsApp).
 * Uso nos partials de app/partials/home/: $t = data('textos-home')['<secao>'];
 * Campos novos e pendências: _handoff/entregas/B2-a.md.
 *
 * Convenções:
 *   'titulo' + 'destaque'  O 'destaque' é um trecho EXATO do título que vai em <strong class="font-bold">.
 *                          Em cuidado-tecnico o destaque é o INÍCIO do título (o partial assume isso).
 *   'botao'                ['texto' => string, 'href' => string]  ou, para SMS,
 *                          ['texto' => string, 'sms' => true, 'mensagem' => string] (btn_sms($texto, ['msg' => $mensagem])).
 *   'cta'                  CTA de SMS da seção (mesmo formato de 'botao' com 'sms' => true). Mensagem DIFERENTE por seção.
 *   'midia'                ids de app/data/midia.php (F##, V##), só sugestão para o B3. Fotos aprovadas: F02 F03 F04 F06
 *                          F07 F09 F10 F12 F14 F15 F16 F17 F21 F22 (retrato do Leo). NÃO usar F01 F05 F08 F11 F13 F18 F19 F20.
 *   Os cards da grade de serviços vêm de app/data/servicos.php (chave 'card' de cada serviço).
 * SÓ FATOS DA FICHA: sem preço, prazo de secagem em horas, garantia, eco/non-toxic/pet-safe, sanitização, alérgenos,
 * seguro/licença/IICRC, anos de experiência, horário, nota ou nº de avaliações do Google, "owner"/"family-owned".
 * Citações entre aspas = trechos literais de avaliações do Google (_handoff/dados/avaliacoes.json), sem nome.
 */
return [

    // 0. Meta da home (home.php tira o " | BY LEO" repetido).
    'meta' => [
        'title' => 'Carpet & Upholstery Cleaning in Orlando, FL | BY LEO',
        'description' => 'Carpet, couch, area rug and mattress cleaning at your home in Orlando, Kissimmee and nearby. Text Leo a photo for a free quote before any work starts.',
    ],

    // 1. Hero. COPY APROVADA PELO USUÁRIO NO B1: não alterar kicker, titulo, destaque nem subtitulo.
    'hero' => [
        'kicker' => 'Orlando, Kissimmee and Greater Orlando, FL',
        'titulo' => 'Carpet & Upholstery Cleaning in Orlando, Florida',
        'destaque' => 'Orlando, Florida',
        'subtitulo' => 'Professional carpet and upholstery cleaning with personal attention from Leo. Serving Orlando, Kissimmee, and surrounding areas.',
        'botao' => ['texto' => 'Text Leo for a Quote', 'sms' => true, 'mensagem' => "Hi Leo! I found you on your website and I'd like a free quote."],
        'apoio' => 'Send a photo of the piece and we confirm your price before we start.',
    ],

    // 2. Faixa rolante. Itens curtos, sem ponto final: serviço (palavra-chave) alternado com prova/condição real.
    'faixa-rolante' => [
        'rotulo' => 'Services and what you can count on',
        'itens' => [
            'Carpet cleaning',
            'Free quote by text',
            'Couch and sectional cleaning',
            'Price confirmed before we start',
            'Upholstery cleaning',
            'Hot water extraction',
            'Area rug cleaning',
            'Color test on every rug',
            'Mattress cleaning',
            'Controlled moisture on fabric',
            'Pet stain and odor treatment',
            'We come to your home',
            'Orlando, Kissimmee and nearby',
        ],
    ],

    // 3. Antes e depois (Herbo "O que muda depois da higienização"). Primeira prova da página, logo abaixo da faixa.
    'antes-e-depois' => [
        'kicker' => 'Why a deep clean',
        'titulo' => 'It looks clean until you see the after',
        'destaque' => 'until you see the after',
        'texto' => 'Carpet and fabric hold far more than they show. Tracked-in sand and grit, body oils, sunscreen, spilled coffee and pet hair settle below the surface, where a vacuum and a damp cloth never reach. Leo loosens that buildup with a pre-treatment and agitation, then rinses it out with hot water extraction. You notice the change in the color, the feel underfoot and the smell of the room.',
        'beneficios' => [
            'Pulls out the grit and oils your vacuum leaves behind',
            'Goes after the source of odors instead of covering them',
            'Brings back color that dirt had dulled',
            'Freshens the traffic lanes you walk every day',
            'Can save a couch you were ready to replace',
        ],
        // Quebra da objeção "e se a mancha for antiga?" (abaixo da lista, texto menor).
        'objecao' => [
            'pergunta' => 'What if the stain is old?',
            'resposta' => 'Many old stains lighten a lot, and some come out completely. One customer wrote that Leo removed stains "I thought were impossible to get out." Others fade without disappearing. Text a photo and Leo will tell you what to expect before you book.',
        ],
        'cta' => ['texto' => 'Text Leo a Photo of the Stain', 'sms' => true, 'mensagem' => "Hi Leo! I saw the before and after on your website. Here's a photo of the stain I'd like to get out:"],
        'rotulos' => ['antes' => 'Before', 'depois' => 'After'],
        'aria' => 'Drag the handle to compare the before and after photos',
        // B3: criar o par em midia.php['pares'] com antes/depois REAIS da mesma peça (ver FICHA: 5033/5035→5059/5053,
        // 4842→4845, 5034→5066/5064, 4600→4616) ou o par de vídeo V13→V14 (sala de escritório). F05/F11 não aprovadas.
        'par' => 'par01',
        'legenda' => 'A carpet Leo cleaned, before and after.',
        // Para pares do banco (origem banco-terceiros), nunca dizer que é trabalho do Leo:
        'legenda_banco' => 'Carpet cleaning: before and after.',
    ],

    // 4. Cuidado técnico (3 pilares). Cada pilar responde a um receio de quem nunca contratou.
    //    O 'destaque' é o início do título (o partial imprime o destaque + o resto).
    'cuidado-tecnico' => [
        'titulo' => 'Careful with your fabric, your home and your schedule',
        'destaque' => 'Careful with your fabric,',
        'subtitulo' => 'Most people who have never hired a cleaner worry about three things: a ruined couch or rug, a mess left behind and furniture too wet to use. Here is how Leo handles each one, in the words of the customers who were there.',
        'pilares' => [
            [
                'objecao' => 'Worried about your fabric?',
                'titulo' => 'Leo checks the fiber before anything touches it',
                'texto' => 'Microfiber, polyester, olefin, cotton and linen each react differently to water and cleaning solution. So every job starts with an inspection of the fiber, the stains and the wear. Area rugs get a colorfastness test before cleaning, and upholstery is cleaned with controlled moisture. Leather and vinyl are quoted only after Leo sees them. Customers notice: "careful with the fabric," one wrote.',
                'midia' => 'F14',
            ],
            [
                'objecao' => 'Worried about the mess?',
                'titulo' => 'Your home stays the way you left it',
                'texto' => 'You will not spend the evening cleaning up after the cleaner. Reviews keep coming back to the same details: Leo was "careful with our furniture," "cleaned up everything afterward" and was "respectful of my home." One customer wrote that he "even helped me move a few items out of the way." If anything needs to be cleared before the visit, Leo tells you when you book.',
                'midia' => 'F16',
            ],
            [
                'objecao' => 'Afraid of a soaked couch?',
                'titulo' => 'Extraction that rinses deep and pulls the water back out',
                'texto' => 'Hot water extraction rinses the fiber and vacuums the water back up in the same pass, together with the dirt it loosened. Upholstery and mattresses are cleaned with controlled moisture, so the foam is not soaked. Drying depends on the fiber, the thickness, the airflow and the humidity that day. Before he leaves, Leo tells you how to speed it up and when to use the room again.',
                'midia' => 'F15',
            ],
        ],
        'cta' => ['texto' => 'Ask Leo a Question First', 'sms' => true, 'mensagem' => 'Hi Leo! Before I book, I have a question about cleaning my '],
    ],

    // 5. Grade de serviços (Herbo 03). Cards: servicos.php['<slug>']['card'].
    'grade-servicos' => [
        'kicker' => 'Services',
        'titulo' => 'Carpet, couches, rugs and mattresses, cleaned at your home',
        'destaque' => 'cleaned at your home',
        'texto' => 'Each piece calls for its own method. Wall-to-wall carpet gets hot water extraction, a sectional gets controlled moisture, and an area rug gets a color test first. Pick yours to see how Leo cleans it, what results to expect and the questions people ask most.',
        'botao' => ['texto' => 'See All Services', 'href' => '/services'],
        'link_card' => "See how it's done",
        // NOVO (opcional): CTA de SMS abaixo da grade.
        'cta' => ['texto' => 'Text Leo About Your Piece', 'sms' => true, 'mensagem' => "Hi Leo! I'd like a quote. Here's what I need cleaned:"],
    ],

    // 6. Por que o BY LEO (chave mantida 'por-que-a-pj' porque o partial a lê; renomear no B3 se quiser).
    'por-que-a-pj' => [
        'kicker' => 'Why BY LEO',
        'titulo' => 'The name on the logo is the name in the reviews.',
        'destaque' => 'The name on the logo',
        'texto' => 'Read the Google reviews and one name keeps coming up: Leo. Customers write that he replied fast, arrived on time, explained the process before starting and paid attention to every detail. BY LEO puts that name on the door. You know who you are texting, who is in your home and who answers your questions afterward.',
        'botao' => ['texto' => 'How We Work', 'href' => '/how-we-work'],
        'midia' => 'V22',
        'cartoes' => [
            [
                'titulo' => 'You talk to Leo directly',
                'texto' => 'Your text goes to Leo. He looks at your photos, answers your questions and gives you the quote himself. Reviews mention a "fast reply" and someone "very communicative" from the first message.',
            ],
            [
                'titulo' => 'On time and thorough',
                'texto' => '"Responded quickly. Arrived as scheduled. Thoroughly cleaned." That short review sums up what customers repeat most: punctual arrival, real attention to detail and a clean house at the end.',
            ],
            [
                'titulo' => 'A clear price before work starts',
                'texto' => 'Send a photo and the size of the room or piece, and Leo quotes it for free. The final price is confirmed with you before any cleaning begins, so you are never surprised at the end of the visit.',
            ],
        ],
        'cta' => ['texto' => 'Text Leo Directly', 'sms' => true, 'mensagem' => "Hi Leo! I read about BY LEO on your website and I'd like to schedule a cleaning."],
    ],

    // 7. Seção-assinatura (layout da antiga "impermeabilizacao", chave mantida porque o partial a lê).
    //    BY LEO NÃO oferece protetor de tecido: a assinatura é a extração com água quente (processo confirmado na FICHA).
    'impermeabilizacao' => [
        'kicker' => 'Hot water extraction',
        'titulo' => 'Each pass of the wand leaves a clean stripe behind.',
        'destaque' => 'a clean stripe behind.',
        'texto' => 'Extraction is how Leo cleans carpet and upholstery. The fiber is pre-treated and agitated so the buildup lets go. Then hot water rinses it, and the wand vacuums that water back up with the dirt in it. You can see the result as he works: every pass leaves a lighter, even stripe next to the one that has not been cleaned yet.',
        // Acordeão: cada item troca o vídeo da moldura (vídeos verticais reais).
        'itens' => [
            [
                'titulo' => 'Pre-treatment loosens what is stuck',
                'texto' => 'Stains and traffic lanes get a pre-treatment matched to what caused them, then agitation works it into the fiber. That is the step that loosens oils, spills and ground-in dirt, so the rinse can carry them out.',
                'midia' => 'V11',
            ],
            [
                'titulo' => 'The rinse goes in and comes right back out',
                'texto' => 'Hot water rinses the fiber and the wand pulls it back up in the same pass. The dirt leaves with the water, and the carpet is left damp, not soaked. On couches and mattresses, Leo keeps the moisture controlled so the foam underneath stays dry.',
                'midia' => 'V03',
            ],
            [
                'titulo' => 'A final check before Leo packs up',
                'texto' => 'When the cleaning is done, Leo goes over the piece with you, looks at the stains that were treated and tells you how to help it dry. If something did not come out completely, you hear it from him, with the reason.',
                'midia' => 'V18',
            ],
        ],
        'o_que_faz' => [
            'titulo' => 'What extraction does',
            'itens' => [
                'Rinses grit, oils and spills out of the fiber instead of spreading them around',
                'Pulls the water back up, so carpet and foam are not left soaked',
                'Lifts flattened traffic lanes and brings back the color under the dirt',
            ],
        ],
        'como_durar' => [
            'titulo' => 'How to keep it clean longer',
            'itens' => [
                'Spilled something? Blot it with a white towel, pressing without rubbing. Rubbing spreads the stain and frays the fiber.',
                'Vacuum the busiest paths often. Grit is what wears traffic lanes down between cleanings.',
                'Before trying a store-bought spot remover, text Leo a photo. Some leave a residue that holds dirt and makes the spot harder to clean later.',
            ],
        ],
        // Quebra da objeção "a mancha volta?".
        'vale_a_pena' => [
            'pergunta' => 'Why do some stains come back after cleaning?',
            'resposta' => 'Spills that soaked deep, like pet accidents or a full glass of juice, can wick back up to the surface as the carpet dries. Extraction rinses as deep as the fiber allows, and Leo tells you when a spot is likely to do this. If you see one reappear, text him a photo.',
        ],
        'ressalva' => 'Extraction removes a lot, but not everything. Dye stains, bleach spots and worn or sun-faded fiber can stay. Leo tells you what to expect before he starts.',
        'cta' => ['texto' => 'Get a Carpet Cleaning Quote', 'sms' => true, 'mensagem' => "Hi Leo! I'd like a quote for hot water extraction on my carpet. Here's a photo and the number of rooms:"],
        'botao' => ['texto' => 'See Carpet Cleaning', 'href' => '/services/carpet-cleaning'],
    ],

    // 8. Quem somos / Meet Leo (texto gigante vazado + retrato real do Leo F22, obrigatório).
    'quem-somos' => [
        'vazado' => 'BY LEO',
        'titulo' => 'Meet Leo, the person you text and trust with your home',
        'destaque' => 'Meet Leo,',
        'texto' => 'Leo cleans carpet, upholstery, area rugs and mattresses in homes across Orlando, Kissimmee and Greater Orlando. You may know his work by its former name, Mint Carpet & Upholstery Cleaning. The phone number is the same, and so is the way he works. He checks the fiber, points out what he sees and explains the plan before he starts.',
        // Selos SEM nota/contagem do Google até o Leo confirmar (SITE['nota_google'] vazio).
        'selos' => ['Free quote by text', 'Price confirmed before we start'],
        'botao' => ['texto' => 'Meet Leo', 'href' => '/about'],
        'midia' => ['F22', 'F15'],
    ],

    // 9. Avaliações do Google (Herbo 02, fita dupla). Textos das avaliações: app/data/avaliacoes.php.
    //    Sem nota nem número de avaliações até o Leo confirmar no GBP.
    'avaliacoes' => [
        'kicker' => 'Google reviews',
        'titulo' => 'What customers write after Leo leaves',
        'destaque' => 'after Leo leaves',
        'texto' => 'Pet hair they "thought would never come out," old stains gone, a house that "smells amazingly clean and fresh." These are the things customers mention most, in their own words. Some reviews name Mint Carpet & Upholstery Cleaning, the name Leo worked under before BY LEO.',
        'botao' => ['texto' => 'Read the Reviews on Google', 'href' => 'https://share.google/rUZePHsBiaJQlCpaK'],
        'cta' => ['texto' => 'Get the Same Care at Home', 'sms' => true, 'mensagem' => "Hi Leo! I read your reviews and I'd like a quote for my home."],
    ],

    // 10. Regiões atendidas (pílulas com link de app/data/regioes.php).
    'regioes' => [
        'titulo' => 'Carpet and upholstery cleaning across Greater Orlando',
        'destaque' => 'across Greater Orlando',
        'paragrafos' => [
            'Leo comes to your home, apartment or rental, so nothing has to be hauled anywhere. He serves Orlando and Kissimmee, along with Winter Park, Windermere, Winter Garden and Lake Nona. Each one has its own page below.',
            'Live nearby but not on the list? Text Leo your ZIP code and what needs cleaning, and he will tell you if he can get to you.',
        ],
        'caixa' => [
            'titulo' => 'Free quote by text',
            'texto' => 'Send a photo of the carpet or furniture and your ZIP code. Leo confirms the price with you before he starts.',
        ],
        'botao' => ['texto' => 'See Service Areas', 'href' => '/service-areas'],
        'cta' => ['texto' => 'Do You Come to My Area?', 'sms' => true, 'mensagem' => 'Hi Leo! Do you come to my area? My ZIP code is '],
    ],

    // 11. Mural de vídeos (Herbo 06). Instagram da BY LEO ainda PENDENTE (SITE['instagram'] vazio):
    //     o partial deve esconder o botão do Instagram quando 'href' estiver vazio e mostrar o 'cta' de SMS.
    'mural-videos' => [
        'kicker' => 'From real jobs',
        'titulo' => "Watch the cleaning happen, in real customers' homes",
        'destaque' => 'Watch the cleaning happen',
        'texto' => 'Stairs, bedrooms, sectionals, dining chairs and area rugs, filmed on the job. You can see the stripe the wand leaves behind and the difference between the cleaned side and the side still waiting. Nothing here is staged.',
        'botao' => ['texto' => 'Follow on Instagram', 'href' => ''],
        // NOVO: CTA de SMS (enquanto não houver Instagram da BY LEO).
        'cta' => ['texto' => 'Text Leo About a Job Like This', 'sms' => true, 'mensagem' => "Hi Leo! I watched the videos on your website. I'd like a quote for something similar:"],
        'midia' => ['V03', 'V01', 'V02', 'V18', 'V08', 'V17', 'V05', 'V21', 'V20', 'V06'],
        // NOVO: rótulos dos vídeos (hoje fixos em PT/PJ no partial).
        'rotulos' => [
            'V01' => 'Area rug reveal', 'V02' => 'Stair carpet', 'V03' => 'Wand on light carpet', 'V04' => 'Carpet striping',
            'V05' => 'Step by step', 'V06' => 'Living room carpet', 'V07' => 'Clean stairs', 'V08' => 'Sofa cushion',
            'V09' => 'Recliner, before', 'V10' => 'Recliner, after', 'V11' => 'Stain pre-treatment', 'V12' => 'Carpet, before',
            'V13' => 'Office carpet, before', 'V14' => 'Office carpet, after', 'V15' => 'Extraction setup', 'V16' => 'Mixing the solution',
            'V17' => 'Dining chairs', 'V18' => 'Sectional, after', 'V19' => 'Bedroom carpet', 'V20' => 'Bedroom striping',
            'V21' => 'On the wand', 'V22' => 'Carpet in progress',
        ],
    ],

    // 12. FAQ (vira JSON-LD FAQPage). Objeções de quem chega pelo anúncio.
    'faq' => [
        'kicker' => 'Common questions',
        'titulo' => 'What people ask before booking a carpet or couch cleaning',
        'destaque' => 'before booking',
        'texto' => 'Did not find yours? Text Leo your question, with a photo if it helps, and he will answer you directly.',
        'botao' => ['texto' => 'Text Leo Your Question', 'sms' => true, 'mensagem' => 'Hi Leo! I have a question that is not in your FAQ: '],
        'perguntas' => [
            [
                'pergunta' => 'How much does carpet or upholstery cleaning cost?',
                'resposta' => 'It depends on the size of the room or piece, the fiber and how heavy the soiling is, so every quote is made for your job. Text a photo to (407) 473-8876. Include the number of rooms, the rug size or the number of seats, and what bothers you, like stains, odor or pet hair. The quote is free, and the final price is confirmed with you before any cleaning starts.',
            ],
            [
                'pergunta' => 'Could cleaning damage my couch, rug or carpet?',
                'resposta' => 'Leo inspects the fiber, the stains and the wear before anything touches the piece, and the method comes from that inspection. Area rugs get a colorfastness test first, and upholstery and mattresses are cleaned with controlled moisture. Leather and vinyl are quoted only after he sees them. Antique or delicate rugs are evaluated case by case. If a piece needs special care, you hear it before he starts.',
            ],
            [
                'pergunta' => 'How long until I can walk on the carpet or sit on the couch?',
                'resposta' => 'There is no fixed time. It depends on the fiber, the thickness of the carpet or foam, the airflow in the room and the humidity that day. Extraction pulls most of the water back out, so the piece is left damp, not soaked. Fans, air conditioning and open airflow help. Before he leaves, Leo tells you when it should be ready to use.',
            ],
            [
                'pergunta' => 'Will old stains come out?',
                'resposta' => 'It depends on what caused the stain, how old it is and what was used on it before. Many lighten a lot and some come out completely; customers have written about stains they thought would never come out. Dye, bleach and sun damage usually stay. Text Leo a photo and he will tell you honestly what to expect before you book.',
            ],
            [
                'pergunta' => 'Can you get pet urine smell out of carpet or a couch?',
                'resposta' => 'Pet stain and odor treatment uses an enzyme product when the stain calls for it, followed by extraction to rinse the residue out of the fiber. How well it works depends on how old the accident is and how deep it went. A recent spot usually responds better than one that soaked into the pad or foam for months. Leo looks at it first and tells you what is realistic.',
            ],
            [
                'pergunta' => 'Do I need to move furniture or prepare anything?',
                'resposta' => 'Clear small items, toys and anything fragile off the floor and furniture you want cleaned. When you book, Leo tells you what else to move, if anything. Customers have written that he was careful with their furniture and that he "even helped me move a few items out of the way."',
            ],
            [
                'pergunta' => 'Is it worth cleaning my couch, or should I just replace it?',
                'resposta' => 'If the frame and cushions are still in good shape, a deep cleaning is worth trying before you shop for a new one. It often changes how the couch looks, feels and smells. One customer wrote that the sofa they were about to throw away is staying for several more years. Text Leo a photo and he will tell you if cleaning is worth it.',
            ],
            [
                'pergunta' => 'Do you clean vacation rentals and short-term rental homes?',
                'resposta' => 'Text Leo the address, the number of rooms or pieces and when your next guests arrive. He will tell you whether the job and your timing fit his schedule. The quote works the same way: by photo, with the price confirmed before he starts.',
            ],
            [
                'pergunta' => 'Which areas do you serve?',
                'resposta' => 'Orlando, Kissimmee and Greater Orlando, including Winter Park, Windermere, Winter Garden and Lake Nona. Leo comes to your home with his equipment, so you never have to transport anything. Not sure he covers your street? Text your ZIP code to (407) 473-8876.',
            ],
        ],
    ],

    // 13. Chamada final (fecho centralizado). A assinatura do manual vai abaixo do botão.
    'chamada-final' => [
        'titulo' => 'Text Leo a photo and get your quote by text',
        'destaque' => 'get your quote by text',
        'texto' => 'Send a picture of the carpet, couch, rug or mattress and your ZIP code. The quote is free, Leo comes to your home in Orlando, Kissimmee or nearby, and the price is confirmed with you before he starts. Rather talk? Call (407) 473-8876.',
        'botao' => ['texto' => 'Text Leo for a Quote', 'sms' => true, 'mensagem' => "Hi Leo! I'd like a free quote. I'll send a photo of what needs cleaning and my ZIP code."],
        'assinatura' => 'BY LEO · Carpet & Upholstery Care',
    ],

    // 14. Galeria de antes e depois (Herbo 05). Com mídia REAL do cliente; se usar par de banco, preencher 'nota'.
    'galeria-antes-depois' => [
        'kicker' => 'Gallery',
        'titulo' => 'More before and after, straight from real jobs',
        'destaque' => 'before and after',
        'texto' => 'Gray traffic lanes in a living room carpet and a stained upholstered recliner, captured on the job, with the dirty side and the cleaned side in the same frame. If yours looks like one of these, text Leo a photo and he will tell you what cleaning can do for it.',
        'rotulos' => ['antes' => 'Before', 'depois' => 'After'],
        'cta' => ['texto' => 'Send Leo a Photo of Yours', 'sms' => true, 'mensagem' => "Hi Leo! I saw the gallery on your website. Here's a photo of mine, can you tell me what to expect?"],
        // Só preencher se a galeria usar pares de banco (origem banco-terceiros). Com mídia real do cliente: vazio.
        'nota' => '',
        'nota_banco' => 'Some images are illustrative and not from BY LEO jobs.',
    ],
];
