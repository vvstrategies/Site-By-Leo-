<?php
/**
 * Home — ordem das seções aprovada (ROTEIRO, D1). Uma linha por seção; cada seção é um
 * partial em app/partials/home/<secao>.php com CSS em assets/src/css/secoes/<secao>.css.
 * Menu (header) e rodapé vêm do layout. Só o orquestrador mexe nesta lista.
 */
$page = 'home';
$tMeta = data('textos-home')['meta'] ?? [];
$meta = [
    // o layout acrescenta " | PJ Higienização": tira a marca se o texto já a trouxer
    'title' => isset($tMeta['title']) ? preg_replace('/\s*\|\s*PJ Higieniza\x{00E7}\x{00E3}o\s*$/u', '', $tMeta['title']) : SITE['name'],
    'description' => $tMeta['description'] ?? 'Limpeza e impermeabilização de sofás, colchões, tapetes e estofados em Osasco e na Zona Oeste de São Paulo. Desde 2020, nota 5,0 no Google com 52 avaliações.',
];
$headerTema = 'escuro'; // hero branca (D4): texto escuro e logo colorida no topo
require APP . '/partials/layout-start.php';

secao('hero');                 // Hero (H)
secao('faixa-rolante');        // Faixa rolante: serviços e garantias (B1)
secao('antes-e-depois');       // Antes e depois, comparador Herbo 01 (B1) — logo abaixo da faixa (D5, pedido do usuário 16/11)
secao('cuidado-tecnico');      // Cuidado técnico em cada etapa, 3 pilares (B1)
secao('grade-servicos');       // Grade de serviços, Herbo 03 (B2)
secao('por-que-a-pj');         // Por que a PJ (B2)
secao('impermeabilizacao');    // Impermeabilização, acordeão (B2)
secao('quem-somos');           // Quem somos (B3)
secao('avaliacoes');           // Avaliações do Google, Herbo 02 (B4)
secao('galeria-antes-depois'); // Galeria de antes e depois, Herbo 05 (B4) — logo abaixo das avaliações (D6, 16/11)
secao('regioes');              // Regiões atendidas (B3)
secao('mural-videos');         // Mural de vídeos, Herbo 06 (B4)
secao('faq');                  // FAQ (B3)
secao('chamada-final');        // Chamada final (B3)

require APP . '/partials/layout-end.php';
