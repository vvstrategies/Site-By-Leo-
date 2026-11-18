<?php
/**
 * Seção: FAQ da home — dono: B3. Usa o componente partials/faq-painel.php (ver interface no topo dele).
 * Textos: app/data/textos-home.php['faq'].
 */
$t = data('textos-home')['faq'] ?? [];
if (empty($t['perguntas'])) {
    return;
}
$titulo = $t['titulo'] ?? 'Perguntas frequentes';
$dest = $t['destaque'] ?? '';
$h2 = e($titulo);
if ($dest !== '' && str_contains($titulo, $dest)) {
    $h2 = str_replace(e($dest), '<strong class="font-bold text-azul">' . e($dest) . '</strong>', $h2);
}
partial('faq-painel', [
    'faq_id' => 'duvidas',
    'faq_kicker' => $t['kicker'] ?? '',
    'faq_h2' => $h2,
    'faq_texto' => $t['texto'] ?? '',
    'faq_rodape_texto' => trim((string) preg_replace('/^Não achou a sua\?\s*/u', '', $t['texto'] ?? '')),
    'faq_itens' => $t['perguntas'],
    'faq_wa_texto' => $t['botao']['texto'] ?? 'Perguntar no WhatsApp',
    'faq_wa_msg' => $t['botao']['mensagem'] ?? 'Olá! Tenho uma dúvida sobre a higienização.',
    'faq_schema' => true,
]);
