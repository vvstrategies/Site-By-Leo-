<?php
/** /sobre — história desde 2020, método e equipe (base: página "Sobre" da Riveliny). Dono: P4 (Fase 3).
 *  Textos: app/data/institucional.php['sobre']. CSS: assets/src/css/pages/sobre.css. */
$t = data('institucional')['sobre'];
$page = 'sobre';
$headerTema = 'escuro';
$meta = $t['meta'];
$semExt = static fn (array $m): string => preg_replace('/\.webp$/', '', ltrim($m['src'], '/'));
$f1 = midia('F1');
$f6 = midia('F6');
$f2 = midia('F2');
require APP . '/partials/layout-start.php';
?>

<!-- ============================================================ HERO -->
<section class="pg-hero" data-hero>
  <div class="wrap pg-hero__grid">
    <div class="pg-hero__texto">
      <span class="pg-filete" aria-hidden="true" data-hero-item></span>
      <p class="t-eyebrow pg-kicker" data-hero-item><?= e($t['kicker']) ?></p>
      <h1 class="t-h1 text-navy" data-hero-item data-split="lines"><?= $t['titulo'] ?></h1>
      <p class="pg-hero__intro" data-hero-item><?= e($t['intro']) ?></p>
      <div class="mt-8 flex flex-wrap gap-4 max-lg:justify-center" data-hero-item>
        <?= btn_wa($t['botao']['texto'] ?? 'Pedir orçamento', ['msg' => $t['botao']['mensagem'] ?? SITE['mensagem_wa']]) ?>
        <?= btn('Como trabalhamos', '/como-trabalhamos', ['tipo' => 'claro', 'class' => 'btn--contorno']) ?>
      </div>
    </div>
    <?php if ($f1): ?>
      <div class="mx-auto w-full max-w-[420px] lg:max-w-none" data-hero-item="media">
        <div class="pg-frame pg-frame--retrato">
          <?= img($semExt($f1), $f1['alt'], '', ['eager' => true, 'sizes' => '(min-width: 1024px) 480px, 90vw', 'attrs' => ['style' => 'object-position:50% 40%']]) ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============================================================ LINHA DO TEMPO -->
<section class="pg-secao bg-white" data-light aria-labelledby="sobre-historia">
  <div class="wrap sobre-linha-wrap">
    <div class="pg-cabeca" data-reveal>
      <span class="pg-filete" aria-hidden="true"></span>
      <p class="t-eyebrow pg-kicker"><?= e($t['linha']['kicker']) ?></p>
      <h2 id="sobre-historia" class="t-h2 text-navy"><?= e($t['linha']['titulo']) ?></h2>
    </div>
    <ol class="sobre-linha" data-stagger="0.1">
      <?php foreach ($t['linha']['marcos'] as $m): ?>
        <li class="sobre-marco">
          <span class="sobre-marco__quando"><?= e($m['quando']) ?></span>
          <h3 class="t-h3"><?= e($m['titulo']) ?></h3>
          <p><?= e($m['texto']) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============================================================ MÉTODO -->
<section class="pg-secao pg-secao--tom" data-light aria-labelledby="sobre-metodo">
  <div class="wrap">
    <div class="pg-cabeca pg-cabeca--centro" data-reveal>
      <span class="pg-filete" aria-hidden="true"></span>
      <p class="t-eyebrow pg-kicker"><?= e($t['metodo']['kicker']) ?></p>
      <h2 id="sobre-metodo" class="t-h2 text-navy"><?= $t['metodo']['titulo'] ?></h2>
      <p><?= e($t['metodo']['intro']) ?></p>
    </div>
    <ol class="mt-12 grid list-none gap-4 p-0 sm:grid-cols-2 lg:grid-cols-3" data-stagger="0.08">
      <?php foreach ($t['metodo']['passos'] as $i => $p): ?>
        <li>
          <div class="pg-card">
            <?= icon($p['icone'], 'pg-card__icone size-10') ?>
            <h3 class="t-h3"><span class="sr-only">Passo <?= $i + 1 ?>: </span><?= e($p['titulo']) ?></h3>
            <p class="t-small"><?= e($p['texto']) ?></p>
          </div>
        </li>
      <?php endforeach; ?>
      <?php $mc = $t['metodo_cta']; ?>
      <li>
        <div class="pg-card pg-card--cta">
          <h3 class="t-h3"><?= e($mc['titulo']) ?></h3>
          <p><?= e($mc['texto']) ?></p>
          <div class="mt-5 flex justify-center"><?= btn_wa($mc['botao'], ['tipo' => 'claro', 'msg' => $mc['mensagem']]) ?></div>
        </div>
      </li>
    </ol>
  </div>
</section>

<!-- ============================================================ EQUIPE -->
<section class="pg-secao bg-white" data-light aria-labelledby="sobre-equipe">
  <div class="wrap sobre-equipe">
    <div class="sobre-fotos" data-reveal="scale">
      <?php if ($f6): ?>
        <figure>
          <div class="pg-frame pg-frame--retrato"><?= img($semExt($f6), $f6['alt'], '', ['sizes' => '(min-width: 1024px) 340px, 55vw', 'attrs' => ['style' => 'object-position:55% 30%']]) ?></div>
          <figcaption class="pg-legenda"><?= e($t['equipe']['legenda_f6']) ?></figcaption>
        </figure>
      <?php endif; ?>
      <?php if ($f2): ?>
        <figure>
          <div class="pg-frame"><?= img($semExt($f2), $f2['alt'], '', ['sizes' => '(min-width: 1024px) 210px, 34vw', 'attrs' => ['style' => 'object-position:30% 30%']]) ?></div>
          <figcaption class="pg-legenda"><?= e($t['equipe']['legenda_f2']) ?></figcaption>
        </figure>
      <?php endif; ?>
    </div>
    <div class="max-lg:text-center" data-reveal>
      <span class="pg-filete" aria-hidden="true"></span>
      <p class="t-eyebrow pg-kicker"><?= e($t['equipe']['kicker']) ?></p>
      <h2 id="sobre-equipe" class="t-h2 text-navy"><?= e($t['equipe']['titulo']) ?></h2>
      <?php foreach ($t['equipe']['texto'] as $par): ?>
        <p class="mt-5 max-w-[540px] text-ink/72 max-lg:mx-auto"><?= e($par) ?></p>
      <?php endforeach; ?>
      <ul class="sobre-pontos">
        <?php foreach ($t['equipe']['pontos'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="wrap">
    <?php if (!empty($t['equipe']['citacoes'])): ?>
      <div class="sobre-citacoes" data-reveal>
        <?php foreach ($t['equipe']['citacoes'] as $c): ?>
          <figure class="sobre-citacao">
            <blockquote>“<?= e($c['texto']) ?>”</blockquote>
            <figcaption class="t-small">— <?= e($c['nome']) ?>, avaliação no Google</figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============================================================ CHAMADA FINAL -->
<section class="pg-cta" data-reveal>
  <div class="wrap pg-secao">
    <h2 class="t-h2"><?= e($t['cta']['titulo']) ?></h2>
    <p><?= e($t['cta']['texto']) ?></p>
    <div class="mt-8 flex justify-center"><?= btn_wa($t['cta']['botao'] ?? 'Pedir orçamento', ['tipo' => 'claro', 'msg' => $t['cta']['mensagem'] ?? SITE['mensagem_wa']]) ?></div>
  </div>
</section>

<?php require APP . '/partials/layout-end.php'; ?>
