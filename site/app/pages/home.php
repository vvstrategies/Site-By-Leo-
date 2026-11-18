<?php
/**
 * Home — ordem das seções aprovada (ROTEIRO, D1). Uma linha por seção; cada seção é um
 * partial em app/partials/home/<secao>.php com CSS em assets/src/css/secoes/<secao>.css.
 * Menu (header) e rodapé vêm do layout. Só o orquestrador mexe nesta lista.
 */
$page = 'home';
$tMeta = data('textos-home')['meta'] ?? [];
$meta = [
    // o layout acrescenta " | BY LEO": tira a marca se o texto já a trouxer
    'title' => isset($tMeta['title']) ? preg_replace('/\s*\|\s*BY LEO\s*$/u', '', $tMeta['title']) : SITE['name'],
    'description' => $tMeta['description'] ?? 'Carpet, upholstery, sectional, area rug and mattress cleaning at your home in Orlando, Kissimmee and Greater Orlando, FL. Text Leo for a free quote.',
];
// B1b: duas variantes do hero (?hero=branco | ?hero=escuro); a escolha do checkpoint remove a outra.
$heroVariante = (($_GET['hero'] ?? 'branco') === 'escuro') ? 'escuro' : 'branco';
$headerTema = $heroVariante === 'branco' ? 'escuro' : 'claro'; // 'escuro' = texto preto e logo preta (fundo claro)
require APP . '/partials/layout-start.php';

secao('hero', ['heroVariante' => $heroVariante]);                 // Hero (H)
// Seções abaixo ficam desligadas até o B3 (copy EN e mídia F01–F21/V01–V22 novas):
// B3: secao('faixa-rolante');        // Faixa rolante: serviços e garantias (B1)
// B3: secao('antes-e-depois');       // Antes e depois, comparador Herbo 01 (B1) — logo abaixo da faixa (D5, pedido do usuário 16/11)
// B3: secao('cuidado-tecnico');      // Cuidado técnico em cada etapa, 3 pilares (B1)
// B3: secao('grade-servicos');       // Grade de serviços, Herbo 03 (B2)
// B3: secao('por-que-a-pj');         // Por que a PJ (B2)
// B3: secao('impermeabilizacao');    // Impermeabilização, acordeão (B2)
// B3: secao('quem-somos');           // Quem somos (B3)
// B3: secao('avaliacoes');           // Avaliações do Google, Herbo 02 (B4)
// B3: secao('galeria-antes-depois'); // Galeria de antes e depois, Herbo 05 (B4) — logo abaixo das avaliações (D6, 16/11)
// B3: secao('regioes');              // Regiões atendidas (B3)
// B3: secao('mural-videos');         // Mural de vídeos, Herbo 06 (B4)
// B3: secao('faq');                  // FAQ (B3)
// B3: secao('chamada-final');        // Chamada final (B3)

require APP . '/partials/layout-end.php';
