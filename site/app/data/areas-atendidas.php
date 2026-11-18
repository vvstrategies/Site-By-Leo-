<?php
/**
 * Texto do hub /service-areas (B2, Frente C). Template: app/pages/areas-atendidas.php. Uso: data('areas-atendidas').
 * Fica fora de app/data/regioes.php porque todo consumidor daquele arquivo itera sobre as regiões.
 * Forma:
 *   'meta'          => ['title' => string, 'description' => string]
 *   'kicker'        => string
 *   'titulo'        => string  H1
 *   'intro'         => [string, ...]  parágrafos do topo
 *   'beneficios'    => [string, string, string]  OPCIONAL: 3 benefícios curtos com marcador, abaixo da intro
 *   'hero_botao'    => ['texto' => string, 'sms' => string]  OPCIONAL: botão principal da hero
 *   'como_funciona' => ['h2' => string, 'intro' => string, 'passos' => [['titulo' => string, 'texto' => string], ...]]
 *   'regioes'       => ['h2' => string, 'intro' => string, 'linhas' => [slug => string]]  uma linha por região (slugs de regioes.php)
 *   'demais'        => ['h2' => string, 'paragrafos' => [string, ...], 'cidades' => [string, ...]]
 *                      ('bairros_sp' do esqueleto saiu; o template usa ?? [])
 *   'faq'           => ['h2' => string, 'itens' => [['pergunta' => string, 'resposta' => string], ...]]  (visível + FAQPage)
 *   'cta'           => ['h2' => string, 'texto' => string, 'sms' => string, 'botao' => string]
 * SÓ FATOS DA FICHA. Cidades: só as listadas na FICHA (Leesburg, Melbourne, Tampa etc. ficam fora até o Leo confirmar).
 * Dr. Phillips e Celebration são comunidades não incorporadas, não cidades: o texto diz "cities and communities".
 */
return [
    'meta' => [
        'title' => 'Service Areas in Orlando & Kissimmee, FL | BY LEO',
        'description' => 'BY LEO cleans carpet, sofas, rugs and mattresses at your home in Orlando, Kissimmee, Winter Park, Windermere, Winter Garden and Lake Nona. Free quote.',
    ],
    'kicker' => 'At your address across Greater Orlando',
    'titulo' => 'Carpet and upholstery cleaning across Greater Orlando, at your door',
    'intro' => [
        'BY LEO comes to you. Leo cleans carpet, sofas and sectionals, area rugs and mattresses where they are, in homes across Orlando, Kissimmee and the cities around them. You text a photo, get a free quote and confirm the price before any work begins.',
        'Six areas have their own page, with what changes there and the questions people ask most. More cities and communities are listed further down. If yours is missing, text your ZIP code and Leo will tell you whether it is in range.',
    ],
    'beneficios' => [
        'Free quote by text from a photo',
        'Price confirmed before any work begins',
        'Cleaning done at your home, by appointment',
    ],
    'hero_botao' => [
        'texto' => 'Text Leo My ZIP Code',
        'sms' => 'Hi Leo! Do you serve my area? My ZIP code is: ',
    ],
    'como_funciona' => [
        'h2' => 'From one text to a clean room in four steps',
        'intro' => 'The steps are the same in every city, so you know what happens before Leo arrives.',
        'passos' => [
            [
                'titulo' => 'Text a photo',
                'texto' => 'Send a photo of each room or piece and your ZIP code. Add what bothers you most, like a stain, an odor or a gray traffic lane. For upholstery and rugs, a photo of the label helps.',
            ],
            [
                'titulo' => 'Get your quote',
                'texto' => 'Leo replies with a free quote. The final price is confirmed with you before he starts, so you agree to the number before any work begins.',
            ],
            [
                'titulo' => 'Leo cleans at your home',
                'texto' => 'He checks the fiber, vacuums out dry soil, pre-treats, agitates, extracts with hot water and rinses. Upholstery and mattresses get controlled moisture, and rugs get a colorfastness test first.',
            ],
            [
                'titulo' => 'A final check together',
                'texto' => 'Before he packs up, Leo goes over the result with you, piece by piece, and tells you what to expect while the rooms finish drying.',
            ],
        ],
    ],
    'regioes' => [
        'h2' => 'Pick your area and see what changes there',
        'intro' => 'Each page answers what matters in that place, from vacation homes in Kissimmee to heirloom rugs in Winter Park.',
        'linhas' => [
            'orlando' => 'Humid summers and many apartments: moisture kept in check and visits planned around building rules.',
            'kissimmee' => 'Family homes and vacation homes, with cleanings planned around checkout dates.',
            'winter-park' => 'Area rugs and fine fabrics, tested for colorfastness before cleaning.',
            'windermere' => 'Larger homes quoted room by room, with gate access sorted out ahead.',
            'winter-garden' => 'Stairs, bonus rooms and kids’ rooms, where family carpet wears first.',
            'lake-nona' => 'Newer homes and new furniture, cleaned before soil sets in.',
        ],
    ],
    'demais' => [
        'h2' => 'More places Leo serves around Orlando',
        'paragrafos' => [
            'These cities and communities are also in the service area. They do not have their own page yet, and the service is the same. You get a free quote by text, the price is confirmed first and the cleaning happens at your home.',
            'Not on the list? Text your ZIP code. Leo will tell you whether your address is in range before you go to the trouble of sending photos.',
        ],
        'cidades' => [
            'Dr. Phillips',
            'Celebration',
            'Maitland',
            'Clermont',
            'Altamonte Springs',
            'Casselberry',
            'Apopka',
            'Lake Mary',
            'Sanford',
            'Longwood',
        ],
    ],
    'faq' => [
        'h2' => 'Questions before your first booking',
        'itens' => [
            [
                'pergunta' => 'Do I have to bring anything to you?',
                'resposta' => 'No. Every cleaning happens at your address. Leo brings the equipment and cleans each piece where it is.',
            ],
            [
                'pergunta' => 'Is the quote free?',
                'resposta' => 'Yes. Text photos or call, and you get a free quote. You decide after you see the price, and the final number is confirmed before Leo starts.',
            ],
            [
                'pergunta' => 'Who will I be talking to?',
                'resposta' => 'Leo. Texts and calls to (407) 473-8876 go to him, so the person who quotes your job is the one you talk to about it.',
            ],
            [
                'pergunta' => 'What can you clean?',
                'resposta' => 'Carpet, upholstery, couches and sectionals, area rugs and mattresses, plus pet stain and odor treatment. Leather and vinyl are quoted only after Leo sees them.',
            ],
            [
                'pergunta' => 'Can every stain be removed?',
                'resposta' => 'Not every one, and Leo will tell you which before you book. Results depend on the fiber, what caused the stain and how long it has been there. A close-up photo is the best start.',
            ],
            [
                'pergunta' => 'My city is not listed. Can I still ask?',
                'resposta' => 'Yes. Text your ZIP code, and Leo will tell you whether your address is in range.',
            ],
        ],
    ],
    'cta' => [
        'h2' => 'Text Leo your ZIP code and a photo',
        'texto' => 'Tell Leo where you are and what needs cleaning. He replies with a free quote and confirms the price before he starts. Prefer to call? (407) 473-8876.',
        'sms' => 'Hi Leo! I found your service areas page. My ZIP code and what I need cleaned: ',
        'botao' => 'Text Leo for a Quote',
    ],
];
