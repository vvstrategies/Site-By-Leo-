<?php
/** /como-trabalhamos — processo de trabalho com vídeo V5 (base: página "Tecnologia" da Riveliny). Dono: P4 (Fase 3).
 *  Hero com o V13 (vídeo real da PJ, sem letreiro); o V5 tem letreiro gravado e fica só na página de sofá.
 *  Textos: app/data/institucional.php['como']. CSS: assets/src/css/pages/tecnologia.css (+ sobre.css). */
$t = data('institucional')['como'];
$page = 'como-trabalhamos';
$headerTema = 'escuro';
$meta = $t['meta'];
$semExt = static fn (string $p): string => preg_replace('/\.webp$/', '', ltrim($p, '/'));
$v5 = midia('V13');
$eq = midia('V2');

/** Mídia de uma etapa: vídeo (V#) mudo, com poster, ou foto (F#). */
$midiaEtapa = static function (string $id, string $alt) use ($semExt): string {
    $m = midia($id);
    if (!$m) {
        return '';
    }
    if ($id[0] === 'V') {
        return '<video muted loop playsinline preload="none" tabindex="-1" disablepictureinpicture data-video-preguicoso aria-label="' . e($alt) . '" poster="' . e(asset($semExt($m['poster']) . '.webp')) . '" data-src="' . e(asset(ltrim($m['src'], '/'))) . '" width="' . (int) $m['w'] . '" height="' . (int) $m['h'] . '"></video>';
    }
    return img($semExt($m['src']), $m['alt'], '', ['sizes' => '(min-width: 1024px) 260px, 70vw']);
};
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
        <?= btn('See services', '/services', ['tipo' => 'claro', 'class' => 'btn--contorno']) ?>
      </div>
    </div>
    <?php if ($v5): ?>
      <figure class="como-video" data-hero-item="media">
        <div class="pg-frame pg-frame--vertical">
          <video muted loop playsinline autoplay preload="metadata" tabindex="-1" disablepictureinpicture data-video-preguicoso aria-label="<?= e($v5['alt']) ?>" poster="<?= e(asset($semExt($v5['poster']) . '.webp')) ?>" data-src="<?= e(asset(ltrim($v5['src'], '/'))) ?>" width="<?= (int) $v5['w'] ?>" height="<?= (int) $v5['h'] ?>"></video>
        </div>
        <figcaption class="pg-legenda text-center"><?= e($t['video_legenda']) ?></figcaption>
      </figure>
    <?php endif; ?>
  </div>
</section>

<!-- ============================================================ PASSO A PASSO -->
<section class="pg-secao bg-white" data-light aria-labelledby="como-etapas">
  <div class="wrap">
    <div class="pg-cabeca pg-cabeca--centro" data-reveal>
      <span class="pg-filete" aria-hidden="true"></span>
      <p class="t-eyebrow pg-kicker"><?= e($t['etapas_intro']['kicker']) ?></p>
      <h2 id="como-etapas" class="t-h2 text-navy"><?= $t['etapas_intro']['titulo'] ?></h2>
    </div>
    <ol class="como-etapas mt-14 list-none p-0">
      <?php foreach ($t['etapas'] as $i => $et): ?>
        <li class="como-etapa" data-reveal>
          <figure class="como-etapa__media">
            <div class="pg-frame pg-frame--vertical"><?= $midiaEtapa($et['midia'], $et['legenda']) ?></div>
            <figcaption class="pg-legenda text-center"><?= e($et['legenda']) ?></figcaption>
          </figure>
          <div class="como-etapa__texto">
            <span class="como-etapa__num" aria-hidden="true"><?= $i + 1 ?></span>
            <h3 class="t-h3"><span class="sr-only">Etapa <?= $i + 1 ?>: </span><?= e($et['titulo']) ?></h3>
            <p><?= e($et['texto']) ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ============================================================ COMPARATIVO -->
<?php if (!empty($t['comparativo'])): $cmp = $t['comparativo']; ?>
<section class="pg-secao pg-secao--tom" data-light aria-labelledby="como-comparativo">
  <div class="wrap">
    <div class="pg-cabeca pg-cabeca--centro" data-reveal>
      <span class="pg-filete" aria-hidden="true"></span>
      <p class="t-eyebrow pg-kicker"><?= e($cmp['kicker'] ?? '') ?></p>
      <h2 id="como-comparativo" class="t-h2 text-navy"><?= e($cmp['titulo']) ?></h2>
    </div>
    <div class="como-cmp mt-12" data-reveal>
      <div class="como-cmp__cab" aria-hidden="true">
        <span></span><span><?= e($cmp['colunas'][1] ?? '') ?></span><span><?= e($cmp['colunas'][2] ?? '') ?></span>
      </div>
      <?php foreach ($cmp['linhas'] as $l): ?>
        <div class="como-cmp__linha">
          <h3 class="como-cmp__tema"><?= e($l[0]) ?></h3>
          <p class="como-cmp__lado"><span class="como-cmp__rot"><?= e($cmp['colunas'][1] ?? '') ?></span><?= e($l[1]) ?></p>
          <p class="como-cmp__lado como-cmp__lado--pj"><span class="como-cmp__rot"><?= e($cmp['colunas'][2] ?? '') ?></span><?= e($l[2]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============================================================ PRODUTOS -->
<section class="pg-secao bg-white" data-light aria-labelledby="como-produtos">
  <div class="wrap">
    <div class="pg-cabeca pg-cabeca--centro" data-reveal>
      <span class="pg-filete" aria-hidden="true"></span>
      <p class="t-eyebrow pg-kicker"><?= e($t['produtos']['kicker']) ?></p>
      <h2 id="como-produtos" class="t-h2 text-navy"><?= $t['produtos']['titulo'] ?></h2>
      <p><?= e($t['produtos']['texto']) ?></p>
    </div>
    <ul class="mt-12 grid list-none gap-4 p-0 md:grid-cols-3" data-stagger="0.1">
      <?php foreach ($t['produtos']['itens'] as $p): ?>
        <li>
          <div class="pg-card">
            <?= icon($p['icone'], 'pg-card__icone size-10') ?>
            <h3 class="t-h3"><?= e($p['titulo']) ?></h3>
            <p><?= e($p['texto']) ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ============================================================ EQUIPAMENTO -->
<?php if ($eq): ?>
<section class="pg-secao pg-secao--tom" data-light aria-labelledby="como-equip">
  <div class="wrap como-equip">
    <div class="max-lg:text-center" data-reveal>
      <span class="pg-filete" aria-hidden="true"></span>
      <p class="t-eyebrow pg-kicker"><?= e($t['equipamento']['kicker']) ?></p>
      <h2 id="como-equip" class="t-h2 text-navy"><?= $t['equipamento']['titulo'] ?></h2>
      <p class="mt-5 max-w-[520px] text-ink/72 max-lg:mx-auto"><?= e($t['equipamento']['texto']) ?></p>
      <?php if (!empty($t['equipamento']['itens'])): ?>
        <ul class="como-equip__itens">
          <?php foreach ($t['equipamento']['itens'] as $it): ?><li><?= e($it) ?></li><?php endforeach; ?>
        </ul>
        <div class="mt-8 flex max-lg:justify-center"><?= btn_sms($t['equipamento']['botao']['texto'] ?? SITE['cta_sms'], ['msg' => $t['equipamento']['botao']['mensagem'] ?? SITE['mensagem_sms']]) ?></div>
      <?php endif; ?>
    </div>
    <figure class="como-video" data-reveal="scale">
      <div class="pg-frame pg-frame--vertical"><?= $midiaEtapa('V2', $eq['alt']) ?></div>
      <figcaption class="pg-legenda text-center"><?= e($t['equipamento']['legenda'] ?? '') ?></figcaption>
    </figure>
  </div>
</section>
<?php endif; ?>

<!-- ============================================================ DÚVIDAS -->
<?php if (!empty($t['duvidas'])): ?>
<section class="pg-secao bg-white" data-light aria-labelledby="como-duvidas">
  <div class="wrap">
    <div class="pg-cabeca pg-cabeca--centro" data-reveal>
      <span class="pg-filete" aria-hidden="true"></span>
      <h2 id="como-duvidas" class="t-h2 text-navy">Questions before you <strong class="font-bold">book</strong></h2>
    </div>
    <div class="como-duvidas mt-10" data-reveal data-duvidas>
      <?php foreach ($t['duvidas'] as $i => $d): ?>
        <div class="como-duvida">
          <h3><button type="button" aria-expanded="false" aria-controls="duvida-<?= $i ?>"><?= e($d['pergunta']) ?><?= icon('chevron-sm', 'h-3 w-3 flex-none') ?></button></h3>
          <div class="como-duvida__corpo" id="duvida-<?= $i ?>"><div><p><?= e($d['resposta']) ?></p></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============================================================ CHAMADA FINAL -->
<section class="pg-cta" data-reveal>
  <div class="wrap pg-secao">
    <h2 class="t-h2"><?= e($t['cta']['titulo']) ?></h2>
    <p><?= e($t['cta']['texto']) ?></p>
    <div class="mt-8 flex justify-center"><?= btn_sms($t['cta']['botao'] ?? SITE['cta_sms'], ['tipo' => 'claro', 'msg' => $t['cta']['mensagem'] ?? SITE['mensagem_sms']]) ?></div>
  </div>
</section>

<script>
  // Acordeão das dúvidas: abre e fecha com animação suave (grid 0fr -> 1fr); sem JS, tudo fica aberto.
  document.querySelectorAll('[data-duvidas]').forEach(function (raiz) {
    raiz.classList.add('is-pronto');
    raiz.querySelectorAll('.como-duvida button').forEach(function (b) {
      b.addEventListener('click', function () {
        var aberto = b.getAttribute('aria-expanded') === 'true';
        raiz.querySelectorAll('.como-duvida button').forEach(function (o) {
          o.setAttribute('aria-expanded', 'false');
          o.closest('.como-duvida').classList.remove('is-open');
        });
        if (!aberto) {
          b.setAttribute('aria-expanded', 'true');
          b.closest('.como-duvida').classList.add('is-open');
        }
        // Mantém a pergunta tocada parada na tela enquanto o item de cima fecha (compensa a rolagem durante a animação).
        var topo = b.getBoundingClientRect().top, fim = performance.now() + 500;
        (function segurar() {
          var d = b.getBoundingClientRect().top - topo;
          if (Math.abs(d) > 0.5) window.scrollBy({ top: d, behavior: 'instant' });
          if (performance.now() < fim) requestAnimationFrame(segurar);
        })();
      });
    });
  });
</script>

<?php require APP . '/partials/layout-end.php'; ?>
