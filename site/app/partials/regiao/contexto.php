<?php /** Contexto local (fatos com fonte) ao lado de uma foto da PJ. Vars: $r. */ ?>
<section class="rg-secao rg-secao--tom" data-light aria-labelledby="rg-contexto">
  <div class="wrap rg-contexto">
    <div class="rg-contexto__texto">
      <span class="rg-filete" aria-hidden="true"></span>
      <h2 id="rg-contexto" class="t-h2 text-navy" data-reveal="lines"><?= e($r['contexto']['h2'] ?? 'Sobre ' . $r['nome']) ?></h2>
      <div class="rg-prosa" data-reveal>
        <?php foreach ($r['contexto']['paragrafos'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
      <?php if (!empty($r['contexto']['cta']['texto'])): ?>
        <div class="rg-secao__acao rg-secao__acao--esq" data-reveal><?= btn_wa($r['contexto']['cta']['texto'], ['msg' => $r['contexto']['cta']['whatsapp'] ?? $r['cta']['whatsapp']]) ?></div>
      <?php endif; ?>
    </div>
    <figure class="rg-contexto__midia" data-reveal>
      <div class="rg-frame rg-frame--retrato">
        <?= rg_img($r['midia']['contexto'], '', ['sizes' => '(min-width: 1024px) 420px, 90vw', 'attrs' => ['style' => 'object-position:50% 45%']]) ?>
      </div>
    </figure>
  </div>
</section>
