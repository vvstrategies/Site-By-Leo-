<?php
/**
 * Seção: Cuidado técnico em cada etapa (3 pilares; o 3º = "Precisão Técnica" da Riveliny:
 * foto vertical 4:5 em caixa vertical, alternando lado) — dono: B1/B3a.
 * Textos: textos-home.php['cuidado-tecnico']; fotos: midia.php. CSS: secoes/cuidado-tecnico.css.
 * Recorte por foto: 'pos' (object-position). Temas: claro, suave (azul-50), azul (único bloco de contraste).
 */
$t = data('textos-home')['cuidado-tecnico'];
$layout = [
    ['tema' => 'claro', 'lado' => 'img-esq', 'pos' => '50% 50%'],
    ['tema' => 'suave', 'lado' => 'img-dir', 'pos' => '50% 50%'],
    ['tema' => 'azul',  'lado' => 'img-esq', 'pos' => '50% 50%'], // tema 'azul' = dourado claro (sem faixa escura)
];
$partes = $t['destaque'] !== '' && str_contains($t['titulo'], $t['destaque'])
    ? explode($t['destaque'], $t['titulo'], 2) : null;
?>
<section class="cuidado-tecnico relative bg-white">
  <div class="cuidado-tecnico__topo"><div class="wrap section-y text-center">
    <h2 class="t-h2 mx-auto max-w-[680px] text-navy" data-reveal="lines">
      <?php if ($partes): ?><strong class="font-bold"><?= e($t['destaque']) ?></strong><?= e($partes[1]) ?>
      <?php else: ?><?= e($t['titulo']) ?><?php endif; ?>
    </h2>
    <p class="mx-auto mt-6 max-w-[620px] text-ink/80" data-reveal><?= e($t['subtitulo']) ?></p>
  </div></div>

  <div class="relative">
    <?php foreach ($t['pilares'] as $i => $p):
        $m = midia($p['midia']);
        $l = $layout[$i];
        $imgDir = $l['lado'] === 'img-dir';
    ?>
      <article class="cuidado-tecnico__pilar cuidado-tecnico__pilar--<?= $l['tema'] ?>">
        <div class="wrap cuidado-tecnico__grade<?= $imgDir ? ' cuidado-tecnico__grade--inversa' : '' ?>">
          <div class="cuidado-tecnico__foto relative overflow-hidden" data-reveal="scale">
            <img src="<?= e(asset(ltrim($m['src'], '/'))) ?>"<?php if (!empty($m['sm'])): ?> srcset="<?= e(asset(ltrim($m['sm'], '/'))) ?> 800w, <?= e(asset(ltrim($m['src'], '/'))) ?> <?= (int) $m['w'] ?>w" sizes="(min-width: 1024px) 440px, 90vw"<?php endif; ?> alt="<?= e($m['alt']) ?>" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"
                 class="absolute inset-0 h-full w-full object-cover" style="object-position: <?= e($l['pos']) ?>" loading="lazy" decoding="async">
          </div>
          <div class="cuidado-tecnico__texto">
            <div class="m-centro w-full max-w-[540px]" data-stagger>
              <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="h-[5px] w-[169px]">
              <?php if (!empty($p['objecao'])): ?><p class="cuidado-tecnico__eyebrow t-eyebrow mt-6"><?= e($p['objecao']) ?></p><?php endif; ?>
              <h3 class="t-h2 mt-3 font-bold"><?= e($p['titulo']) ?></h3>
              <p class="cuidado-tecnico__p mt-5"><?= e($p['texto']) ?></p>
            </div>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php if (!empty($t['cta'])): ?>
    <div class="wrap cuidado-tecnico__cta text-center"><?= btn_sms($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? '']) ?></div>
  <?php endif; ?>
</section>
