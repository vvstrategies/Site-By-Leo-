<?php
/**
 * Header (base Riveliny, Figma 1305:45; B1b refaz). Estado "Topo" por padrão; o JS aplica .is-scrolled no <html> após 16px.
 * $headerTema: 'claro' (padrão: texto branco e logo dourada, para hero escura) | 'escuro' (texto preto e
 * logo preta, para página com fundo claro). É só o atributo data-header-tema: dá para trocar por JS.
 * Logo: SVG horizontal tight (146x40); "-branca" = dourada sobre fundo escuro; "-cor" = preta sobre fundo claro.
 */
$headerTema = ($headerTema ?? 'claro') === 'escuro' ? 'escuro' : 'claro';
// logo dourado sobre fundo escuro ("branca" = variante de fundo escuro) e preto sobre fundo claro ("cor"), conforme o manual
$logo = static function (string $variante): string {
    $arq = $variante === 'branca' ? 'by-leo-horizontal' : 'by-leo-horizontal-preto';
    return '<span class="site-header__logo-' . $variante . '"><img src="' . e(asset("assets/img/marca/$arq.svg")) . '" alt="BY LEO, Carpet &amp; Upholstery Care" width="146" height="40"></span>';
};
?>
<header class="site-header" data-header data-header-tema="<?= $headerTema ?>">
  <div class="site-header__bar">
    <span class="site-header__glass" aria-hidden="true"><span class="site-header__glass-efeito" style="backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px)"></span><span class="site-header__glass-tinta"></span><span class="site-header__glass-brilho"></span></span>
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
      <button class="a11y-btn" type="button" aria-pressed="false" aria-label="Turn on large text and high contrast" title="Large text" data-a11y>
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
          <path d="M2.5 12S6 5.8 12 5.8 21.5 12 21.5 12 18 18.2 12 18.2 2.5 12 2.5 12Z"/>
          <circle cx="13" cy="12" r="2.8"/>
          <path d="M6.2 9.4v5.2M8.4 7.8v8.4M10.4 7v10"/>
          <path d="M5 3.5 19 20.5"/>
        </svg>
      </button>
      <a class="nav-cta" aria-label="<?= e(SITE['cta_sms']) ?>" href="<?= e(sms(SITE['mensagem_sms'])) ?>">
        <span class="nav-cta__label-long"><?= e(SITE['cta_sms']) ?></span>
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
    <button type="button" class="menu-a11y" onclick="document.querySelector('[data-a11y]').click()">Large text</button>
    <p class="t-small text-white/80"><?= e(SITE['area']) ?></p>
  </div>
</div>
