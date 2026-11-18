<?php
/**
 * Seção: Impermeabilização (acordeão da Riveliny; cada item abre e troca o vídeo ao lado: V15, V16, V3) — dono: B2.
 * Layout D6 (sem vazios): cabeçalho (H2 + texto lado a lado em lg); linha vídeo + coluna (acordeão + "vale a pena" em lg)
 * com o vídeo esticado à altura da coluna; dois cartões de mesma altura; faixa final (ressalva + botões).
 * Textos: textos-home.php['impermeabilizacao'] (campos opcionais). CSS: secoes/impermeabilizacao.css.
 * JS: data-accordion / data-acc-imgs (app.js) alterna .is-ativa nos [data-acc-img]; modulos/video-preguicoso.js
 * toca só o vídeo do item ativo (data-video-slot), mp4 só via data-src.
 */
$t = data('textos-home')['impermeabilizacao'];
$itens = $t['itens'] ?? [];
$destaque = $t['destaque'] ?? '';
$titulo = e($t['titulo']);
if ($destaque !== '' && str_contains($t['titulo'], $destaque)) {
    $titulo = str_replace(e($destaque), '<strong class="font-bold">' . e($destaque) . '</strong>', $titulo);
}
$faz = $t['o_que_faz'] ?? null;
$durar = $t['como_durar'] ?? null;
$vale = $t['vale_a_pena'] ?? null;
$cta = $t['cta'] ?? null;
$botao = $t['botao'] ?? null;
$check = '<svg class="imp-cartao__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"/></svg>';
$relogio = '<svg class="imp-cartao__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';
?>
<section class="impermeabilizacao relative isolate overflow-hidden bg-azul-50" data-light aria-labelledby="impermeabilizacao-titulo">
  <div class="wrap section-y">
    <header class="m-centro mx-auto max-w-[700px] lg:mx-0 lg:grid lg:max-w-none lg:grid-cols-2 lg:items-end lg:gap-x-20 lg:text-left">
      <div>
        <?php if (!empty($t['kicker'])): ?><p class="t-eyebrow text-azul"><?= e($t['kicker']) ?></p><?php endif; ?>
        <h2 id="impermeabilizacao-titulo" class="t-h2 mt-3 text-navy" data-reveal="lines"><?= $titulo ?></h2>
      </div>
      <?php if (!empty($t['texto'])): ?><p class="mt-5 text-ink/72 lg:mt-0" data-reveal><?= e($t['texto']) ?></p><?php endif; ?>
    </header>

    <div class="mt-10 grid gap-6 md:grid-cols-[minmax(240px,300px)_minmax(0,1fr)] md:gap-8 lg:mt-14 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-14">
      <div class="impermeabilizacao__moldura relative" data-reveal="scale">
        <?php foreach ($itens as $k => $it):
            $v = midia($it['midia']);
            if (!$v) { continue; }
        ?>
          <div class="impermeabilizacao__slide absolute inset-0<?= $k === 0 ? ' is-ativa' : '' ?>" data-acc-img="<?= $k ?>" data-video-slot>
            <video class="h-full w-full object-cover" data-video-preguicoso muted loop playsinline preload="none" poster="<?= e(asset(ltrim($v['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($v['src'], '/'))) ?>" aria-label="<?= e($v['alt']) ?>" tabindex="-1" width="<?= (int) $v['w'] ?>" height="<?= (int) $v['h'] ?>"></video>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="flex min-w-0 flex-col justify-between gap-6">
        <div class="flex flex-col gap-3" data-accordion data-acc-imgs data-stagger>
          <?php foreach ($itens as $i => $it): ?>
            <div class="home-acc rounded-card border border-azul-100 bg-white transition-colors duration-300" data-accordion-item>
              <h3>
                <button type="button" class="flex min-h-[64px] w-full items-center justify-between gap-6 px-6 py-5 text-left md:px-8 lg:min-h-[80px]" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="acc-imp-<?= $i ?>" id="acc-imp-btn-<?= $i ?>">
                  <span class="t-h3"><?= e($it['titulo']) ?></span>
                  <?= icon('chevron', 'accordion__chevron h-[10px] w-[17px] flex-none') ?>
                </button>
              </h3>
              <div class="accordion__panel" id="acc-imp-<?= $i ?>" role="region" aria-labelledby="acc-imp-btn-<?= $i ?>">
                <p class="px-6 pb-7 text-ink/72 md:px-8"><?= e($it['texto']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if ($vale): ?>
          <div class="imp-vale hidden lg:block" data-reveal>
            <p class="t-h3 text-navy"><?= e($vale['pergunta']) ?></p>
            <p class="mt-2 text-ink/72"><?= e($vale['resposta']) ?></p>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($faz || $durar): ?>
      <div class="mt-8 grid items-stretch gap-5 lg:mt-12 lg:grid-cols-2 lg:gap-6" data-stagger="0.12">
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

    <?php if ($cta || $botao || !empty($t['ressalva']) || $vale): ?>
      <div class="imp-faixa mt-8 lg:mt-12" data-reveal>
        <div class="imp-faixa__texto">
          <?php if ($vale): ?>
            <div class="lg:hidden">
              <p class="t-h3 text-navy"><?= e($vale['pergunta']) ?></p>
              <p class="mt-2 text-ink/72"><?= e($vale['resposta']) ?></p>
            </div>
          <?php endif; ?>
          <?php if (!empty($t['ressalva'])): ?><p class="mt-4 text-sm text-ink/60 lg:mt-0"><?= e($t['ressalva']) ?></p><?php endif; ?>
        </div>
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
