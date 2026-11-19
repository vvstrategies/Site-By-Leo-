<?php
/**
 * Componente FAQ (estilo Herbo Clean): bloco único em coluna larga, abas por assunto e acordeão com hairlines.
 * CSS: secoes/faq.css (escopo .faq-painel). JS: modulos/faq.js. Várias instâncias por página (ids por $faq_id).
 * Sem JS: abas escondidas, cada grupo ganha um subtítulo e todas as respostas ficam visíveis.
 *
 * Uso:  partial('faq-painel', ['faq_id' => 'duvidas', 'faq_itens' => [...], ...]);
 * Variáveis:
 *   $faq_itens  (obrigatória)  lista de ['pergunta' => string, 'resposta' => string, 'grupo' => string opcional] (texto puro)
 *              Abas aparecem só com 2+ grupos distintos (ordem = primeira aparição; item sem grupo vai para "More questions").
 *   $faq_id     (padrão 'faq') id da <section> e prefixo dos ids internos; único por instância na página
 *   $faq_kicker (padrão 'Common questions') sobretítulo (filete dourado + caixa-alta)
 *   $faq_h2     (padrão 'Frequently asked questions') HTML do título JÁ escapado (aceita <strong class="font-bold text-azul">)
 *   $faq_texto  (padrão '')    linha de apoio sob o título
 *   $faq_sms_msg (padrão mensagem padrão do site) mensagem do SMS; $faq_sms_texto (padrão SITE['cta_sms'])
 *   $faq_rodape_texto (padrão frase "Did not find yours? ...") frase do rodapé, ao lado do botão de SMS
 *   $faq_schema (padrão false) emite JSON-LD FAQPage destas perguntas (use em UMA só instância por página)
 */
$faq_itens = array_values($faq_itens ?? []);
if (!$faq_itens) {
    return;
}
$faq_id = $faq_id ?? 'faq';
$faq_kicker = ($faq_kicker ?? '') !== '' ? $faq_kicker : 'Common questions';
$faq_h2 = $faq_h2 ?? 'Frequently asked questions';
$faq_texto = $faq_texto ?? '';
$faq_sms_msg = $faq_sms_msg ?? SITE['mensagem_sms'];
$faq_sms_texto = $faq_sms_texto ?? SITE['cta_sms'];
$faq_rodape_texto = ($faq_rodape_texto ?? '') !== '' ? $faq_rodape_texto : 'Did not find yours? Text Leo your question, with a photo if it helps, and he will answer you directly.';
$faq_schema = $faq_schema ?? false;

// Grupos (abas): ordem de primeira aparição
$grupos = [];
foreach ($faq_itens as $i => $q) {
    $g = trim((string) ($q['grupo'] ?? ''));
    $grupos[$g !== '' ? $g : 'More questions'][] = $i;
}
$comAbas = count($grupos) >= 2;
if (!$comAbas) {
    $grupos = ['' => array_keys($faq_itens)];
}
$slug = static fn (string $s, int $n): string => trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-') ?: "g$n";

$ld = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn (array $q): array => [
        '@type' => 'Question',
        'name' => $q['pergunta'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q['resposta']],
    ], $faq_itens),
];
?>
<section class="faq-painel relative isolate bg-white" id="<?= e($faq_id) ?>" aria-labelledby="<?= e($faq_id) ?>-titulo" data-light>
  <div class="wrap py-[72px] lg:py-[110px]">
    <div class="faq__bloco" data-faq="<?= e($faq_id) ?>">
      <header class="faq__cab">
        <span class="faq__filete" aria-hidden="true"></span>
        <p class="t-eyebrow text-azul"><?= e($faq_kicker) ?></p>
        <h2 id="<?= e($faq_id) ?>-titulo" class="t-h2 mt-3 text-ink" data-reveal="lines"><?= $faq_h2 ?></h2>
        <?php if ($faq_texto !== ''): ?><p class="faq__apoio"><?= e($faq_texto) ?></p><?php endif; ?>
      </header>

      <div class="faq__corpo" data-reveal>
        <?php if ($comAbas): ?>
          <div class="faq__abas-trilho">
            <div class="faq__abas" role="tablist" aria-label="Question topics" hidden data-faq-abas>
              <?php $n = 0; foreach ($grupos as $g => $_): $gs = $slug($g, $n); ?>
                <button type="button" class="faq__aba" role="tab" id="<?= e("$faq_id-aba-$gs") ?>" aria-controls="<?= e("$faq_id-grupo-$gs") ?>" aria-selected="<?= $n === 0 ? 'true' : 'false' ?>" tabindex="<?= $n === 0 ? '0' : '-1' ?>" data-faq-aba><?= e($g) ?></button>
              <?php $n++; endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <div class="faq__paineis" data-faq-paineis>
          <?php $n = 0; foreach ($grupos as $g => $idx): $gs = $slug($g, $n); ?>
            <div class="faq__grupo" id="<?= e("$faq_id-grupo-$gs") ?>"<?php if ($comAbas): ?> role="tabpanel" aria-labelledby="<?= e("$faq_id-aba-$gs") ?>"<?php endif; ?> data-faq-grupo>
              <?php if ($comAbas): ?><p class="faq__grupo-titulo"><?= e($g) ?></p><?php endif; ?>
              <?php foreach ($idx as $i): $q = $faq_itens[$i]; ?>
                <div class="faq__q" data-faq-item>
                  <h3 class="faq__q-h">
                    <button type="button" class="faq__q-btn" aria-expanded="true" aria-controls="<?= e("$faq_id-p-$i") ?>" id="<?= e("$faq_id-b-$i") ?>">
                      <span class="faq__q-txt"><?= e($q['pergunta']) ?></span>
                      <span class="faq__mais" aria-hidden="true"></span>
                    </button>
                  </h3>
                  <div class="faq__r" id="<?= e("$faq_id-p-$i") ?>" role="region" aria-labelledby="<?= e("$faq_id-b-$i") ?>">
                    <div class="faq__r-in"><p><?= e($q['resposta']) ?></p></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php $n++; endforeach; ?>
        </div>

        <div class="faq__rodape">
          <p><?= e($faq_rodape_texto) ?></p>
          <?= btn_sms($faq_sms_texto, ['msg' => $faq_sms_msg]) ?>
        </div>
      </div>
    </div>
  </div>
  <?php if ($faq_schema): ?><script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script><?php endif; ?>
</section>
