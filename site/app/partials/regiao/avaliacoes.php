<?php /** 3 avaliações do Google (cartão como o da home); o trio varia por região. Vars: $r, $slug, $todas. */
$pool = array_values(array_filter(avaliacoes_destaques(), fn ($a) => mb_strlen($a['texto']) <= 300));
$idx = (int) array_search($slug, array_keys($todas), true);
$escolhidas = [];
foreach (($r['avaliacoes_escolhidas'] ?? []) as $nome) {
    foreach (avaliacoes_todas(false) as $a) {
        if ($a['nome'] === $nome) { $escolhidas[] = $a; break; }
    }
}
if (count($escolhidas) < 3) {
    $escolhidas = [];
    for ($k = 0; $k < 3 && $pool; $k++) {
        $escolhidas[] = $pool[($idx * 3 + $k) % count($pool)];
    }
}
$res = avaliacoes_resumo();
$estrela = '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>';
?>
<section class="rg-secao" data-light aria-labelledby="rg-avaliacoes">
  <div class="wrap">
    <header class="rg-cabeca rg-cabeca--centro" data-reveal>
      <span class="rg-filete" aria-hidden="true"></span>
      <h2 id="rg-avaliacoes" class="t-h2 text-navy">Rated <strong class="font-bold text-azul"><?= e($res['nota']) ?></strong> on Google</h2>
      <p><?= e($r['avaliacoes_intro'] ?? ((int) $res['total'] . ' reviews from BY LEO customers. Here are three:')) ?></p>
    </header>
    <div class="rg-avaliacoes" data-stagger="0.08">
      <?php foreach ($escolhidas as $n => $a): $longo = mb_strlen($a['texto']) > 230; ?>
        <article class="avaliacao-card rg-avaliacao">
          <header class="avaliacao-card__topo">
            <span class="avaliacao-card__avatar av-<?= avaliacao_cor($a['nome']) ?>" aria-hidden="true"><?= e($a['iniciais']) ?></span>
            <span class="avaliacao-card__nome"><?= e($a['nome']) ?></span>
          </header>
          <div class="avaliacao-card__meta">
            <span class="avaliacao-card__estrelas" role="img" aria-label="<?= (int) $a['estrelas'] ?> out of 5 stars"><?= str_repeat($estrela, (int) $a['estrelas']) ?></span>
            <span class="avaliacao-card__data"><?= e($a['mesAno']) ?></span>
          </div>
          <p class="avaliacao-card__texto<?= $longo ? ' rg-av-corte' : '' ?>" id="rg-av-<?= $n ?>"><?= e($a['texto']) ?></p>
          <?php if ($longo): ?><button type="button" class="rg-av-mais" aria-expanded="false" aria-controls="rg-av-<?= $n ?>">Ler mais</button><?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="mt-10 text-center" data-reveal><?= btn('See all on Google', avaliacoes_perfil_url(), ['external' => true, 'tipo' => 'claro', 'class' => 'btn--contorno']) ?></div>
  </div>
</section>
<script>
document.querySelectorAll('.rg-av-mais').forEach(function (b) {
  var p0 = document.getElementById(b.getAttribute('aria-controls'));
  if (p0 && p0.scrollHeight <= p0.clientHeight + 1) { b.hidden = true; return; }
  b.addEventListener('click', function () {
    var p = document.getElementById(b.getAttribute('aria-controls'));
    var aberto = p.classList.toggle('is-aberto');
    b.setAttribute('aria-expanded', String(aberto));
    b.textContent = aberto ? 'Ler menos' : 'Ler mais';
  });
});
</script>
