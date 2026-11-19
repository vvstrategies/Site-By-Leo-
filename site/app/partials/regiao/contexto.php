<?php /** Local context: full-width Riveliny row (same classes as the home pillars, secoes/cuidado-tecnico.css):
 *  approved photo bleeding into the left half (no radius/shadow, parallax), text on the off-white half. Vars: $r.
 *  Tone of the text half and prose alignment: pages/regiao.css (.rg-meia). */
$m = midia($r['midia']['contexto']);
?>
<section class="rg-meia" data-light aria-labelledby="rg-contexto">
  <article class="cuidado-tecnico__pilar">
    <?php if ($m): ?>
      <div class="cuidado-tecnico__foto" data-parallax-root>
        <img src="<?= e(asset(ltrim($m['src'], '/'))) ?>"<?php if (!empty($m['sm'])): ?> srcset="<?= e(asset(ltrim($m['sm'], '/'))) ?> 800w, <?= e(asset(ltrim($m['src'], '/'))) ?> <?= (int) $m['w'] ?>w" sizes="(min-width: 1024px) 51vw, 100vw"<?php endif; ?> alt="<?= e($m['alt']) ?>" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"
             style="object-position: 50% 45%" loading="lazy" decoding="async" data-parallax="0.12">
      </div>
    <?php endif; ?>
    <div class="cuidado-tecnico__texto">
      <div class="m-centro w-full max-w-[560px]">
        <div data-stagger>
          <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="h-[5px] w-[169px]">
          <h2 id="rg-contexto" class="t-h2 mt-6 text-navy"><?= e($r['contexto']['h2'] ?? 'About ' . $r['nome']) ?></h2>
        </div>
        <div class="rg-prosa" data-reveal>
          <?php foreach ($r['contexto']['paragrafos'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
        </div>
        <?php if (!empty($r['contexto']['cta']['texto'])): ?>
          <div class="rg-secao__acao rg-secao__acao--esq" data-reveal data-delay="0.4"><?= btn_sms($r['contexto']['cta']['texto'], ['msg' => $r['contexto']['cta']['sms'] ?? $r['cta']['sms']]) ?></div>
        <?php endif; ?>
      </div>
    </div>
  </article>
</section>
