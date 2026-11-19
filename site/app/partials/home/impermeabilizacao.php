<?php
/**
 * Seção-assinatura: extração com água quente (chave 'impermeabilizacao' mantida) — flex cards.
 * Layout: cabeçalho centralizado (kicker + H2); 5 painéis lado a lado (md+) ou empilhados (mobile):
 * o ativo cresce e mostra a mídia + ícone redondo + título + texto; os inativos viram faixas estreitas só com o ícone.
 * Abaixo, os dois cartões ("What extraction does" / "How to keep it clean longer") com a mesma largura do bloco
 * de painéis (vão central alinhado ao centro dele) e a faixa final (ressalva + botões).
 * Textos: textos-home.php['impermeabilizacao']['cards'] (titulo, texto, midia F##/V##, icone).
 * CSS: secoes/impermeabilizacao.css. JS: modulos/flex-cards.js (data-flex-cards; clique/teclado alternam .is-ativa).
 * Sem JS o 1º painel já vem aberto. Vídeos: modulos/video-preguicoso.js toca só o do painel ativo (data-video-slot).
 */
$t = data('textos-home')['impermeabilizacao'];
$cards = $t['cards'] ?? [];
$destaque = $t['destaque'] ?? '';
$titulo = e($t['titulo']);
if ($destaque !== '' && str_contains($t['titulo'], $destaque)) {
    $titulo = str_replace(e($destaque), '<strong class="font-bold">' . e($destaque) . '</strong>', $titulo);
}
$faz = $t['o_que_faz'] ?? null;
$durar = $t['como_durar'] ?? null;
$cta = $t['cta'] ?? null;
$botao = $t['botao'] ?? null;
$check = '<svg class="imp-cartao__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"/></svg>';
$relogio = '<svg class="imp-cartao__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';

// Glifos dos ícones redondos (traço, 24x24)
$glifos = [
    'spray' => '<path d="M8.5 10h5l1.5 3.5V20a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1v-6.5z"/><path d="M9.5 10V6.5h3.5l1.5 1.5"/><path d="M9.5 6.5H7.5"/><path d="M18 6h.01M20.5 4h.01M20.5 8h.01M18 10h.01"/>',
    'gotas' => '<path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"/><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"/>',
    'check' => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12.2 2.4 2.4 4.8-5"/>',
    'listras' => '<path d="M4 20 20 4"/><path d="M4 13 13 4"/><path d="M11 20l9-9"/>',
    'volta' => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
];
$glifo = fn (string $n) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ($glifos[$n] ?? $glifos['check']) . '</svg>';
?>
<section class="impermeabilizacao relative isolate overflow-hidden bg-azul-50" data-light aria-labelledby="impermeabilizacao-titulo">
  <div class="wrap section-y">
    <header class="mx-auto flex max-w-[760px] flex-col items-center text-center">
      <span class="mb-4 block h-[3px] w-10 rounded-full bg-vermelho" aria-hidden="true"></span>
      <?php if (!empty($t['kicker'])): ?><p class="t-eyebrow text-azul"><?= e($t['kicker']) ?></p><?php endif; ?>
      <h2 id="impermeabilizacao-titulo" class="t-h2 mt-3 text-navy" data-reveal="lines"><?= $titulo ?></h2>
    </header>

    <?php if ($cards): ?>
      <div class="fc mt-10 lg:mt-14" data-reveal>
        <ul class="fc__lista" data-flex-cards>
          <?php foreach ($cards as $i => $c):
              $m = midia($c['midia'] ?? '');
              $ativo = $i === 0;
              $idT = 'fc-titulo-' . $i;
              $idI = 'fc-info-' . $i;
          ?>
            <li class="fc__card<?= $ativo ? ' is-ativa' : '' ?>" data-fc-item data-video-slot>
              <div class="fc__midia" aria-hidden="true">
                <?php if ($m && !empty($m['poster'])): ?>
                  <video class="fc__img" data-video-preguicoso muted loop playsinline preload="none" poster="<?= e(asset(ltrim($m['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($m['src'], '/'))) ?>" tabindex="-1" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"></video>
                <?php elseif ($m): ?>
                  <?= img(preg_replace('/\.webp$/', '', ltrim($m['src'], '/')), $m['alt'], 'fc__img', ['sizes' => '(min-width: 768px) 700px, 100vw']) ?>
                <?php endif; ?>
              </div>
              <span class="fc__sombra" aria-hidden="true"></span>
              <button type="button" class="fc__btn" data-fc-btn aria-expanded="<?= $ativo ? 'true' : 'false' ?>" aria-controls="<?= $idI ?>" aria-labelledby="<?= $idT ?>"></button>
              <div class="fc__rotulo">
                <span class="fc__icone" aria-hidden="true"><?= $glifo($c['icone'] ?? '') ?></span>
                <h3 class="fc__titulo" id="<?= $idT ?>"><?= e($c['titulo']) ?></h3>
                <div class="fc__texto-wrap"><p class="fc__texto" id="<?= $idI ?>"><?= e($c['texto']) ?></p></div>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if ($faz || $durar): ?>
      <div class="fc-largura mt-8 grid items-stretch gap-5 lg:mt-10 lg:grid-cols-2 lg:gap-6" data-stagger="0.12">
        <?php if ($faz): ?>
          <article class="imp-cartao imp-cartao--azul">
            <h3 class="t-h3"><?= e($faz['titulo']) ?></h3>
            <ul class="imp-cartao__lista">
              <?php foreach ($faz['itens'] as $x): ?><li><?= $check ?><span><?= e($x) ?></span></li><?php endforeach; ?>
            </ul>
          </article>
        <?php endif; ?>
        <?php if ($durar): ?>
          <article class="imp-cartao imp-cartao--branco">
            <h3 class="t-h3"><?= e($durar['titulo']) ?></h3>
            <ul class="imp-cartao__lista">
              <?php foreach ($durar['itens'] as $x): ?><li><?= $relogio ?><span><?= e($x) ?></span></li><?php endforeach; ?>
            </ul>
          </article>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($cta || $botao || !empty($t['ressalva'])): ?>
      <div class="imp-faixa fc-largura mt-8 lg:mt-10" data-reveal>
        <?php if (!empty($t['ressalva'])): ?>
          <div class="imp-faixa__texto"><p class="text-sm text-ink/60"><?= e($t['ressalva']) ?></p></div>
        <?php endif; ?>
        <?php if ($cta || $botao): ?>
          <div class="imp-faixa__botoes">
            <?php if ($cta): ?><?= btn_sms($cta['texto'], ['msg' => $cta['mensagem'] ?? '']) ?><?php endif; ?>
            <?php if ($botao): ?><?= btn($botao['texto'], $botao['href'], ['tipo' => $cta ? 'secundario' : 'primario', 'class' => $cta ? 'btn--sobre-claro' : '']) ?><?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
