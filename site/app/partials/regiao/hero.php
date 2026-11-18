<?php /** Hero clara da região: breadcrumb, kicker, H1, lead e foto da PJ. Vars: $r, $slug. */ ?>
<section class="rg-hero" data-hero>
  <div class="wrap rg-hero__grid">
    <div class="rg-hero__texto">
      <nav class="rg-crumbs" aria-label="Você está em" data-hero-item>
        <ol>
          <li><a href="/">Início</a></li>
          <li><a href="/areas-atendidas">Áreas atendidas</a></li>
          <li aria-current="page"><?= e($r['nome']) ?></li>
        </ol>
      </nav>
      <span class="rg-filete" aria-hidden="true" data-hero-item></span>
      <?php if ($r['kicker'] !== ''): ?><p class="t-eyebrow rg-kicker" data-hero-item><?= e($r['kicker']) ?></p><?php endif; ?>
      <h1 class="t-h1 text-navy" data-hero-item data-split="lines"><?= rg_h1($r['titulo'], $r['nome']) ?></h1>
      <?php if ($r['intro'] !== ''): ?><p class="rg-hero__intro" data-hero-item><?= e($r['intro']) ?></p><?php endif; ?>
      <?php if (!empty($r['beneficios'])): ?>
      <ul class="rg-beneficios" data-hero-item>
        <?php foreach ($r['beneficios'] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <div class="rg-hero__acoes" data-hero-item>
        <?php $hb = $r['hero_botao'] ?? null; ?>
        <?= $hb ? btn_wa($hb['texto'], ['msg' => $hb['whatsapp']]) : btn_wa('Pedir orçamento', ['msg' => $r['cta']['whatsapp']]) ?>
        <?php if ($r['faq']): ?><?= btn('Ver perguntas frequentes', '#duvidas', ['tipo' => 'claro', 'class' => 'btn--contorno']) ?><?php endif; ?>
      </div>
    </div>
    <div class="rg-hero__midia" data-hero-item="media">
      <div class="rg-frame rg-frame--hero">
        <?= rg_img($r['midia']['hero'], '', ['eager' => true, 'sizes' => '(min-width: 1024px) 480px, 92vw']) ?>
      </div>
    </div>
  </div>
</section>
