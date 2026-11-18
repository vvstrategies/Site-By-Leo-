<?php /** Region and hub FAQ: uses the faq-painel component. FAQPage JSON-LD is emitted in the head by the page (faq_schema=false).
 *  Vars: $r; optional $faq_h2 (plain text), $faq_itens. */
$itens = $faq_itens ?? $r['faq'];
$h2 = $faq_h2 ?? ($r['faq_h2'] ?? 'Questions from homeowners ' . rg_com_prep($r));
partial('faq-painel', [
    'faq_id' => 'duvidas',
    'faq_itens' => $itens,
    'faq_h2' => e($h2),
    'faq_schema' => false,
    'faq_sms_msg' => $r['cta']['sms'] ?? SITE['mensagem_sms'],
]);
