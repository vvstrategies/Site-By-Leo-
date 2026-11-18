<?php /** FAQ da região e do hub: usa o componente faq-painel (B3). O FAQPage JSON-LD sai no head pela página (faq_schema=false).
 *  Vars: $r; opcionais $faq_h2 (texto puro), $faq_itens. */
$itens = $faq_itens ?? $r['faq'];
$h2 = $faq_h2 ?? ($r['faq_h2'] ?? 'Questions from homeowners ' . rg_com_prep($r));
partial('faq-painel', [
    'faq_id' => 'duvidas',
    'faq_itens' => $itens,
    'faq_h2' => e($h2),
    'faq_schema' => false,
    'faq_sms_msg' => $r['cta']['sms'] ?? SITE['mensagem_sms'],
]);
