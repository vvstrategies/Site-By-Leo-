<?php
/**
 * Header. Estado "Topo" por padrão; o JS aplica .is-scrolled no <html> após 16px.
 * $headerTema: 'claro' (padrão: texto branco e logo dourada, para hero escura) | 'escuro' (texto preto e
 * logo preta, para página com fundo claro). É só o atributo data-header-tema: dá para trocar por JS.
 * Logo: SVG horizontal tight (146x40); "-branca" = dourada sobre fundo escuro; "-cor" = preta sobre fundo claro.
 */
// o menu é sempre uma pílula escura de vidro (texto claro, logo dourada), mesmo sobre fundo branco
$headerTema = $headerTema ?? 'claro';
// logo dourado sobre fundo escuro ("branca" = variante de fundo escuro) e preto sobre fundo claro ("cor"), conforme o manual
// desktop (≥ 1024px): logo QUADRADA (pedido do João 19/11); celular/tablet: horizontal
$logo = static function (string $variante): string {
    $suf = $variante === 'branca' ? '' : '-preto';
    return '<span class="site-header__logo-' . $variante . '"><picture>'
        . '<source media="(min-width: 64rem)" srcset="' . e(asset("assets/img/marca/by-leo-quadrada$suf.svg")) . '" width="996" height="742">'
        . '<img src="' . e(asset("assets/img/marca/by-leo-horizontal$suf.svg")) . '" alt="BY LEO, Carpet &amp; Upholstery Care" width="146" height="40">'
        . '</picture></span>';
};
?>
<header class="site-header" data-header data-header-tema="<?= $headerTema ?>">
  <div class="site-header__bar">
    <span class="site-header__glass" aria-hidden="true"><span class="site-header__glass-efeito"></span><span class="site-header__glass-tinta"></span><span class="site-header__glass-brilho"></span></span>
    <div class="site-header__side">
      <a href="/" class="site-header__logo" aria-label="BY LEO, Carpet &amp; Upholstery Care: home">
        <?= $logo('branca') ?>
        <?= $logo('cor') ?>
      </a>
    </div>
    <nav class="site-nav" aria-label="Main">
      <?php foreach (NAV as [$href, $label, $key]): ?>
        <a href="<?= $href ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="site-header__side justify-end">
      <a class="nav-cta" aria-label="<?= e(SITE['cta_sms']) ?>" href="<?= e(sms(SITE['mensagem_sms'])) ?>">
        <span class="nav-cta__label-long"><?= e(SITE['cta_sms']) ?></span>
        <span class="nav-cta__label-curto" aria-hidden="true">Text Leo</span>
        <?= icon('sms') ?>
      </a>
      <button class="menu-toggle" type="button" aria-controls="menu-mobile" aria-expanded="false" aria-label="Open menu" data-menu-toggle>
        <span></span><span></span>
      </button>
    </div>
  </div>
</header>
<div class="mobile-menu" id="menu-mobile" aria-hidden="true" data-menu>
  <nav aria-label="Menu">
    <?php foreach (NAV as [$href, $label, $key]): ?>
      <a href="<?= $href ?>" data-menu-item<?= $key === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="flex flex-col gap-4" data-menu-item>
    <?= btn_sms('', ['tipo' => 'claro', 'class' => 'self-start']) ?>
    <?= btn_tel('', ['tipo' => 'secundario', 'class' => 'self-start']) ?>
    <p class="t-small text-white/80"><?= e(SITE['area']) ?></p>
  </div>
</div>
