<?php
/** 404 no estilo do site, com links úteis. Dono: P4 (Fase 3). Textos: app/data/institucional.php['404']. */
$t = data('institucional')['404'];
$page = '';
$headerTema = 'escuro';
$meta = ['title' => 'Página não encontrada', 'noindex' => true];
require APP . '/partials/layout-start.php';
?>
<section class="pg-hero pg-404" data-hero>
  <div class="wrap">
    <div class="pg-404__corpo">
      <p class="pg-404__numero" aria-hidden="true" data-hero-item>404</p>
      <span class="pg-filete" aria-hidden="true" data-hero-item></span>
      <p class="t-eyebrow pg-kicker" data-hero-item><?= e($t['kicker']) ?></p>
      <h1 class="t-h1 text-navy" data-hero-item data-split="lines"><?= $t['titulo'] ?></h1>
      <p class="pg-hero__intro" data-hero-item><?= e($t['texto']) ?></p>
      <ul class="pagina-links mt-10 grid w-full gap-3 sm:grid-cols-2" data-hero-item>
        <?php foreach ([['/', 'Voltar ao início'], ['/servicos', 'Nossos serviços'], ['/areas-atendidas', 'Áreas atendidas'], ['/contato', 'Contato e orçamento']] as [$href, $rot]): ?>
          <li><a href="<?= e($href) ?>" class="pagina-links__item"><span><?= e($rot) ?></span><?= icon('chevron-sm', 'h-3 w-3 rotate-90 flex-none') ?></a></li>
        <?php endforeach; ?>
      </ul>
      <div class="mt-8 flex justify-center" data-hero-item><?= btn_wa($t['botao']['texto'] ?? 'Falar no WhatsApp', ['msg' => $t['botao']['mensagem'] ?? SITE['mensagem_wa']]) ?></div>
    </div>
  </div>
</section>
<?php require APP . '/partials/layout-end.php'; ?>
