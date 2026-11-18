<?php
/**
 * Texto do hub /areas-atendidas (redator W2, Fase 2; passada de conversão CW-regiões, 16/11/2026). Template: P3 (Fase 3).
 * Uso: data('areas-atendidas').
 * Fica fora de app/data/regioes.php porque todo consumidor daquele arquivo itera sobre as regiões.
 * Forma:
 *   'meta'          => ['title' => string, 'description' => string]
 *   'kicker'        => string
 *   'titulo'        => string  H1
 *   'intro'         => [string, ...]  parágrafos do topo
 *   'beneficios'    => [string, string, string]  OPCIONAL (novo): 3 benefícios curtos com marcador, abaixo da intro (como nas regiões).
 *   'hero_botao'    => ['texto' => string, 'whatsapp' => string]  OPCIONAL (novo): botão principal da hero. Sem ele, usa cta.whatsapp.
 *   'como_funciona' => ['h2' => string, 'intro' => string, 'passos' => [['titulo' => string, 'texto' => string], ...]]
 *   'regioes'       => ['h2' => string, 'intro' => string, 'linhas' => [slug => string]]  uma linha por região
 *                      (slugs de app/data/regioes.php; o template monta o link com url_regiao($slug) e o nome de lá)
 *   'demais'        => ['h2' => string, 'paragrafos' => [string, ...], 'cidades' => [string, ...], 'bairros_sp' => [string, ...]]
 *   'faq'           => ['h2' => string, 'itens' => [['pergunta' => string, 'resposta' => string], ...]]  OPCIONAL (novo):
 *                      objeções gerais de atendimento (visível + FAQPage no JSON-LD). Fica antes do CTA final.
 *   'cta'           => ['h2' => string, 'texto' => string, 'whatsapp' => string, 'botao' => string (OPCIONAL, novo)]
 * SÓ FATOS REAIS. Números da PJ permitidos: 5,0 no Google, 52 avaliações, desde 2020.
 * Barueri, Alphaville, Santana de Parnaíba e Granja Viana são cidades vizinhas, nunca "Zona Oeste".
 */
return [
    'meta' => [
        'title' => 'Áreas atendidas: Osasco e Zona Oeste de SP',
        'description' => 'Veja onde a PJ higieniza sofás, colchões e tapetes a domicílio: Osasco, cidades vizinhas como Barueri e a Zona Oeste de SP, com orçamento sem custo e nota 5,0.',
    ],
    'kicker' => 'Atendimento no seu endereço, de segunda a sábado',
    'titulo' => 'Higienização de estofados a domicílio em Osasco, cidades vizinhas e Zona Oeste de SP',
    'intro' => [
        'O serviço vai até o estofado. A PJ Higienização sai do Rochdale, em Osasco, e desde 2020 atende na casa ou na empresa do cliente: limpa e impermeabiliza sofás, colchões, cadeiras, tapetes, carpetes, persianas e cortinas no lugar onde estão, com lona no chão e o tecido testado antes.',
        'Atendemos Osasco inteira, as cidades vizinhas e a Zona Oeste da capital. Endereço fora da lista? Mande o CEP: outras regiões são atendidas sob consulta.',
    ],
    'beneficios' => [
        'Orçamento sem custo pelo WhatsApp, a partir das fotos',
        'Portaria e elevador combinados com antecedência',
        'Nota 5,0 no Google, nas 52 avaliações de clientes',
    ],
    'hero_botao' => ['texto' => 'Atendem o meu endereço?', 'whatsapp' => 'Olá! Vi as áreas atendidas no site. Vocês atendem o meu endereço? Meu CEP é: '],
    'como_funciona' => [
        'h2' => 'Do WhatsApp à sala em ordem, em quatro passos',
        'intro' => 'Tudo é combinado antes, para a visita render e ninguém ser pego de surpresa no dia.',
        'passos' => [
            ['titulo' => 'Você manda fotos pelo WhatsApp', 'texto' => 'Conte o bairro, quais peças quer limpar e, se puder, mande uma foto de cada uma e da etiqueta do tecido. Com isso, o orçamento sem custo já sai próximo do real.'],
            ['titulo' => 'Combinamos dia, horário e acesso', 'texto' => 'A agenda vai de segunda a sábado, entre 8h e 19h. Em condomínio ou prédio, acertamos portaria e elevador antes da data, para a equipe não ficar esperando na entrada.'],
            ['titulo' => 'A equipe chega com o equipamento', 'texto' => 'O sofá não sai do lugar. Protegemos o piso, testamos o produto num ponto escondido e fazemos aspiração, escovação e extração, com produtos biodegradáveis e não tóxicos.'],
            ['titulo' => 'Você recebe a sala em ordem', 'texto' => 'Ao terminar, organizamos o ambiente e explicamos como ventilar e em que momento a peça pode voltar ao uso. Se fizer sentido, falamos da impermeabilização para proteger o tecido daí em diante.'],
        ],
    ],
    'regioes' => [
        'h2' => 'Encontre a sua região e veja o que muda no atendimento',
        'intro' => 'Onze regiões têm página própria, com o que muda na visita e as dúvidas de quem mora ali: da portaria do residencial ao prédio em ladeira e ao cheiro de umidade da casa antiga.',
        'linhas' => [
            'alphaville' => 'Portaria acertada antes e a casa inteira, da sala à área gourmet, num pedido só.',
            'granja-viana' => 'Quintal e cachorro em casa: pelo, terra e cheiro de bicho tratados no sofá.',
            'presidente-altino' => 'O encardido do sofá que faz de tudo, limpo por uma empresa da mesma cidade.',
            'barueri' => 'Casa ou empresa, com horário que não para a família nem o escritório.',
            'vila-leopoldina' => 'Impermeabilização do sofá novo enquanto o tecido ainda está limpo.',
            'pinheiros' => 'Home office sem pausa, com sofá, cadeira e persiana limpos um cômodo por vez.',
            'osasco' => 'A cidade da PJ, atendida inteira, com conversa direta com quem faz.',
            'lapa' => 'Cheiro de umidade e secagem caprichada no sofá da casa antiga.',
            'alto-de-pinheiros' => 'Todos os estofados da casa grande, com levantamento cômodo por cômodo.',
            'perdizes' => 'Ladeira, portaria remota e elevador pequeno acertados antes da visita.',
            'santana-de-parnaiba' => 'Cuidado de casarão tombado no centro histórico e nos condomínios.',
        ],
    ],
    'demais' => [
        'h2' => 'Mora em outro bairro? Pergunte pelo CEP',
        'paragrafos' => [
            'Além das regiões acima, atendemos outras cidades vizinhas de Osasco e os demais bairros da Zona Oeste da capital. Mande o endereço com CEP pelo WhatsApp e respondemos se o atendimento está dentro da nossa área ou se é sob consulta.',
            'Vale perguntar mesmo que o bairro pareça longe. Muita gente diz o bairro de um jeito e o CEP registra outro, e é ele que tira a dúvida de vez. Se der para atender, a mesma conversa já traz o orçamento das peças.',
        ],
        'cidades' => ['Carapicuíba', 'Jandira', 'Itapevi'],
        'bairros_sp' => ['Jaguaré', 'Rio Pequeno', 'Vila Madalena', 'Pompeia', 'Barra Funda', 'Água Branca', 'Jaguara'],
    ],
    'faq' => [
        'h2' => 'Dúvidas de quem vai chamar a PJ pela primeira vez',
        'itens' => [
            ['pergunta' => 'Preciso levar o sofá até vocês?', 'resposta' => 'Não. Todo serviço acontece no seu endereço: a equipe sai da base no Rochdale, em Osasco, e limpa a peça onde ela está. Só pedimos espaço em volta do estofado e uma tomada por perto.'],
            ['pergunta' => 'O orçamento tem custo?', 'resposta' => 'Não tem. Mande pelo WhatsApp o bairro, o que quer limpar e fotos das peças, de preferência com a etiqueta do tecido. Com isso, o orçamento sai próximo do real e você decide depois de ver o valor.'],
            ['pergunta' => 'Barueri, Alphaville e Granja Viana entram na área?', 'resposta' => 'Entram. Ficam fora da capital, como cidades e regiões vizinhas de Osasco, e cada uma tem página própria aqui no site. O mesmo vale para Santana de Parnaíba.'],
            ['pergunta' => 'Meu condomínio tem regras para prestador. Isso atrapalha?', 'resposta' => 'Não atrapalha. Na véspera, você recebe pelo WhatsApp os dados que a portaria pede para a liberação, e a gente combina o elevador de serviço com a portaria. Assim, a entrada no dia é rápida.'],
            ['pergunta' => 'Vocês atendem empresas também?', 'resposta' => 'Atendemos residências e empresas desde 2020: cadeiras de escritório, sofá de recepção, carpete e persianas. Quando ajuda, a limpeza fica para o sábado, com o escritório vazio.'],
            ['pergunta' => 'Nunca contratei a PJ. Por onde começo a confiar?', 'resposta' => 'Pelas avaliações do Google. São 52, todas com nota cinco, e muitos comentários usam palavras como recomendo, profissional e atencioso. Vale ler algumas antes de chamar.'],
        ],
    ],
    'cta' => [
        'h2' => 'Mande as fotos das peças e receba o orçamento sem custo',
        'texto' => 'Diga o bairro e o que quer limpar. Respondemos no horário de atendimento, de segunda a sábado, com o valor e os dias disponíveis. As 52 avaliações no Google dão nota 5,0 à PJ. WhatsApp (11) 99402-4408.',
        'whatsapp' => 'Olá! Vi as áreas atendidas no site e quero um orçamento. Meu bairro é: ',
        'botao' => 'Quero meu orçamento sem custo',
    ],
];
