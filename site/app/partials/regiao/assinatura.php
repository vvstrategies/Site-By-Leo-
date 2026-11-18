<?php /** Bloco-assinatura: conteúdo próprio de cada região (cards H3; "rotulo" opcional vira etiqueta). Vars: $r. */
$a = $r['assinatura'];
?>
<section class="rg-secao" data-light id="<?= e($a['id'] ?? 'assinatura') ?>" aria-labelledby="rg-assinatura">
  <div class="wrap">
    <header class="rg-cabeca rg-cabeca--centro" data-reveal>
      <span class="rg-filete" aria-hidden="true"></span>
      <h2 id="rg-assinatura" class="t-h2 text-navy"><?= e($a['h2'] ?? '') ?></h2>
      <?php if (!empty($a['intro'])): ?><p><?= e($a['intro']) ?></p><?php endif; ?>
    </header>
    <ul class="rg-cards" data-stagger="0.07">
      <?php foreach ($a['itens'] as $n => $i): ?>
        <li class="rg-card">
          <?php if (!empty($i['rotulo'])): ?>
            <span class="rg-etiqueta"><?= e($i['rotulo']) ?></span>
          <?php else: ?>
            <span class="rg-num" aria-hidden="true"><?= str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <?php endif; ?>
          <h3 class="t-h3 text-navy"><?= e($i['titulo']) ?></h3>
          <p><?= e($i['texto']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php if (!empty($a['cta']['texto'])): ?>
      <div class="rg-secao__acao" data-reveal><?= btn_wa($a['cta']['texto'], ['msg' => $a['cta']['whatsapp'] ?? $r['cta']['whatsapp']]) ?></div>
    <?php endif; ?>
  </div>
</section>
