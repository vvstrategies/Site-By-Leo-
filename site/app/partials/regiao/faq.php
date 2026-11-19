<?php /** Region and hub FAQ: uses the faq-painel component (simple list, no tabs). FAQPage JSON-LD is emitted in the head by the page (faq_schema=false).
 *  Vars: $r; optional $faq_h2 (plain text), $faq_itens. The city name in the title gets the gold highlight. */
$itens = $faq_itens ?? $r['faq'];
$h2 = $faq_h2 ?? ($r['faq_h2'] ?? 'Questions from homeowners ' . rg_com_prep($r));
$h2Html = e($h2);
$cidade = (string) ($r['nome'] ?? '');
if ($cidade !== '' && str_contains($h2, $cidade)) {
    $h2Html = preg_replace('/' . preg_quote(e($cidade), '/') . '/', '<strong class="font-bold text-azul">' . e($cidade) . '</strong>', $h2Html, 1);
}
partial('faq-painel', [
    'faq_id' => 'duvidas',
    'faq_itens' => $itens,
    'faq_kicker' => $cidade !== '' ? 'Common questions in ' . $cidade : 'Common questions',
    'faq_h2' => $h2Html,
    'faq_schema' => false,
    'faq_sms_msg' => $r['cta']['sms'] ?? SITE['mensagem_sms'],
]);
