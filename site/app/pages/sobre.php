<?php
/** /sobre — história desde 2020, método e equipe. Dono: P4 (Fase 3).
 *  Textos: app/data/institucional.php['sobre']. CSS: assets/src/css/pages/sobre.css. */
$t = data('institucional')['sobre'];
$page = 'sobre';
$headerTema = 'escuro';
$meta = $t['meta'];
$semExt = static fn (array $m): string => preg_replace('/\.webp$/', '', ltrim($m['src'], '/'));
$f1 = midia('F22');
$f6 = midia('F6');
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
        <?= btn_sms($t['botao']['texto'] ?? SITE['cta_sms'], ['msg' => $t['botao']['mensagem'] ?? SITE['mensagem_sms']]) ?>
        <?= btn('How we work', '/how-we-work', ['tipo' => 'claro', 'class' => 'btn--contorno']) ?>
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
          <div class="mt-5 flex justify-center"><?= btn_sms($mc['botao'], ['tipo' => 'claro', 'msg' => $mc['mensagem']]) ?></div>
        </div>
      </li>
    </ol>
  </div>
</section>

<!-- ============================================================ EQUIPE -->
<?php // Linha de largura total estilo Riveliny (mesmas classes dos pilares da home, cuidado-tecnico.css): foto F6 sangrando
      // na metade esquerda, sem raio/sombra, parallax; texto na metade branca. Abaixo, as fitas de avaliações do Google (como na home). ?>
<section class="bg-white" data-light aria-labelledby="sobre-equipe">
  <article class="cuidado-tecnico__pilar cuidado-tecnico__pilar--claro sobre-meia">
    <?php if ($f6): ?>
      <div class="cuidado-tecnico__foto" data-parallax-root>
        <img src="<?= e(asset(ltrim($f6['src'], '/'))) ?>"<?php if (!empty($f6['sm'])): ?> srcset="<?= e(asset(ltrim($f6['sm'], '/'))) ?> 800w, <?= e(asset(ltrim($f6['src'], '/'))) ?> <?= (int) $f6['w'] ?>w" sizes="(min-width: 1024px) 51vw, 100vw"<?php endif; ?> alt="<?= e($f6['alt']) ?>" width="<?= (int) $f6['w'] ?>" height="<?= (int) $f6['h'] ?>"
             style="object-position: 50% 45%" loading="lazy" decoding="async" data-parallax="0.12">
      </div>
    <?php endif; ?>
    <div class="cuidado-tecnico__texto">
      <div class="m-centro w-full max-w-[540px]"><div data-stagger>
        <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="h-[5px] w-[169px]">
        <p class="cuidado-tecnico__eyebrow t-eyebrow mt-6"><?= e($t['equipe']['kicker']) ?></p>
        <h2 id="sobre-equipe" class="t-h2 mt-3 font-bold text-navy"><?= e($t['equipe']['titulo']) ?></h2>
        <?php foreach ($t['equipe']['texto'] as $par): ?>
          <p class="cuidado-tecnico__p mt-5"><?= e($par) ?></p>
        <?php endforeach; ?>
        <ul class="sobre-pontos">
          <?php foreach ($t['equipe']['pontos'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
        </ul>
      </div></div>
    </div>
  </article>
  <?php // Avaliações reais do Google nas mesmas fitas da home (avatar, nome, estrelas, data, texto). Pedido do João 19/11. ?>
  <div class="sobre-avaliacoes bg-azul-50">
    <?php partial('avaliacoes-fitas'); ?>
    <div class="wrap pb-14 pt-8 text-center md:pb-20" data-reveal>
      <?= btn('Read the Reviews on Google', data('textos-home')['avaliacoes']['botao']['href'], ['external' => true, 'tipo' => 'primario', 'class' => '!bg-transparent !text-azul border border-azul hover:!bg-azul-50']) ?>
    </div>
  </div>
</section>

<!-- ============================================================ CHAMADA FINAL -->
<section class="pg-cta" data-reveal>
  <div class="wrap pg-secao">
    <h2 class="t-h2"><?= e($t['cta']['titulo']) ?></h2>
    <p><?= e($t['cta']['texto']) ?></p>
    <div class="mt-8 flex justify-center"><?= btn_sms($t['cta']['botao'] ?? SITE['cta_sms'], ['tipo' => 'claro', 'msg' => $t['cta']['mensagem'] ?? SITE['mensagem_sms']]) ?></div>
  </div>
</section>

<?php require APP . '/partials/layout-end.php'; ?>
