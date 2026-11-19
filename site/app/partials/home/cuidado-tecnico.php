<?php
/**
 * Seção: Cuidado técnico em cada etapa — 3 pilares como a Riveliny (home.php:83-100):
 * linha de largura total, metade foto (sangra até a borda, parallax) + metade texto, alternando lado.
 * Textos: textos-home.php['cuidado-tecnico']; fotos: midia.php. CSS: secoes/cuidado-tecnico.css.
 * Recorte por foto: 'pos' (object-position). Temas: claro (branco), preto (.secao-preta), azul (dourado claro).
 * Abertura: fundo preto (.secao-preta) com orbe dourada em deriva (CSS; pausa fora da tela: modulos/orbe.js).
 * CTA: dentro do texto do último pilar, com data-delay para entrar por último.
 */
$t = data('textos-home')['cuidado-tecnico'];
$layout = [
    ['tema' => 'claro', 'lado' => 'img-esq', 'pos' => '50% 50%'],
    ['tema' => 'preto', 'lado' => 'img-dir', 'pos' => '50% 28%'],
    ['tema' => 'azul',  'lado' => 'img-esq', 'pos' => '50% 50%'], // tema 'azul' = dourado claro
];
$partes = $t['destaque'] !== '' && str_contains($t['titulo'], $t['destaque'])
    ? explode($t['destaque'], $t['titulo'], 2) : null;
?>
<section class="cuidado-tecnico relative bg-white">
  <div class="cuidado-tecnico__topo secao-preta" data-orbe>
    <div class="cuidado-tecnico__orbe" aria-hidden="true"><span></span></div>
    <div class="wrap section-y text-center">
    <h2 class="cuidado-tecnico__titulo t-h2 mx-auto max-w-[680px]" data-reveal="lines">
      <?php if ($partes): ?><strong class="font-bold"><?= e($t['destaque']) ?></strong><?= e($partes[1]) ?>
      <?php else: ?><?= e($t['titulo']) ?><?php endif; ?>
    </h2>
    <p class="cuidado-tecnico__sub mx-auto mt-6 max-w-[620px]" data-reveal><?= e($t['subtitulo']) ?></p>
  </div></div>

  <div class="relative">
    <?php foreach ($t['pilares'] as $i => $p):
        $m = midia($p['midia']);
        $l = $layout[$i];
        $imgDir = $l['lado'] === 'img-dir';
    ?>
      <article class="cuidado-tecnico__pilar cuidado-tecnico__pilar--<?= $l['tema'] ?><?= $imgDir ? ' cuidado-tecnico__pilar--inversa' : '' ?>">
        <div class="cuidado-tecnico__foto" data-parallax-root>
          <img src="<?= e(asset(ltrim($m['src'], '/'))) ?>"<?php if (!empty($m['sm'])): ?> srcset="<?= e(asset(ltrim($m['sm'], '/'))) ?> 800w, <?= e(asset(ltrim($m['src'], '/'))) ?> <?= (int) $m['w'] ?>w" sizes="(min-width: 1024px) 51vw, 100vw"<?php endif; ?> alt="<?= e($m['alt']) ?>" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"
               style="object-position: <?= e($l['pos']) ?>" loading="lazy" decoding="async" data-parallax="0.12">
        </div>
        <div class="cuidado-tecnico__texto<?= $l['tema'] === 'preto' ? ' secao-preta' : '' ?>">
          <div class="m-centro w-full max-w-[540px]"><div data-stagger>
            <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="h-[5px] w-[169px]">
            <?php if (!empty($p['objecao'])): ?><p class="cuidado-tecnico__eyebrow t-eyebrow mt-6"><?= e($p['objecao']) ?></p><?php endif; ?>
            <h3 class="t-h2 mt-3 font-bold"><?= e($p['titulo']) ?></h3>
            <p class="cuidado-tecnico__p mt-5"><?= e($p['texto']) ?></p>
          </div>
          <?php if ($i === array_key_last($t['pilares']) && !empty($t['cta'])): // CTA: a última coisa a aparecer na seção ?>
            <div class="cuidado-tecnico__cta" data-reveal data-delay="0.55"><?= btn_sms($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? '']) ?></div>
          <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
