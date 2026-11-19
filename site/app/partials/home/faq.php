<?php
/**
 * Seção: FAQ da home. Usa o componente partials/faq-painel.php (ver interface no topo dele).
 * Textos: app/data/textos-home.php['faq'] (cada pergunta tem 'grupo' = aba).
 */
$t = data('textos-home')['faq'] ?? [];
if (empty($t['perguntas'])) {
    return;
}
$titulo = $t['titulo'] ?? 'Frequently asked questions';
$dest = $t['destaque'] ?? '';
$h2 = e($titulo);
if ($dest !== '' && str_contains($titulo, $dest)) {
    $h2 = str_replace(e($dest), '<strong class="font-bold text-azul">' . e($dest) . '</strong>', $h2);
}
partial('faq-painel', [
    'faq_id' => 'duvidas',
    'faq_kicker' => $t['kicker'] ?? '',
    'faq_h2' => $h2,
    'faq_texto' => $t['apoio'] ?? '',
    'faq_rodape_texto' => $t['texto'] ?? '',
    'faq_itens' => $t['perguntas'],
    'faq_sms_texto' => $t['botao']['texto'] ?? SITE['cta_sms'],
    'faq_sms_msg' => $t['botao']['mensagem'] ?? 'Hi Leo! I have a question about cleaning.',
    'faq_schema' => true,
]);
