<?php
/**
 * Seção: Por que o BY LEO.
 * Fundo: .secao-preta (components.css; gradiente preto nítido, sem imagem). É a ÚNICA faixa preta do grupo de seções.
 * Textos: textos-home.php['por-que'] (chave mantida). CSS: assets/src/css/secoes/por-que.css.
 * CTA (Text Leo + How It Works): no celular/tablet fica DEPOIS dos cartões (pedido do João 19/11); no desktop, como antes, embaixo do texto.
 * Cartões com imagem que se funde num degradê escuro com título, texto e 2 tags. Cartão 1 = retrato real do Leo (F22)
 * com balão de SMS animado (estilo do balão da página de contato da Riveliny); 2 e 3 = imagens geradas (F25, F26), alt neutro.
 * Versão escolhida (19/11): cartões horizontais empilhados à direita. Posição/foco da foto, esmaecimento, largura do texto
 * Lados alternados (19/11): cartões 1 e 3 com a foto à ESQUERDA e o texto à direita (.por-que__cartao--inv); o 2 ao contrário.
 * e balão de cada cartão vêm de por_que_estilo() (app/data/por-que-ajustes.php + .json salvo em /ajustes/cards, só local).
 */
$t = data('textos-home')['por-que'];
$destaque = $t['destaque'] ?? '';
$titulo = e($t['titulo']);
if ($destaque !== '' && str_contains($t['titulo'], $destaque)) {
    $titulo = str_replace(e($destaque), '<strong class="font-bold">' . e($destaque) . '</strong><br>', $titulo);
}
$semExt = static fn (array $m): string => preg_replace('/\.webp$/', '', ltrim($m['src'], '/'));
$sizes = '(min-width: 1024px) 580px, 92vw';
// Bloco de abertura (filete, kicker, título, texto, botões).
$intro = static function () use ($t, $titulo): void { ?>
      <div class="por-que__titulo m-centro max-w-[620px]">
        <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="mb-6 h-[5px] w-[169px] max-lg:mx-auto">
        <?php if (!empty($t['kicker'])): ?><p class="t-eyebrow kicker"><?= e($t['kicker']) ?></p><?php endif; ?>
        <h2 id="por-que-titulo" class="t-h2 <?= !empty($t['kicker']) ? 'mt-3' : '' ?>" data-reveal="lines"><?= $titulo ?></h2>
      </div>
      <div class="por-que__texto m-centro max-w-[620px]">
        <p class="mt-6 max-w-[580px] max-lg:mx-auto" data-reveal><?= e($t['texto']) ?></p>
        <div class="mt-10 flex flex-col items-center gap-3 sm:flex-row sm:flex-wrap sm:justify-center lg:justify-start max-lg:hidden" data-reveal>
          <?php $cta = $t['cta'] ?? null; if ($cta): ?><?= btn_sms($cta['texto'], ['msg' => $cta['mensagem'] ?? '']) ?><?php endif; ?>
          <?= btn($t['botao']['texto'], $t['botao']['href'], ['tipo' => 'secundario']) ?>
        </div>
      </div>
<?php };
?>
<section class="por-que por-que--retangular secao-preta" aria-labelledby="por-que-titulo">
  <div class="wrap por-que__grade py-[72px] lg:py-[110px]">
    <div class="por-que__intro">
      <?php $intro(); ?>
    </div>
    <ul class="por-que__cartoes" data-stagger="0.12">
      <?php foreach ($t['cartoes'] as $i => $c): $m = !empty($c['midia']) ? midia($c['midia']) : null; ?>
        <li class="por-que__cartao<?= !empty($c['sms']) ? ' por-que__cartao--leo' : '' ?><?= $i % 2 === 0 ? ' por-que__cartao--inv' : '' ?>" style="<?= e(por_que_estilo($i)) ?>" data-pq-cartao="<?= $i ?>">
          <div class="por-que__midia"><?php /* foto + véu recortados aqui: o cartão fica com overflow visível para o balão sair dele */ ?>
            <?php if ($m): ?><?= img($semExt($m), $m['alt'], 'por-que__img', ['sizes' => $sizes, 'attrs' => ['style' => !empty($m['pos']) ? 'object-position:' . $m['pos'] : null]]) ?><?php endif; ?>
            <span class="por-que__veu" aria-hidden="true"></span>
          </div>
          <?php if (!empty($c['sms'])): ?>
            <div class="pq-sms" data-pq-sms aria-hidden="true">
              <span class="pq-sms__bolha pq-sms__digitando"><i></i><i></i><i></i></span>
              <span class="pq-sms__bolha pq-sms__msg"><b><?= e($c['sms']['de']) ?></b><?= e($c['sms']['msg']) ?></span>
            </div>
          <?php endif; ?>
          <div class="por-que__corpo">
            <h3 class="por-que__h3"><?= e($c['titulo']) ?></h3>
            <p class="por-que__p"><?= e($c['texto']) ?></p>
            <?php if (!empty($c['tags'])): ?>
              <ul class="por-que__tags" aria-label="Highlights">
                <?php foreach ($c['tags'] as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php /* celular/tablet: CTA no fim da seção, depois dos cartões, botões lado a lado (no desktop ele fica no bloco de texto) */ ?>
    <div class="por-que__cta flex flex-row flex-wrap items-center justify-center gap-3 lg:hidden" data-reveal>
      <?php $cta = $t['cta'] ?? null; if ($cta): ?><?= btn_sms($cta['texto'], ['msg' => $cta['mensagem'] ?? '']) ?><?php endif; ?>
      <?= btn($t['botao']['texto'], $t['botao']['href'], ['tipo' => 'secundario']) ?>
    </div>
  </div>
</section>
<script>
/* Balão de SMS do cartão do Leo: anima (digitando… → mensagem) ao entrar na tela. Sem JS ou com movimento reduzido: mensagem já visível. */
(() => {
  const el = document.querySelector('[data-pq-sms]');
  if (!el || !('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  el.classList.add('pq-sms--anim');
  const io = new IntersectionObserver((es) => {
    if (es.some((e) => e.isIntersecting)) { io.disconnect(); setTimeout(() => el.classList.add('is-on'), 350); }
  }, { threshold: 0.9, rootMargin: '0px 0px -12% 0px' });
  io.observe(el);
})();
</script>
