<?php
/**
 * Regiões com página própria (B2, Frente C). URL: url_regiao($slug) = /carpet-cleaning-<slug>.
 * Uso: data('regioes'). Consumidores: pages/regiao.php, pages/areas-atendidas.php, partials/regiao/*, home/regioes.php, footer, helpers (schema).
 * Campos (os mesmos que os templates já leem):
 *   nome, prep ('in'), tipo ('cidade' | 'regiao'), municipio (rótulo do card no hub; condado ou cidade-mãe),
 *   titulo (H1, contém o nome), meta[title, description], kicker, intro, beneficios[3], hero_botao[texto, sms],
 *   angulo (nota interna, não renderiza), assinatura[id, h2, intro, itens[[titulo, texto]], cta[texto, sms]],
 *   contexto[h2, paragrafos[], cta[texto, sms]], servicos_h2, servicos_intro, servicos_destaque[[slug, texto]] (slugs EN de servicos.php),
 *   avaliacoes_intro, avaliacoes_escolhidas[3] (nome exibido, formato "Nome I."; precisa casar com avaliacoes.php),
 *   bairros_proximos[] (só cidades da FICHA; linka se tiver página), faq_h2, faq[[pergunta, resposta]],
 *   cta[h2, texto, sms, botao], midia[hero, contexto, video] (ids aprovados de midia.php), fontes[] (URLs dos fatos locais).
 * SÓ FATOS: empresa só com o que a FICHA permite; fato local só com fonte em 'fontes'. Sem prazo de secagem, preço, garantia, certificação.
 */
return [

    // ------------------------------------------------------------------ ORLANDO
    'orlando' => [
        'nome' => 'Orlando',
        'prep' => 'in',
        'tipo' => 'cidade',
        'municipio' => 'Orange County',
        'titulo' => 'Carpet cleaning in Orlando with the moisture kept under control',
        'meta' => [
            'title' => 'Carpet Cleaning in Orlando, FL, Free Quote by Text | BY LEO',
            'description' => 'Carpet and upholstery cleaning for Orlando homes and apartments, with moisture kept in check. Text Leo a photo for a free quote, price confirmed first.',
        ],
        'kicker' => 'Downtown, College Park, Baldwin Park, Audubon Park and beyond',
        'intro' => 'Orlando gets about 51 inches of rain a year, most of it between May and October. In air that humid, how much water goes into your carpet matters as much as how much comes out. Leo cleans with hot water extraction and keeps sofas and mattresses on a controlled-moisture method. Text a photo and get your quote first.',
        'beneficios' => [
            'Free quote by text from a photo of the room',
            'Price confirmed before any work begins',
            'Sofas and mattresses cleaned with controlled moisture',
        ],
        'hero_botao' => [
            'texto' => 'Text Leo for an Orlando Quote',
            'sms' => 'Hi Leo! I live in Orlando and I’d like a free quote for carpet cleaning. Here’s a photo of the room: ',
        ],
        'angulo' => 'Clima úmido (51,45 in/ano; chuva de maio ao fim de outubro; tempestades à tarde) -> controle de umidade e extração. Cidade de inquilinos (~60% dos domicílios alugados) -> apartamentos: andar, portaria, estacionamento. Bairros reais dentro da cidade.',
        'assinatura' => [
            'id' => 'umidade',
            'h2' => 'Wet season outside, controlled moisture inside',
            'intro' => 'From May until late October, Orlando air holds plenty of water on its own. A cleaning that leaves carpet or cushions soaked is working against the weather. These are the habits Leo brings to every Orlando visit to keep the water where it belongs, in the machine.',
            'itens' => [
                [
                    'titulo' => 'Dirty water comes back out',
                    'texto' => 'Hot water extraction rinses the fibers and vacuums the dirty water back up in the same stroke. The soil leaves your home in the recovery tank instead of sinking toward the pad.',
                ],
                [
                    'titulo' => 'Less water on upholstery, on purpose',
                    'texto' => 'Sofa cushions and mattresses hold moisture in their foam. Leo uses a controlled-moisture method on them, cleaning the fabric without flooding the core. If a piece already smells musty, tell him so he can look at it first.',
                ],
                [
                    'titulo' => 'Your AC is part of the plan',
                    'texto' => 'Air conditioning pulls moisture out of indoor air, which helps freshly cleaned carpet along. Leo will tell you what to leave running, which doors to keep open and when each room is ready to walk on again.',
                ],
                [
                    'titulo' => 'Storm-day shoes and paws',
                    'texto' => 'Summer storms usually roll in during the afternoon, and wet soil comes in on shoes and paws. It settles in entries and hallways first, so Leo pre-treats those lanes before extraction.',
                ],
                [
                    'titulo' => 'Apartment or condo, same care',
                    'texto' => 'About six in ten occupied homes in Orlando are rented, so plenty of visits happen in apartments. Text Leo the floor, the front-desk or gate rules and where to park, and the visit is planned around them.',
                ],
                [
                    'titulo' => 'Musty smell after a leak or a storm',
                    'texto' => 'If a room smelled musty after a roof leak or a flooded entry, mention it. Standing-water damage is a different job from a routine cleaning, and Leo will tell you if yours is one before quoting.',
                ],
            ],
            'cta' => [
                'texto' => 'Ask Leo About Moisture',
                'sms' => 'Hi Leo! I’m in Orlando and I’m worried about moisture. Can you clean my carpet and tell me what to expect? ',
            ],
        ],
        'contexto' => [
            'h2' => 'Downtown apartment or Baldwin Park house, one careful method',
            'paragrafos' => [
                'Orlando is the seat of Orange County, with 307,573 residents at the 2020 census. Homes range from apartments Downtown to houses in College Park, Audubon Park and Baldwin Park. Baldwin Park was built where the city’s former Naval Training Center main base once stood.',
                'The method stays the same at every address. Leo looks at the fiber first, vacuums out dry soil, pre-treats spots and traffic lanes, agitates, extracts with hot water and rinses. Then he checks the result with you before he packs up.',
                'What changes is the room. Bedrooms wear along the path from the door to the bed. Living rooms take the lane between the sofa and the kitchen. If you rent, text only the rooms you need, and the quote covers exactly those.',
                'Spots get honest answers. Many come out completely. Some, like old pet accidents or dye stains, improve without disappearing, depending on the fiber and how long they have been there. Send a close-up and Leo tells you what is realistic before you book.',
            ],
            'cta' => [
                'texto' => 'Send Leo a Photo of the Stain',
                'sms' => 'Hi Leo! I’m in Orlando. Here’s a photo of a stain on my carpet. Do you think it will come out? ',
            ],
        ],
        'servicos_h2' => 'Services for Orlando homes and apartments',
        'servicos_intro' => 'Every service happens at your address, and you can combine rooms and pieces in one quote.',
        'servicos_destaque' => [
            ['slug' => 'carpet-cleaning', 'texto' => 'Bedrooms, hallways and living areas, with traffic lanes pre-treated first.'],
            ['slug' => 'upholstery-cleaning', 'texto' => 'Sofas, chairs and headboards cleaned with controlled moisture, made for a humid climate.'],
            ['slug' => 'mattress-cleaning', 'texto' => 'A low-moisture clean for the mattress, with attention to odor.'],
            ['slug' => 'pet-stain-odor-treatment', 'texto' => 'Enzyme treatment when the spot calls for it, with honest expectations up front.'],
        ],
        'avaliacoes_intro' => 'Customers write that Leo “arrived at the scheduled time” and “explained the entire process.” Three of their reviews:',
        'avaliacoes_escolhidas' => ['Juliana S.', 'Corey D.', 'Zak S.'],
        'bairros_proximos' => ['Winter Park', 'Lake Nona', 'Windermere', 'Dr. Phillips', 'Maitland'],
        'faq_h2' => 'Questions Orlando customers ask before booking',
        'faq' => [
            [
                'pergunta' => 'Do you clean apartments and condos in Orlando?',
                'resposta' => 'Yes. Text Leo the building, the floor and any rules for contractors, such as a front-desk check-in or reserved parking. He plans the visit around them, so nobody is stuck sorting it out in the lobby on the day.',
            ],
            [
                'pergunta' => 'Will my carpet stay wet for long in this humidity?',
                'resposta' => 'Drying depends on the fiber, the pad, how soiled the carpet was and the air in your home. That is why Leo does not promise a fixed number of hours. Extraction pulls the water back out, and running your AC helps. He will tell you what to expect for your rooms.',
            ],
            [
                'pergunta' => 'How do I get a price without a visit?',
                'resposta' => 'Text a photo of each room or piece, plus rough sizes if you have them. Leo replies with a quote, and the final price is confirmed with you before he starts. If a job needs a closer look, he will say so.',
            ],
            [
                'pergunta' => 'Can you clean my sofa and my carpet in the same visit?',
                'resposta' => 'Yes. Put everything in one text: rooms, sofa, chairs, mattresses. One visit means one setup and one quote, and Leo will suggest the order that makes sense for your space.',
            ],
            [
                'pergunta' => 'Do I need to move the furniture?',
                'resposta' => 'Clear small items, toys and anything fragile from the floor. Tell Leo about the large pieces when you text, and he will say what can be cleaned around and what is worth moving.',
            ],
            [
                'pergunta' => 'Is there a charge for the quote?',
                'resposta' => 'No. The quote by text or phone is free, and you decide after you see the price.',
            ],
            [
                'pergunta' => 'Which Orlando neighborhoods do you serve?',
                'resposta' => 'Homes across the city, from Downtown and Thornton Park to College Park, Audubon Park, Baldwin Park and Lake Nona. If you live near the city line, text your ZIP code to confirm.',
            ],
        ],
        'cta' => [
            'h2' => 'Text Leo a photo and get your Orlando quote',
            'texto' => 'Send a photo of the rooms or pieces, your neighborhood and the days that work for you. Leo replies with a free quote and confirms the final price before he starts. Prefer to talk? Call (407) 473-8876.',
            'sms' => 'Hi Leo! I’d like a free quote for carpet and upholstery cleaning in Orlando. My neighborhood is: ',
            'botao' => 'Get My Orlando Quote',
        ],
        'midia' => ['hero' => 'F06', 'contexto' => 'F09', 'video' => 'V03'],
        'fontes' => [
            'https://en.wikipedia.org/wiki/Orlando,_Florida',
            'https://www.census.gov/quickfacts/fact/table/orlandocityflorida,US/PST045222',
            'https://orlando.gov/files/sharedassets/public/v/1/departments/edv/city-planning/acs-2023-1-year-summary-report-for-orlando.pdf',
            'https://www.fox35orlando.com/news/florida-rainy-season-2025-guide',
            'https://epa.gov/fedfac/naval-training-center-orlando-site-spotlight',
            'https://gis.orlando.gov/PDF_Docs/NeighborhoodMaps/NeighborhoodMap36x45.pdf',
        ],
    ],

    // ------------------------------------------------------------------ KISSIMMEE
    'kissimmee' => [
        'nome' => 'Kissimmee',
        'prep' => 'in',
        'tipo' => 'cidade',
        'municipio' => 'Osceola County',
        'titulo' => 'Carpet cleaning in Kissimmee for family homes and vacation homes',
        'meta' => [
            'title' => 'Carpet Cleaning in Kissimmee, FL | BY LEO',
            'description' => 'Carpet, sofa and mattress cleaning for Kissimmee family homes and vacation homes. Text Leo photos and your dates for a free quote, price confirmed first.',
        ],
        'kicker' => 'The county seat of Osceola, on the shore of Lake Toho',
        'intro' => 'Kissimmee homes live two kinds of lives. Family homes collect school-year traffic, pets and the sofa everyone naps on. Vacation homes get a new set of guests, suitcases and sandals at every checkout. Leo cleans both with the same care, at your address, and you get the price by text before he starts.',
        'beneficios' => [
            'Quote by text from photos, before anything is booked',
            'Bedrooms, sofas and mattresses in one visit',
            'Straight answers on what a stain will and won’t do',
        ],
        'hero_botao' => [
            'texto' => 'Text Leo About My Kissimmee Home',
            'sms' => 'Hi Leo! I’m in Kissimmee and I’d like a free quote for carpet and upholstery cleaning. Here are some photos: ',
        ],
        'angulo' => 'Casa de temporada (mais de 30 mil em Osceola, segundo a Experience Kissimmee) com limpeza entre hóspedes, escopo confirmado caso a caso (FICHA) + casa de família: a casa inteira numa visita (avaliação Jeri H.), pets. Sem prometer janela nem "same day".',
        'assinatura' => [
            'id' => 'casa-de-temporada',
            'h2' => 'For vacation homes, plan the clean around the calendar',
            'intro' => 'Experience Kissimmee’s CEO told News 13 in 2026 that Osceola County has more than 30,000 vacation homes. If you own or manage one, every guest who walks in sees the carpet and the sofa first. Here is how to set up a clean with Leo between stays. Rental jobs are confirmed case by case, so start with a text.',
            'itens' => [
                [
                    'titulo' => 'Send checkout and check-in dates',
                    'texto' => 'The gap between guests is the window that matters. Text Leo both dates and the area of the property, and he will tell you whether that window works for the rooms on your list.',
                ],
                [
                    'titulo' => 'List the rooms the way guests see them',
                    'texto' => 'Main bedroom, bunk room, game room, living area. A room-by-room list with one photo of each keeps the quote accurate and keeps surprises off the day.',
                ],
                [
                    'titulo' => 'Beds and sofas take the most use',
                    'texto' => 'Guests sit, sleep and snack on them. Leo cleans mattresses and upholstery with controlled moisture, working on the fabric without soaking the foam the next guest will sleep on.',
                ],
                [
                    'titulo' => 'Spills from the last stay',
                    'texto' => 'Point them out in your photos, such as juice on the carpet or sunscreen on a cushion. Leo pre-treats each spot and tells you which should lift fully and which may only fade.',
                ],
                [
                    'titulo' => 'If you will not be on site',
                    'texto' => 'Tell Leo how he would get in, whether by lockbox, door code or a property manager, and who to text when he is done. He will confirm whether that setup works before booking.',
                ],
                [
                    'titulo' => 'One quote for the whole property',
                    'texto' => 'Carpet, sofas, mattresses and area rugs can all go on the same list. Leo replies with one quote for the property, and the final price is confirmed with you before he starts.',
                ],
            ],
            'cta' => [
                'texto' => 'Text Leo My Checkout Dates',
                'sms' => 'Hi Leo! I have a vacation home in Kissimmee. My checkout and next check-in dates are: ',
            ],
        ],
        'contexto' => [
            'h2' => 'For Kissimmee families, the whole house in one visit',
            'paragrafos' => [
                'Kissimmee is the largest city and the county seat of Osceola County, with 79,226 residents at the 2020 census. It sits on the northwest shore of Lake Tohopekaliga, and Walt Disney World opened nearby in 1971. Beyond the vacation homes, thousands of families live here year-round, and their carpets and sofas show it.',
                'In a family home, dirt has a pattern. It gathers at the front door, in the hallway to the bedrooms, in front of the sofa and wherever the dog sleeps. Leo vacuums out dry soil first, then pre-treats those lanes and spots before the hot water extraction.',
                'You can book a few rooms or the whole floor. One customer asked for a few rooms and, once Leo was there, asked if he could do the whole house. He did. Text everything you are thinking about, and trim the list after you see the price.',
                'Pets get an honest conversation. Enzyme treatment helps when urine has soaked in, and Leo uses it when the spot calls for it. How much comes out depends on how old the accident is and how deep it went. A close-up photo lets him tell you before you book.',
            ],
            'cta' => [
                'texto' => 'Get a Whole-House Quote',
                'sms' => 'Hi Leo! I live in Kissimmee and I’d like a quote for the whole house. Rooms and pieces: ',
            ],
        ],
        'servicos_h2' => 'Services Kissimmee homes can combine in one quote',
        'servicos_intro' => 'Book one service or put several together. Everything happens at your address.',
        'servicos_destaque' => [
            ['slug' => 'carpet-cleaning', 'texto' => 'Bedrooms, game rooms and living areas, with entry and hallway lanes pre-treated.'],
            ['slug' => 'mattress-cleaning', 'texto' => 'Low-moisture cleaning for the beds that family and guests sleep on.'],
            ['slug' => 'couch-sectional-cleaning', 'texto' => 'Sofas and sectionals in common fabrics; leather and vinyl by quote.'],
            ['slug' => 'pet-stain-odor-treatment', 'texto' => 'Enzymes when indicated, and a straight answer on old accidents.'],
        ],
        'avaliacoes_intro' => 'Customers mention a “fast reply,” a house that “smells really good” and a technician who was “so accommodating.”',
        'avaliacoes_escolhidas' => ['Jeri H.', 'R G', 'Sara P.'],
        'bairros_proximos' => ['Celebration', 'Orlando', 'Lake Nona', 'Dr. Phillips'],
        'faq_h2' => 'Kissimmee questions about homes, rentals and pets',
        'faq' => [
            [
                'pergunta' => 'Do you clean vacation homes in Kissimmee?',
                'resposta' => 'Text Leo the property area, the rooms and your checkout and check-in dates. He will tell you whether the job and the window work before anything is booked. Rental cleanings are confirmed case by case, so a quick text is the fastest way to know.',
            ],
            [
                'pergunta' => 'Can the carpet be cleaned between two guests on the same day?',
                'resposta' => 'That depends on the size of the home, how soiled the rooms are and how long the gap is. Leo will not promise a window he cannot keep. Send the dates early and he will be straight with you about what fits.',
            ],
            [
                'pergunta' => 'My dog has had accidents on the carpet. Will the smell come out?',
                'resposta' => 'Many odors improve a lot with enzyme treatment and extraction. Results depend on how old the accident is and whether it reached the pad. Text a photo of the area and Leo will tell you what is realistic.',
            ],
            [
                'pergunta' => 'Do you clean mattresses too?',
                'resposta' => 'Yes. Mattresses are cleaned with a low-moisture method that focuses on the surface fabric and odor. Add them to your text with the bed sizes.',
            ],
            [
                'pergunta' => 'How is the price decided?',
                'resposta' => 'By what you need cleaned, its size and its condition. You get a free quote by text or phone, and Leo confirms the final price with you before he starts.',
            ],
            [
                'pergunta' => 'Do you serve Celebration and other areas near Kissimmee?',
                'resposta' => 'Celebration is on our service-area list. For anywhere else nearby, text your ZIP code and Leo will tell you whether it is in range.',
            ],
            [
                'pergunta' => 'What if a spot shows up again after the cleaning?',
                'resposta' => 'Sometimes a spill that soaked into the pad wicks back up to the surface as the carpet dries. If you see a spot reappear, text Leo a photo so he can tell you what is happening.',
            ],
        ],
        'cta' => [
            'h2' => 'Text Leo your rooms and get a Kissimmee quote',
            'texto' => 'Family home or vacation home, start the same way: photos of the rooms and pieces, plus the dates that work. Leo replies with a free quote and confirms the price before he starts. Or call (407) 473-8876.',
            'sms' => 'Hi Leo! I’d like a free quote for cleaning in Kissimmee. Here’s what I need cleaned: ',
            'botao' => 'Get My Kissimmee Quote',
        ],
        'midia' => ['hero' => 'F16', 'contexto' => 'F12', 'video' => 'V03'],
        'fontes' => [
            'https://en.wikipedia.org/wiki/Kissimmee,_Florida',
            'https://mynews13.com/fl/orlando/news/2026/07/01/tourism-bookings-up-ahead-of-fourth-of-july',
        ],
    ],

    // ------------------------------------------------------------------ WINTER PARK
    'winter-park' => [
        'nome' => 'Winter Park',
        'prep' => 'in',
        'tipo' => 'cidade',
        'municipio' => 'Orange County',
        'titulo' => 'Rug, carpet and upholstery cleaning in Winter Park, tested before it starts',
        'meta' => [
            'title' => 'Carpet & Rug Cleaning in Winter Park, FL | BY LEO',
            'description' => 'Carpet, area rug and upholstery cleaning in Winter Park, with a colorfastness test before any rug is cleaned. Text Leo a photo for a free quote.',
        ],
        'kicker' => 'Near Park Avenue, Rollins College and the Chain of Lakes',
        'intro' => 'If your Winter Park home has a rug you would hate to ruin or a chair you inherited, the cleaning should start with questions. Leo checks the fiber and tests the dye before anything gets wet, and he tells you what to expect for each piece. Text a photo and get a free quote.',
        'beneficios' => [
            'Colorfastness test before any area rug is cleaned',
            'Older and heirloom pieces assessed before a quote',
            'Price confirmed before any work begins',
        ],
        'hero_botao' => [
            'texto' => 'Text Leo a Photo of My Rug',
            'sms' => 'Hi Leo! I’m in Winter Park and I’d like a quote for an area rug. Here’s a photo of the rug and its label: ',
        ],
        'angulo' => 'Cidade antiga (1887), ruas de tijolo, carvalhos, Chain of Lakes, Rollins -> tapetes e estofados de valor afetivo: teste de solidez de cor, peças antigas sob avaliação (FICHA), desbotamento por sol explicado com honestidade.',
        'assinatura' => [
            'id' => 'teste-de-cor',
            'h2' => 'Before a rug gets wet, Leo tests the dye',
            'intro' => 'A rug that bleeds color cannot be un-bled. That is why the first thing Leo does with an area rug happens before any cleaning solution goes on. These are the checks that decide how your rug gets cleaned at home, and sometimes whether it should be.',
            'itens' => [
                [
                    'titulo' => 'The colorfastness test',
                    'texto' => 'Leo dampens a small, hidden spot and checks whether any dye transfers. If the colors move, he tells you before going further, and the plan changes or stops right there.',
                ],
                [
                    'titulo' => 'Fiber and construction first',
                    'texto' => 'Wool, synthetics and blends react differently to water and heat. Leo looks at the fiber, the backing and the fringe before he picks the method, and he explains the choice to you.',
                ],
                [
                    'titulo' => 'Older pieces get an assessment',
                    'texto' => 'Antique and heirloom rugs are assessed before any quote. If a piece calls for a specialist rather than an in-home clean, Leo will say so plainly.',
                ],
                [
                    'titulo' => 'What sits under the rug matters',
                    'texto' => 'Tell Leo whether the rug lies on hardwood, tile or carpet. It changes how the rug is cleaned and where it should dry, and he plans around it.',
                ],
                [
                    'titulo' => 'Upholstered chairs and older sofas',
                    'texto' => 'Dining chairs, wingbacks and older sofas get the same inspection of the care label, the seams and the cushion. They are cleaned with controlled moisture, so the padding underneath stays out of the water.',
                ],
                [
                    'titulo' => 'Fringe and edges',
                    'texto' => 'Fringe is often cotton even when the rug is wool, and it soils faster than the pile. Leo looks at it separately and tells you how much brightening to expect.',
                ],
            ],
            'cta' => [
                'texto' => 'Ask Leo About My Rug',
                'sms' => 'Hi Leo! I have an older area rug in Winter Park. Can it be cleaned at home? Photo attached: ',
            ],
        ],
        'contexto' => [
            'h2' => 'Brick streets, old oaks and pieces worth keeping',
            'paragrafos' => [
                'Winter Park was incorporated as a town in 1887 and is home to Rollins College, founded in 1885. It sits among the Winter Park Chain of Lakes, linked by navigable canals, and its winding brick streets run under a canopy of live oaks. About 29,800 people lived here at the 2020 census.',
                'Plenty of homes mix old and new. A rug that has been in the family for years may sit under a sofa bought last spring. Each needs a different hand, and Leo treats them as separate pieces even when they share a room. The rug gets its dye test, the sofa gets its care label read, and each one gets the method that suits it.',
                'The process is the one Leo uses everywhere, adjusted to the piece. Inspection and fiber check, dry soil removal, pre-treatment, gentle agitation, hot water extraction and a rinse, then a final look together. On delicate fabrics, the moisture stays low.',
                'Some things no cleaning can fix, and you will hear about them first. Sun fading is dye that is gone, and worn pile is fiber that is gone. Cleaning can make a faded rug look brighter by lifting the gray film of soil, but the lost color will not come back.',
            ],
            'cta' => [
                'texto' => 'Send Leo Photos of My Pieces',
                'sms' => 'Hi Leo! I’m in Winter Park. I’d like a quote for a rug and some upholstered pieces. Photos attached: ',
            ],
        ],
        'servicos_h2' => 'Services for Winter Park rugs, chairs and rooms',
        'servicos_intro' => 'Combine rugs, upholstery and carpet in one visit and one quote.',
        'servicos_destaque' => [
            ['slug' => 'area-rug-cleaning', 'texto' => 'Colorfastness test first; antique pieces assessed before a quote.'],
            ['slug' => 'upholstery-cleaning', 'texto' => 'Dining chairs, armchairs, ottomans and headboards, with controlled moisture.'],
            ['slug' => 'couch-sectional-cleaning', 'texto' => 'Sofas in cotton, linen, microfiber and more, care label read first.'],
            ['slug' => 'carpet-cleaning', 'texto' => 'Bedrooms and stairs, with traffic lanes pre-treated.'],
        ],
        'avaliacoes_intro' => 'Customers write that Leo “took the time to explain the process” and “was careful with the fabric.”',
        'avaliacoes_escolhidas' => ['Ludmilla D.', 'Jonathan A.', 'Kelsey M.'],
        'bairros_proximos' => ['Maitland', 'Orlando', 'Altamonte Springs', 'Casselberry'],
        'faq_h2' => 'Winter Park questions about rugs and fine fabrics',
        'faq' => [
            [
                'pergunta' => 'Can you clean a wool area rug at my home?',
                'resposta' => 'Often, yes. Leo checks the fiber and runs a colorfastness test first. If the rug passes, it is cleaned at your address. If it does not, he tells you before anything gets wet.',
            ],
            [
                'pergunta' => 'My rug is old and valuable. Should I trust an in-home clean?',
                'resposta' => 'Start with photos of the front, the back and any label. Leo assesses older pieces before quoting and will tell you if your rug needs a specialist instead. You decide with that information in hand.',
            ],
            [
                'pergunta' => 'Will the colors run?',
                'resposta' => 'That is what the test is for. Dye that moves on a hidden spot would move on the rest of the rug. A failed test changes the plan before the cleaning begins.',
            ],
            [
                'pergunta' => 'Can you clean linen or cotton upholstery?',
                'resposta' => 'Yes, both are on the list of fabrics Leo cleans. He reads the care label, tests a hidden area and uses controlled moisture. Leather and vinyl are quoted only after he sees them.',
            ],
            [
                'pergunta' => 'Can a cleaning fix sun fading?',
                'resposta' => 'No. Fading is dye that has left the fiber. Cleaning removes the soil that makes a faded area look duller, which often helps, and Leo will tell you what to expect before he starts.',
            ],
            [
                'pergunta' => 'Do you serve Maitland and other places nearby?',
                'resposta' => 'Maitland is on our service-area list, along with Altamonte Springs and Casselberry. If you are not sure about your address, text your ZIP code.',
            ],
            [
                'pergunta' => 'Do you clean wall-to-wall carpet in older homes too?',
                'resposta' => 'Yes. Bedrooms, stairs and hallways get the same steps: fiber check, dry soil removal, pre-treatment, agitation, hot water extraction and a rinse. Send room photos with your rug photos, and it all goes in one quote.',
            ],
            [
                'pergunta' => 'Can you clean a rug with old pet stains?',
                'resposta' => 'Often, with honest limits. Leo checks how far the stain reached into the fiber and the backing, and uses enzyme treatment when it is indicated. Old urine can leave a color change that cleaning only lightens. A close-up photo lets him tell you first.',
            ],
        ],
        'cta' => [
            'h2' => 'Text Leo a photo of your rug for a Winter Park quote',
            'texto' => 'Send the front, the back and the label if there is one, plus anything else you want cleaned. Leo replies with a free quote and confirms the price before he starts. Or call (407) 473-8876.',
            'sms' => 'Hi Leo! I’d like a free quote in Winter Park. I’m sending photos of my rug and furniture: ',
            'botao' => 'Get My Winter Park Quote',
        ],
        'midia' => ['hero' => 'F07', 'contexto' => 'F17', 'video' => 'V18'],
        'fontes' => [
            'https://en.wikipedia.org/wiki/Winter_Park,_Florida',
            'https://cityofwinterpark.org/government/about/history/',
        ],
    ],

    // ------------------------------------------------------------------ WINDERMERE
    'windermere' => [
        'nome' => 'Windermere',
        'prep' => 'in',
        'tipo' => 'cidade',
        'municipio' => 'Orange County',
        'titulo' => 'Whole-home carpet and sectional cleaning in Windermere, quoted room by room',
        'meta' => [
            'title' => 'Carpet & Sectional Cleaning in Windermere, FL | BY LEO',
            'description' => 'Carpet, sectional and upholstery cleaning for Windermere homes, quoted room by room from your photos. Free quote by text; price confirmed before work.',
        ],
        'kicker' => 'The town on the Butler Chain of Lakes and the communities around it',
        'intro' => 'Windermere is a small town of about 3,000 people on a strip of land between Lake Down and Lake Butler. Around it lie communities like Isleworth. Wherever your home sits, Leo quotes it room by room from your photos, so a bigger house still gets a clear number before he starts.',
        'beneficios' => [
            'Room-by-room quote by text, before anything is booked',
            'Carpet, sectionals and mattresses in one visit',
            'Gate and access details sorted out ahead',
        ],
        'hero_botao' => [
            'texto' => 'Text Leo My Room List',
            'sms' => 'Hi Leo! I’m in Windermere and I’d like a room-by-room quote. Here’s my list and photos: ',
        ],
        'angulo' => 'Cidade pequena (3.030 hab.) cercada pelo CDP Lake Butler (18.851, inclui Isleworth); ruas de terra no centro (areia na entrada); casas maiores -> orçamento cômodo por cômodo, portaria/guarita, protetor solar e óleo corporal no sectional (dias de lago e piscina).',
        'assinatura' => [
            'id' => 'casa-inteira',
            'h2' => 'A bigger home, quoted the way you would walk it',
            'intro' => 'The more rooms a house has, the easier it is for a quote to drift. Leo prices what you show him, piece by piece, and confirms the total with you before he starts. Here is how to get an accurate number for a larger Windermere home.',
            'itens' => [
                [
                    'titulo' => 'Walk it room by room',
                    'texto' => 'Start at the front door and photograph each room you want cleaned: bedrooms, bonus room, stairs, office. A photo per room shows the size and the traffic lanes better than a square-footage figure alone.',
                ],
                [
                    'titulo' => 'Count the upholstery separately',
                    'texto' => 'Sectionals, accent chairs, dining chairs and ottomans each get their own line. Mention the fabric if you know it. Leather and vinyl pieces are quoted only after Leo sees them.',
                ],
                [
                    'titulo' => 'Flag the pieces you worry about',
                    'texto' => 'A light sectional, a rug you love, a spot that came back after a store-bought cleaner. Point them out, and Leo will tell you what to expect for each before the day.',
                ],
                [
                    'titulo' => 'Gates and guest lists',
                    'texto' => 'If your community has a gatehouse or a guest list, tell Leo how contractors are let in. Sorting it out ahead keeps the visit from starting with a wait at the gate.',
                ],
                [
                    'titulo' => 'Pool and lake days',
                    'texto' => 'Damp towels, sunscreen and body oil find their way onto sectionals in a house near the water. Leo pre-treats those marks before extraction and uses controlled moisture on the cushions.',
                ],
                [
                    'titulo' => 'An order that fits your day',
                    'texto' => 'In a large home, the order of rooms matters. Tell Leo which rooms you need back first, such as the main bedroom or the family room, and he will plan the sequence around them.',
                ],
            ],
            'cta' => [
                'texto' => 'Send Leo My Room List',
                'sms' => 'Hi Leo! I’m in Windermere. Here’s the list of rooms and furniture I’d like cleaned: ',
            ],
        ],
        'contexto' => [
            'h2' => 'An 1887 lake town and the neighborhoods that grew around it',
            'paragrafos' => [
                'An Englishman named John Dawe platted Windermere in 1887 and named it after the lake in England. The town sits on an isthmus in the Butler chain of lakes. Its downtown grid is still mostly dirt road, with only a few paved through streets.',
                'That detail can show up at the front door. Fine sand and grit ride in on shoes and paws and settle into entry rugs and the first few feet of carpet. Leo vacuums dry soil out before any water goes down, because grit comes out easier dry than wet.',
                'Around the town, the Lake Butler census area was home to 18,851 people in 2020 and includes communities like Isleworth. Homes range from lakefront estates to family houses on quieter streets, and Leo quotes each one by what it has inside.',
                'More people under one roof also means one seat on the sectional that everyone wants. Movie nights, kids and pets wear it faster than the rest. Leo pre-treats the favorite seat first, then cleans the whole piece so it gets an even finish.',
                'A bigger job still gets a clear price. You get a free quote from your photos, and Leo confirms the total with you before he starts. If something on the list needs a closer look, such as an older rug or a leather chair, he says so before booking.',
            ],
            'cta' => [
                'texto' => 'Quote My Sectional in Windermere',
                'sms' => 'Hi Leo! I’m in Windermere and I’d like a quote for my sectional. Photo and fabric label attached: ',
            ],
        ],
        'servicos_h2' => 'Services for Windermere homes, combined in one visit',
        'servicos_intro' => 'From the bonus room carpet to the sectional by the pool door, put it all in one quote.',
        'servicos_destaque' => [
            ['slug' => 'carpet-cleaning', 'texto' => 'Bedrooms, stairs and bonus rooms, priced room by room.'],
            ['slug' => 'couch-sectional-cleaning', 'texto' => 'L- and U-shaped sectionals, with sunscreen and body-oil marks pre-treated.'],
            ['slug' => 'area-rug-cleaning', 'texto' => 'Entry and living room rugs, with a colorfastness test first.'],
            ['slug' => 'mattress-cleaning', 'texto' => 'Low-moisture cleaning for every bed in the house.'],
        ],
        'avaliacoes_intro' => 'Customers describe having “all of the carpets in our bedrooms and our sectional sofa” cleaned by a technician who “paid great attention to every detail.”',
        'avaliacoes_escolhidas' => ['Lichelle W.', 'Paula C.', 'Hector S.'],
        'bairros_proximos' => ['Winter Garden', 'Dr. Phillips', 'Clermont', 'Orlando'],
        'faq_h2' => 'Windermere questions about larger homes',
        'faq' => [
            [
                'pergunta' => 'Can you clean a whole house in one visit?',
                'resposta' => 'It depends on the size and condition of the home, and Leo will tell you honestly when you send the list. Larger jobs are quoted from your room-by-room photos, and if it makes sense to split the work, he says so up front.',
            ],
            [
                'pergunta' => 'Do you work in gated communities?',
                'resposta' => 'Yes. Tell Leo how your community lets contractors in: a guest list, a gate code or a call from the gatehouse. It gets sorted out before the day.',
            ],
            [
                'pergunta' => 'My sectional is light-colored. Is it safe to clean?',
                'resposta' => 'Leo reads the care label and tests a hidden spot before cleaning. Microfiber, polyester, olefin, cotton and linen are all fabrics he cleans. Leather and vinyl are quoted only after he sees them.',
            ],
            [
                'pergunta' => 'Will sunscreen and body-oil marks come out of the cushions?',
                'resposta' => 'Pre-treatment is aimed at exactly that kind of oily soil. Recent marks tend to respond better than years of buildup. Leo will look at the cushions and tell you what he expects before he starts.',
            ],
            [
                'pergunta' => 'I live near Windermere, outside the town itself. Do you come?',
                'resposta' => 'Yes. Leo serves the town and the communities around it. If you are unsure about your address, text your ZIP code.',
            ],
            [
                'pergunta' => 'Do I need to be home during the cleaning?',
                'resposta' => 'Someone should let Leo in and walk him through the rooms at the start. After that, tell him how you prefer to handle it, and he will let you know what works.',
            ],
            [
                'pergunta' => 'Can you clean our area rugs on the same visit?',
                'resposta' => 'Yes. Entry and living room rugs go on the same list. Each one gets a colorfastness test before cleaning, and older pieces are assessed before Leo quotes them.',
            ],
        ],
        'cta' => [
            'h2' => 'Text Leo your room list for a Windermere quote',
            'texto' => 'Send a photo of each room and each piece, with any gate details. Leo replies with a free quote, room by room, and confirms the total before he starts. Or call (407) 473-8876.',
            'sms' => 'Hi Leo! I’d like a free room-by-room quote for my home in Windermere. Rooms: ',
            'botao' => 'Get My Windermere Quote',
        ],
        'midia' => ['hero' => 'F15', 'contexto' => 'F14', 'video' => 'V18'],
        'fontes' => [
            'https://en.wikipedia.org/wiki/Windermere,_Florida',
            'https://en.wikipedia.org/wiki/Lake_Butler,_Orange_County,_Florida',
        ],
    ],

    // ------------------------------------------------------------------ WINTER GARDEN
    'winter-garden' => [
        'nome' => 'Winter Garden',
        'prep' => 'in',
        'tipo' => 'cidade',
        'municipio' => 'Orange County',
        'titulo' => 'Carpet cleaning in Winter Garden for stairs, bonus rooms and kids’ rooms',
        'meta' => [
            'title' => 'Carpet Cleaning in Winter Garden, FL | BY LEO',
            'description' => 'Carpet cleaning in Winter Garden for stairs, bonus rooms and kids’ rooms, plus sofas and pet spots. Free quote by text from photos, price confirmed first.',
        ],
        'kicker' => 'West Orange County, from Plant Street to the new communities south of SR 50',
        'intro' => 'Winter Garden grew from 34,568 residents in 2010 to 46,964 in 2020, and many of them moved into family homes. If yours has carpeted stairs, an upstairs bonus room or kids’ bedrooms, those are the floors that take the hardest traffic. Leo cleans them at your address, and you get the price by text first.',
        'beneficios' => [
            'Stairs cleaned one step at a time',
            'Kids’ rooms and bonus rooms in the same quote',
            'Pet spots treated with enzymes when indicated',
        ],
        'hero_botao' => [
            'texto' => 'Text Leo About My Stairs',
            'sms' => 'Hi Leo! I’m in Winter Garden and I’d like a quote for my carpeted stairs and upstairs rooms. Photos: ',
        ],
        'angulo' => 'Cidade que cresceu ~36% (2010-2020), muitas comunidades novas ao sul da SR 50 -> casa de família de dois andares: escada, patamar, bonus room, quarto das crianças, cantinho do cachorro. História: citros, Lake Apopka, Plant Street, West Orange Trail.',
        'assinatura' => [
            'id' => 'escada',
            'h2' => 'Where a family home wears out first',
            'intro' => 'In a two-story family home, carpet wear follows the kids, the pets and the laundry basket. The same few paths get walked every day, and they gray long before the rest of the room. Leo starts where the wear is, so the busiest carpet gets the most attention.',
            'itens' => [
                [
                    'titulo' => 'The staircase',
                    'texto' => 'Every trip up and down lands on the same spot of each step, right at the front edge. Leo cleans stairs one step at a time and pre-treats that edge before extraction.',
                ],
                [
                    'titulo' => 'The upstairs landing',
                    'texto' => 'Where the stairs meet the bedrooms, everyone slows down and turns. That small square often looks darker than the hallway beyond it, so it gets pre-treated like the traffic lane it is.',
                ],
                [
                    'titulo' => 'The bonus room',
                    'texto' => 'Game nights, homework and snacks on the floor leave drink spills and crumbs ground into the carpet. Point out the spots you know about, and Leo will tell you which are likely to lift.',
                ],
                [
                    'titulo' => 'Kids’ bedrooms',
                    'texto' => 'The path from the door to the bed and the play corner wear first. Leo vacuums dry soil out before any water goes down, then extracts with hot water and rinses.',
                ],
                [
                    'titulo' => 'Where the dog sleeps',
                    'texto' => 'Pet hair, skin oils and the occasional accident build up in the dog’s favorite spot. Leo uses enzyme treatment when the spot calls for it and tells you up front what an old accident may leave behind.',
                ],
                [
                    'titulo' => 'The laundry path',
                    'texto' => 'The route from the bedrooms to the laundry room gets walked with full baskets every week. It is a quiet traffic lane most people forget to mention, so point it out in your photos.',
                ],
            ],
            'cta' => [
                'texto' => 'Quote My Stairs and Upstairs',
                'sms' => 'Hi Leo! I’m in Winter Garden. Can you quote my stairs, landing and upstairs bedrooms? Photos attached: ',
            ],
        ],
        'contexto' => [
            'h2' => 'From citrus town to a city of new neighborhoods',
            'paragrafos' => [
                'Through much of the 20th century, citrus defined Winter Garden’s economy, and Lake Apopka drew fishermen to town. Plant Street, where downtown began, now anchors a historic district of shops and cafés along the West Orange Trail.',
                'South of State Road 50, numerous large-scale communities have gone up in recent years, and the city borders Windermere and Horizon West to the south. Between the 2010 and 2020 censuses, its population grew by about 36 percent.',
                'Newer carpet collects soil in the same lanes as older carpet. The difference is that it hides it longer, until a stair or a landing suddenly looks a shade darker than the rest. A photo of those spots tells Leo where your cleaning should start.',
                'Busy households also tend to ask for more than one thing at once: stairs plus a sectional, or bedrooms plus a mattress. Put it all in one text, and Leo builds one quote with the final price confirmed before he starts.',
                'On the day, the work follows the same order in every room. Leo checks the fiber, vacuums out dry soil, pre-treats the lanes and spots, agitates, extracts with hot water and rinses. Before he leaves, he walks the stairs and rooms with you so you can see the result where it matters most.',
            ],
            'cta' => [
                'texto' => 'Bundle My Rooms in One Quote',
                'sms' => 'Hi Leo! I’m in Winter Garden and I’d like one quote for carpet plus a sofa or mattress. Here’s my list: ',
            ],
        ],
        'servicos_h2' => 'Services Winter Garden families put together',
        'servicos_intro' => 'Pick what you need, from the stairs to the family sectional. Everything is cleaned at your address, in one visit and one quote.',
        'servicos_destaque' => [
            ['slug' => 'carpet-cleaning', 'texto' => 'Stairs, landings, bedrooms and bonus rooms, with lanes pre-treated.'],
            ['slug' => 'pet-stain-odor-treatment', 'texto' => 'Enzymes when indicated, for the spot where the dog sleeps.'],
            ['slug' => 'couch-sectional-cleaning', 'texto' => 'The family sectional, cleaned with controlled moisture.'],
            ['slug' => 'mattress-cleaning', 'texto' => 'Kids’ and guest mattresses, low-moisture, with attention to odor.'],
        ],
        'avaliacoes_intro' => 'Customers mention carpets treated “to deal with pet hair” and a technician who was “very helpful and knowledgeable.”',
        'avaliacoes_escolhidas' => ['Luisa V.', 'William S.', 'Christian R.'],
        'bairros_proximos' => ['Windermere', 'Clermont', 'Apopka', 'Orlando'],
        'faq_h2' => 'Winter Garden questions from busy households',
        'faq' => [
            [
                'pergunta' => 'Do you clean carpeted stairs?',
                'resposta' => 'Yes. Stairs are cleaned one step at a time, with the front edge of each step pre-treated. Tell Leo how many steps there are and send a photo, since stairs are quoted along with the rest of the job.',
            ],
            [
                'pergunta' => 'When can the kids use their rooms again?',
                'resposta' => 'Drying depends on the carpet, the pad and the air in your home, so Leo does not promise a set time. He will tell you what to expect for your rooms and how to help them along.',
            ],
            [
                'pergunta' => 'There is a juice stain in the bonus room. Will it come out?',
                'resposta' => 'Many fresh spills lift well. Older or dyed stains may lighten without disappearing. Send a close-up, and Leo will tell you which is likely before you book.',
            ],
            [
                'pergunta' => 'Do the kids and the dog need to stay out of the way?',
                'resposta' => 'It helps to keep them out of the rooms being cleaned, mostly so nobody trips over the hose or walks on damp carpet. Leo will tell you when each room is ready again.',
            ],
            [
                'pergunta' => 'Do you serve Clermont and Apopka too?',
                'resposta' => 'Both are on our service-area list. If you are somewhere in between, text your ZIP code to check.',
            ],
            [
                'pergunta' => 'Can I get one price for several things?',
                'resposta' => 'Yes. Send the stairs, rooms, sofa and anything else in one text. Leo replies with one quote and confirms the final price with you before he starts.',
            ],
            [
                'pergunta' => 'We just moved in. Is now a good time to clean?',
                'resposta' => 'A move-in is a good moment, before furniture goes back over the traffic lanes. Text photos of the empty rooms, and Leo will quote them as they are.',
            ],
        ],
        'cta' => [
            'h2' => 'Text Leo your stairs and rooms for a Winter Garden quote',
            'texto' => 'Photos of the stairs, the upstairs rooms and any pieces you want cleaned are all Leo needs. He replies with a free quote and confirms the price before he starts. Or call (407) 473-8876.',
            'sms' => 'Hi Leo! I’d like a free quote for carpet cleaning in Winter Garden. Here are my rooms and stairs: ',
            'botao' => 'Get My Winter Garden Quote',
        ],
        'midia' => ['hero' => 'F03', 'contexto' => 'F04', 'video' => 'V03'],
        'fontes' => [
            'https://en.wikipedia.org/wiki/Winter_Garden,_Florida',
            'https://www.wintergardenvox.com/articles/census-shows-significant-population-growth-greater-racial-and-ethnic-diversity-in-the-region-from-ocoee-to-oakland',
        ],
    ],

    // ------------------------------------------------------------------ LAKE NONA
    'lake-nona' => [
        'nome' => 'Lake Nona',
        'prep' => 'in',
        'tipo' => 'regiao',
        'municipio' => 'Orlando',
        'titulo' => 'Carpet and sofa cleaning in Lake Nona that keeps a new home looking new',
        'meta' => [
            'title' => 'Carpet & Sofa Cleaning in Lake Nona, Orlando | BY LEO',
            'description' => 'Carpet, sofa and mattress cleaning in Lake Nona, Orlando, for newer homes and new furniture. Text Leo a photo for a free quote; price confirmed first.',
        ],
        'kicker' => 'Southeast Orlando, from Laureate Park to VillageWalk',
        'intro' => 'Lake Nona is a 17-square-mile community inside Orlando’s city limits, southeast of the airport. If your home or your sectional is new, the goal is simple: keep it looking that way. Leo cleans at your address, reads the care label before he starts, and you get the price by text first.',
        'beneficios' => [
            'Cleaning for newer carpet and furniture, before soil sets in',
            'Fabric checked against its care label first',
            'Free quote by text, price confirmed before work',
        ],
        'hero_botao' => [
            'texto' => 'Text Leo About My Lake Nona Home',
            'sms' => 'Hi Leo! I live in Lake Nona and I’d like a free quote for carpet and sofa cleaning. Photos attached: ',
        ],
        'angulo' => 'Comunidade planejada dentro de Orlando (17 mi², sudeste do aeroporto; Medical City, USTA; Laureate Park, VillageWalk; ZIPs 32827/32824) -> casa e móveis novos: primeira limpeza antes de a sujeira aparecer, tecido de alta performance pela etiqueta, cores claras, filhote e carpete novo.',
        'assinatura' => [
            'id' => 'casa-nova',
            'h2' => 'The first cleaning of a newer home',
            'intro' => 'New carpet looks clean for a while, even as grit builds up at the base of the fibers. By the time traffic lanes show, that grit has been grinding underfoot for months. Cleaning earlier is easier on the carpet, and these are the pieces Leo looks at first in a newer home.',
            'itens' => [
                [
                    'titulo' => 'Traffic lanes before they show',
                    'texto' => 'The path from the garage door to the kitchen and from the stairs to the bedrooms collects soil first. Leo vacuums out dry soil and pre-treats those lanes, even when they still look fine.',
                ],
                [
                    'titulo' => 'The new sectional',
                    'texto' => 'Performance fabrics, microfiber and polyester each come with their own care code. Leo reads the tag, tests a hidden spot and cleans with controlled moisture, so the cushions are not soaked.',
                ],
                [
                    'titulo' => 'Light colors',
                    'texto' => 'Cream and light gray carpets and sofas show every spill. Send a photo of any mark you have been living with, and Leo will tell you whether it is likely to lift.',
                ],
                [
                    'titulo' => 'Guest and kids’ mattresses',
                    'texto' => 'A low-moisture cleaning focused on the surface fabric and odor. Add the bed sizes to your text, and they go into the same quote.',
                ],
                [
                    'titulo' => 'A new puppy on new carpet',
                    'texto' => 'Accidents are easier to deal with early. Leo uses enzyme treatment when it is indicated, and a fresh spot usually responds better than one that has sat for months.',
                ],
                [
                    'titulo' => 'Dining chairs after the first dinner parties',
                    'texto' => 'Upholstered dining chairs collect spills one meal at a time, and light seat fabric shows every one. They are cleaned with controlled moisture and can join the same visit as the sofa.',
                ],
            ],
            'cta' => [
                'texto' => 'Plan My First Cleaning',
                'sms' => 'Hi Leo! I’m in Lake Nona and my home is fairly new. What should I clean first? Photos attached: ',
            ],
        ],
        'contexto' => [
            'h2' => 'A planned community inside the city of Orlando',
            'paragrafos' => [
                'Lake Nona lies within Orlando’s city limits, southeast of Orlando International Airport, and covers about 17 square miles. It is home to Lake Nona Medical City, which includes the UCF College of Medicine, and to the USTA National Campus.',
                'Neighborhoods here include Laureate Park and VillageWalk at Lake Nona, among others. When you text, add your neighborhood and your ZIP code, 32827 or 32824, and Leo will confirm the visit.',
                'Newer homes often come with newer fabrics. A performance fabric does not always behave like the one it replaced, and care labels on new pieces matter. Leo inspects every item first and tells you if the label calls for a different approach.',
                'The visit follows the same steps Leo uses everywhere. He checks the fiber, vacuums out dry soil, pre-treats lanes and spots, agitates, extracts with hot water and rinses. Sofas and mattresses get controlled moisture. At the end, you look over the result together.',
                'You get a free quote from your photos, and Leo confirms the final number with you before he starts. Carpet, sofa, chairs and mattresses can share one visit and one quote, so the whole home is on the same plan.',
            ],
            'cta' => [
                'texto' => 'Send Leo My Sofa Label',
                'sms' => 'Hi Leo! I’m in Lake Nona. Here’s a photo of my sofa and its care label. Can you clean it? ',
            ],
        ],
        'servicos_h2' => 'Services for newer Lake Nona homes',
        'servicos_intro' => 'Keep the carpet, the sofa and the beds on the same plan with one quote. Every service happens at your address in Lake Nona.',
        'servicos_destaque' => [
            ['slug' => 'carpet-cleaning', 'texto' => 'Traffic lanes pre-treated before they turn gray.'],
            ['slug' => 'couch-sectional-cleaning', 'texto' => 'New sectionals cleaned by their care label, with controlled moisture.'],
            ['slug' => 'upholstery-cleaning', 'texto' => 'Dining chairs, ottomans and headboards in the same visit.'],
            ['slug' => 'mattress-cleaning', 'texto' => 'Low-moisture cleaning for guest and kids’ beds.'],
        ],
        'avaliacoes_intro' => 'Customers say the technician “explained everything clearly before starting” and that their carpet and couch “smell amazing.”',
        'avaliacoes_escolhidas' => ['Daniele G.', 'Keishla G.', 'Zak S.'],
        'bairros_proximos' => ['Orlando', 'Kissimmee', 'Celebration'],
        'faq_h2' => 'Lake Nona questions about new homes and new furniture',
        'faq' => [
            [
                'pergunta' => 'Is Lake Nona part of Orlando?',
                'resposta' => 'Yes. Lake Nona sits inside Orlando’s city limits, in the southeast part of the city. Leo serves it along with the rest of Orlando.',
            ],
            [
                'pergunta' => 'My carpet is new. Does it need cleaning already?',
                'resposta' => 'Soil builds up at the base of the fibers before it shows on top, especially in traffic lanes. Send a photo of the busiest path in your home, and Leo will tell you honestly whether it is time.',
            ],
            [
                'pergunta' => 'Can you clean a performance-fabric sectional?',
                'resposta' => 'Usually. Leo reads the care label and tests a hidden spot first. If the label or the test says the fabric needs another approach, he tells you before he starts.',
            ],
            [
                'pergunta' => 'What should I do before Leo arrives?',
                'resposta' => 'Pick up small items, toys and anything fragile from the floor, and let him know about pets. Mention large furniture when you text, so the plan for each room is clear before the day.',
            ],
            [
                'pergunta' => 'Do you clean dining chairs and headboards?',
                'resposta' => 'Yes. Upholstered dining chairs, headboards and ottomans are cleaned with controlled moisture. Add them to your text with a photo of each.',
            ],
            [
                'pergunta' => 'Do you also serve Kissimmee and Celebration?',
                'resposta' => 'Yes. Kissimmee has its own page, and Celebration is on our service-area list. If you are unsure about your address, text your ZIP code.',
            ],
            [
                'pergunta' => 'How do I keep new carpet looking new between cleanings?',
                'resposta' => 'Vacuum the traffic lanes often, and blot spills right away with a clean white cloth instead of scrubbing, which spreads the stain. When a spot will not lift, text Leo a photo before reaching for a store-bought cleaner.',
            ],
            [
                'pergunta' => 'Do you clean homes near Medical City and the USTA campus?',
                'resposta' => 'Yes. Leo serves homes across Lake Nona. Add your neighborhood and ZIP code to your text, and he will confirm the visit.',
            ],
        ],
        'cta' => [
            'h2' => 'Keep the new home new, starting with one text',
            'texto' => 'Send photos of the carpet, the sofa and its care label, plus your neighborhood. Leo replies with a free quote and confirms the price before he starts. Or call (407) 473-8876.',
            'sms' => 'Hi Leo! I’d like a free quote in Lake Nona. My neighborhood and what I need cleaned: ',
            'botao' => 'Get My Lake Nona Quote',
        ],
        'midia' => ['hero' => 'F10', 'contexto' => 'F02', 'video' => 'V18'],
        'fontes' => [
            'https://en.wikipedia.org/wiki/Lake_Nona',
        ],
    ],
];
