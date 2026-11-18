<?php
/**
 * Seção: Cuidado técnico em cada etapa (3 pilares; o 3º = "Precisão Técnica" da Riveliny:
 * imagem à esquerda + bloco azul à direita) — dono: B1.
 * Textos: textos-home.php['cuidado-tecnico']; fotos: midia.php. CSS: secoes/cuidado-tecnico.css.
 * Recorte por foto: 'pos' (object-position). Temas: claro, suave (azul-50), azul (único bloco de contraste).
 */
$t = data('textos-home')['cuidado-tecnico'];
$layout = [
    ['tema' => 'claro', 'lado' => 'img-esq', 'pos' => '50% 60%'],
    ['tema' => 'suave', 'lado' => 'img-dir', 'pos' => '40% 62%'],
    ['tema' => 'azul',  'lado' => 'img-esq', 'pos' => '60% 50%'],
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
      <article class="cuidado-tecnico__pilar cuidado-tecnico__pilar--<?= $l['tema'] ?> grid lg:grid-cols-[972fr_948fr]">
        <div class="cuidado-tecnico__foto relative overflow-hidden <?= $imgDir ? 'lg:order-2' : '' ?>">
          <img src="<?= e(asset(ltrim($m['src'], '/'))) ?>"<?php if (!empty($m['sm'])): ?> srcset="<?= e(asset(ltrim($m['sm'], '/'))) ?> 800w, <?= e(asset(ltrim($m['src'], '/'))) ?> <?= (int) $m['w'] ?>w" sizes="(min-width: 1024px) 51vw, 100vw"<?php endif; ?> alt="<?= e($m['alt']) ?>" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"
               class="absolute inset-0 h-full w-full object-cover" style="object-position: <?= e($l['pos']) ?>" loading="lazy" decoding="async">
        </div>
        <div class="cuidado-tecnico__texto flex items-center px-5 py-14 md:px-10 lg:py-0 <?= $imgDir ? 'lg:justify-end lg:pl-[max(28px,calc(50vw-652px))] lg:pr-12' : 'lg:pl-[151px] lg:pr-12' ?>">
          <div class="m-centro w-full max-w-[520px] <?= $imgDir ? 'lg:mr-auto' : '' ?>" data-stagger>
            <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="h-[5px] w-[169px]">
            <?php if (!empty($p['objecao'])): ?><p class="cuidado-tecnico__eyebrow t-eyebrow mt-6"><?= e($p['objecao']) ?></p><?php endif; ?>
            <h3 class="t-h2 mt-3 font-bold"><?= e($p['titulo']) ?></h3>
            <p class="cuidado-tecnico__p mt-5"><?= e($p['texto']) ?></p>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php if (!empty($t['cta'])): ?>
    <div class="wrap cuidado-tecnico__cta text-center"><?= btn_sms($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? '']) ?></div>
  <?php endif; ?>
</section>
