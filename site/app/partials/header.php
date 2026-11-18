<?php
/**
 * Header (base Riveliny, Figma 1305:45). Estado "Topo" por padrão; o JS aplica .is-scrolled no <html> após 16px.
 * $headerTema: 'claro' (padrão: texto e logo brancos, para hero escura) | 'escuro' (texto azul-marinho e
 * logo colorida, para página com fundo branco). É só o atributo data-header-tema: dá para trocar por JS.
 * Logo (D3): desktop = horizontal com slogan (~56px); mobile = sem slogan (~40px); "-branca" sobre fundo escuro.
 */
$headerTema = ($headerTema ?? 'claro') === 'escuro' ? 'escuro' : 'claro';
$logo = static function (string $variante): string {
    $sufixo = $variante === 'branca' ? '-branca' : '';
    return '<picture class="site-header__logo-' . $variante . '">'
        . '<source media="(min-width: 80rem)" srcset="' . e(asset("assets/img/marca/pj-logo-horizontal$sufixo.svg")) . '" width="276" height="56">'
        . '<img src="' . e(asset("assets/img/marca/pj-logo-horizontal-sem-slogan$sufixo.svg")) . '" alt="PJ Higienização" width="197" height="40">'
        . '</picture>';
};
?>
<header class="site-header" data-header data-header-tema="<?= $headerTema ?>">
  <div class="site-header__bar">
    <span class="site-header__glass" aria-hidden="true"><span class="site-header__glass-efeito" style="backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px)"></span><span class="site-header__glass-tinta"></span><span class="site-header__glass-brilho"></span></span>
    <div class="site-header__side">
      <a href="/" class="site-header__logo" aria-label="PJ Higienização — página inicial">
        <?= $logo('branca') ?>
        <?= $logo('cor') ?>
      </a>
    </div>
    <nav class="site-nav" aria-label="Principal">
      <?php foreach (NAV as [$href, $label, $key]): ?>
        <a href="<?= $href ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="site-header__side justify-end">
      <button class="a11y-btn" type="button" aria-pressed="false" aria-label="Ativar leitura ampliada: texto maior e mais contraste" title="Leitura ampliada" data-a11y>
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
          <path d="M2.5 12S6 5.8 12 5.8 21.5 12 21.5 12 18 18.2 12 18.2 2.5 12 2.5 12Z"/>
          <circle cx="13" cy="12" r="2.8"/>
          <path d="M6.2 9.4v5.2M8.4 7.8v8.4M10.4 7v10"/>
          <path d="M5 3.5 19 20.5"/>
        </svg>
      </button>
      <a class="nav-cta" aria-label="Pedir orçamento no WhatsApp" href="<?= e(wa(SITE['mensagem_wa'])) ?>" target="_blank" rel="noopener">
        <span class="nav-cta__label-long">Pedir orçamento</span>
        <?= icon('whatsapp') ?>
      </a>
      <button class="menu-toggle" type="button" aria-controls="menu-mobile" aria-expanded="false" aria-label="Abrir menu" data-menu-toggle>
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
    <?= btn_wa('Pedir orçamento', ['tipo' => 'claro', 'class' => 'self-start']) ?>
    <button type="button" class="menu-a11y" onclick="document.querySelector('[data-a11y]').click()">Leitura ampliada</button>
    <p class="t-small text-white/80"><?= e(SITE['whatsapp_label']) ?> · <?= e(SITE['horario']) ?></p>
  </div>
</div>
