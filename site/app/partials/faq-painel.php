<?php
/**
 * Componente FAQ com painel (D6) — dono: B3. CSS: secoes/faq.css (escopo .faq-painel). JS: modulos/faq.js.
 * Desktop (>=1024): lista de perguntas + painel de resposta de altura fixa (sem salto). Mobile: acordeão suave.
 * Várias instâncias por página são suportadas (ids e estado por $faq_id).
 *
 * Uso:  partial('faq-painel', ['faq_id' => 'duvidas', 'faq_itens' => [...], ...]);
 * Variáveis:
 *   $faq_itens  (obrigatória)  lista de ['pergunta' => string, 'resposta' => string] (texto puro; escapado aqui)
 *   $faq_id     (padrão 'faq') id da <section> e prefixo dos ids internos; único por instância na página
 *   $faq_kicker (padrão '')    sobretítulo (eyebrow)
 *   $faq_h2     (padrão 'Frequently asked questions') HTML do título JÁ escapado (aceita <strong class="font-bold text-azul">)
 *   $faq_texto  (padrão '')    parágrafo sob o título (só mobile; no desktop o texto do rodapé do painel o substitui)
 *   $faq_sms_msg (padrão mensagem padrão do site) mensagem do SMS; $faq_sms_texto (padrão SITE['cta_sms'])
 *   $faq_rodape_titulo (padrão 'Still have a question?'), $faq_rodape_texto (padrão '') frase sob o título do rodapé do painel
 *   $faq_selo   (padrão false) selo "5.0 on Google · N reviews" (só liga depois que o Leo confirmar a nota)
 *   $faq_schema (padrão false) emite JSON-LD FAQPage destas perguntas (use em UMA só instância por página)
 */
$faq_itens = $faq_itens ?? [];
if (!$faq_itens) {
    return;
}
$faq_id = $faq_id ?? 'faq';
$faq_kicker = $faq_kicker ?? '';
$faq_h2 = $faq_h2 ?? 'Frequently asked questions';
$faq_texto = $faq_texto ?? '';
$faq_sms_msg = $faq_sms_msg ?? SITE['mensagem_sms'];
$faq_sms_texto = $faq_sms_texto ?? SITE['cta_sms'];
$faq_rodape_titulo = $faq_rodape_titulo ?? 'Still have a question?';
$faq_rodape_texto = $faq_rodape_texto ?? '';
$faq_selo = $faq_selo ?? false;
$faq_schema = $faq_schema ?? false;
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
<section class="faq-painel relative isolate bg-white" id="<?= e($faq_id) ?>" data-light>
  <div class="wrap py-[72px] lg:py-[110px]">
    <div class="mx-auto max-w-[760px] text-center lg:mx-0 lg:max-w-[720px] lg:text-left">
      <?php if ($faq_kicker !== ''): ?><p class="t-eyebrow text-azul"><?= e($faq_kicker) ?></p><?php endif; ?>
      <span class="my-5 block h-[3px] w-10 bg-vermelho max-lg:mx-auto" aria-hidden="true"></span>
      <h2 class="t-h2 text-ink" data-reveal="lines"><?= $faq_h2 ?></h2>
      <?php if ($faq_texto !== ''): ?><p class="mt-5 max-w-[560px] text-ink/72 max-lg:mx-auto lg:hidden" data-reveal><?= e($faq_texto) ?></p><?php endif; ?>
    </div>
    <div class="mt-10 lg:mt-14 lg:grid lg:grid-cols-[1.25fr_1fr] lg:items-stretch lg:gap-10 xl:grid-cols-[6fr_5fr] xl:gap-12" data-faq="<?= e($faq_id) ?>">
      <div class="faq__lista flex flex-col gap-3" data-stagger>
        <?php foreach ($faq_itens as $i => $q): ?>
          <div class="faq__item rounded-card border border-azul/25 bg-white transition-colors duration-300" data-faq-item>
            <h3>
              <button type="button" class="faq__btn flex w-full items-center justify-between gap-5 px-5 py-5 text-left md:px-8 md:py-6 lg:px-6 lg:py-4" aria-expanded="false" aria-controls="<?= e($faq_id) ?>-p-<?= $i ?>" id="<?= e($faq_id) ?>-b-<?= $i ?>">
                <span class="t-h3 text-navy"><?= e($q['pergunta']) ?></span>
                <?= icon('chevron', 'accordion__chevron h-[10px] w-[17px] flex-none text-azul') ?>
              </button>
            </h3>
            <div class="faq__m lg:hidden" id="<?= e($faq_id) ?>-p-<?= $i ?>" role="region" aria-labelledby="<?= e($faq_id) ?>-b-<?= $i ?>">
              <div class="faq__m-in"><p class="px-5 pb-6 text-ink/72 md:px-8 md:pb-8"><?= e($q['resposta']) ?></p></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="faq__painel hidden lg:flex" data-reveal>
        <div class="faq__respostas">
          <?php foreach ($faq_itens as $i => $q): ?>
            <div class="faq__resposta" id="<?= e($faq_id) ?>-d-<?= $i ?>" role="region" aria-labelledby="<?= e($faq_id) ?>-b-<?= $i ?>" data-faq-resposta>
              <span class="faq__num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
              <p class="faq__pergunta mt-3 text-navy"><?= e($q['pergunta']) ?></p>
              <p class="faq__texto mt-4 text-ink/80"><?= e($q['resposta']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="faq__rodape">
          <?php if ($faq_selo): ?><p class="faq__prova"><span class="faq__estrelas" aria-hidden="true"><?php for ($k = 0; $k < 5; $k++): ?><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><?php endfor; ?></span><span><strong><?= e(SITE['nota_google']) ?> on Google</strong> · <?= (int) SITE['total_avaliacoes'] ?> reviews</span></p><?php endif; ?>
          <p class="t-h3 text-navy"><?= e($faq_rodape_titulo) ?></p>
          <?php if ($faq_rodape_texto !== ''): ?><p class="mt-2 text-ink/72"><?= e($faq_rodape_texto) ?></p><?php endif; ?>
          <div class="mt-5"><?= btn_sms($faq_sms_texto, ['msg' => $faq_sms_msg]) ?></div>
        </div>
      </div>
      <div class="mt-8 flex justify-center lg:hidden" data-reveal><?= btn_sms($faq_sms_texto, ['msg' => $faq_sms_msg]) ?></div>
    </div>
  </div>
  <?php if ($faq_schema): ?><script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script><?php endif; ?>
</section>
