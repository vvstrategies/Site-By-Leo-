<?php
/**
 * Seção: Antes e depois (comparador Herbo 01) — dono: B1/B3a. Logo abaixo da faixa rolante (D5).
 * Textos: textos-home.php['antes-e-depois'] (beneficios, objecao e cta opcionais); par: midia.php['pares'].
 * JS: modulos/comparador.js (genérico, [data-comparador]). CSS: secoes/antes-e-depois.css.
 * Kicker no padrão do site (filete dourado + t-eyebrow dourado escuro, sem pílula) desde 19/11.
 * PROTÓTIPOS (ajustes 19/11), alternáveis por query string; sem parâmetro = layout atual:
 *   /?ad=1  duas colunas de topo e base alinhados; objeção vira nota com filete dourado; o comparador cresce
 *           até a altura da coluna de texto (legenda sobreposta na base da foto).
 *   /?ad=2  título + texto em largura total em cima; embaixo comparador + coluna (benefícios, objeção, CTA)
 *           com a mesma altura.
 */
$t = data('textos-home')['antes-e-depois'];
$par = null;
foreach (data('midia')['pares'] as $p) {
    if ($p['id'] === $t['par']) { $par = $p; break; }
}
if (!$par) { return; }
$real = ($par['origem'] ?? '') === 'cliente';
$beneficios = $t['beneficios'] ?? [];
$objecao = $t['objecao'] ?? null;
$cta = $t['cta'] ?? null;
// recorte vertical (object-position): os recortes de midia.php['pares'] já são 4:5, então 50% nos dois lados
$pos = ['antes' => '50%', 'depois' => '50%'];
$legenda = $real ? $t['legenda'] : $t['legenda_banco'];
$partes = $t['destaque'] !== '' && str_contains($t['titulo'], $t['destaque']) ? explode($t['destaque'], $t['titulo'], 2) : null;
$ad = in_array($_GET['ad'] ?? '', ['1', '2'], true) ? (int) $_GET['ad'] : 0;

$cabeca = function () use ($t, $partes) { ?>
      <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="h-[5px] w-[169px]">
      <p class="t-eyebrow mt-6 text-azul antes-e-depois__kicker"><?= e($t['kicker']) ?></p>
      <h2 class="t-h2 text-navy">
        <?php if ($partes): ?><?= e($partes[0]) ?><strong class="font-bold"><?= e($t['destaque']) ?></strong><?= e($partes[1]) ?>
        <?php else: ?><?= e($t['titulo']) ?><?php endif; ?>
      </h2>
<?php };
$lista = function () use ($beneficios) {
    if (!$beneficios) { return; } ?>
      <ul class="antes-e-depois__lista">
        <?php foreach ($beneficios as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
      </ul>
<?php };
$nota = function () use ($objecao) {
    if (!$objecao) { return; } ?>
      <div class="antes-e-depois__nota">
        <p class="antes-e-depois__pergunta"><?= e($objecao['pergunta']) ?></p>
        <p><?= e($objecao['resposta']) ?></p>
      </div>
<?php };
$botao = function () use ($cta) {
    if (!$cta) { return; } ?>
      <div class="antes-e-depois__cta"><?= btn_sms($cta['texto'], ['msg' => $cta['mensagem'] ?? '']) ?></div>
<?php };
// $legenda_dentro: legenda sobreposta na base da foto (protótipos), para a base do comparador alinhar com a coluna vizinha
$figura = function (bool $legenda_dentro = false) use ($t, $par, $pos, $legenda) { ?>
    <figure class="antes-e-depois__figura<?= $legenda_dentro ? ' antes-e-depois__figura--legenda-dentro' : '' ?>" data-reveal>
      <div class="comparador" data-comparador style="--pct:50%; --pos-antes:<?= e($pos['antes']) ?>; --pos-depois:<?= e($pos['depois']) ?>">
        <img class="comparador__img comparador__depois" src="<?= e(asset(ltrim($par['depois']['src'], '/'))) ?>" alt="<?= e($par['depois']['alt']) ?>"
             width="<?= (int) $par['depois']['w'] ?>" height="<?= (int) $par['depois']['h'] ?>" loading="lazy" decoding="async" draggable="false">
        <img class="comparador__img comparador__antes" src="<?= e(asset(ltrim($par['antes']['src'], '/'))) ?>" alt="<?= e($par['antes']['alt']) ?>"
             width="<?= (int) $par['antes']['w'] ?>" height="<?= (int) $par['antes']['h'] ?>" loading="lazy" decoding="async" draggable="false">
        <div class="comparador__rotulos" aria-hidden="true">
          <span class="comparador__rotulo"><?= e($t['rotulos']['antes']) ?></span>
          <span class="comparador__rotulo"><?= e($t['rotulos']['depois']) ?></span>
        </div>
        <input class="comparador__range" type="range" min="0" max="100" step="any" value="50" aria-label="<?= e($t['aria']) ?>">
        <span class="comparador__fio" aria-hidden="true">
          <span class="comparador__punho">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8.4 6.2 4.9 10l3.5 3.8M11.6 6.2l3.5 3.8-3.5 3.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </span>
      </div>
      <?php if ($legenda_dentro): ?><figcaption class="comparador__legenda"><span><?= e($legenda) ?></span></figcaption>
      <?php else: ?><figcaption class="antes-e-depois__legenda"><?= e($legenda) ?></figcaption><?php endif; ?>
    </figure>
<?php };
?>
<?php if ($ad === 1): ?>
<section class="antes-e-depois antes-e-depois--p1 bg-white">
  <div class="wrap section-y antes-e-depois__grade">
    <div class="antes-e-depois__intro m-centro">
      <?php $cabeca(); ?>
      <p class="antes-e-depois__p"><?= e($t['texto']) ?></p>
    </div>
    <?php $figura(true); ?>
    <div class="antes-e-depois__fecho">
      <?php $lista(); $nota(); $botao(); ?>
    </div>
  </div>
</section>
<?php elseif ($ad === 2): ?>
<section class="antes-e-depois antes-e-depois--p2 bg-white">
  <div class="wrap section-y">
    <div class="antes-e-depois__topo">
      <div class="antes-e-depois__intro m-centro"><?php $cabeca(); ?></div>
      <p class="antes-e-depois__p"><?= e($t['texto']) ?></p>
    </div>
    <div class="antes-e-depois__corpo">
      <?php $figura(true); ?>
      <div class="antes-e-depois__lado">
        <?php $lista(); $nota(); $botao(); ?>
      </div>
    </div>
  </div>
</section>
<?php else: ?>
<section class="antes-e-depois bg-white">
  <div class="wrap section-y antes-e-depois__grade">
    <div class="antes-e-depois__intro m-centro">
      <?php $cabeca(); ?>
      <p class="antes-e-depois__p"><?= e($t['texto']) ?></p>
      <?php $lista(); ?>
    </div>

    <?php $figura(); ?>

    <?php if ($objecao || $cta): ?>
      <div class="antes-e-depois__fecho m-centro">
        <?php if ($objecao): ?>
          <div class="antes-e-depois__objecao">
            <p class="antes-e-depois__pergunta"><?= e($objecao['pergunta']) ?></p>
            <p><?= e($objecao['resposta']) ?></p>
          </div>
        <?php endif; ?>
        <?php $botao(); ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
