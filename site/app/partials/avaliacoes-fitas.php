<?php
/**
 * Componente: as duas fitas de avaliações do Google (cartões com avatar de iniciais, nome, estrelas, data e texto).
 * Usado na home (home/avaliacoes.php) e no /about. CSS: secoes/avaliacoes.css (.avaliacoes__fitas, .avaliacao-card, .fita*).
 * JS: modulos/fitas.js. Dados: app/data/avaliacoes.php.
 */
data('avaliacoes'); // carrega os dados e as funções avaliacoes_*()
// Na fita entra o texto do cartão (`trecho` fiel quando a avaliação é longa, senão o texto inteiro) com até 270 caracteres;
// as avaliações marcadas `mural` ficam para o mural de vídeos (sem repetição na home). Cartões da mesma fita têm a mesma altura (flex stretch).
$cabem = [];
foreach (avaliacoes_todas(false) as $a) {
    $a['texto'] = $a['trecho'] ?? $a['texto'];
    if (empty($a['mural']) && mb_strlen($a['texto']) <= 270) {
        $cabem[] = $a;
    }
}
$fitas = [[], []];
foreach ($cabem as $i => $a) {
    $fitas[$i % 2][] = $a;
}
$cores = array_map('avaliacao_cores', $fitas);
$estrela = '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>';
?>
  <div class="avaliacoes__fitas mt-8 flex flex-col gap-3 md:mt-10 md:gap-4" data-reveal="fade">
    <?php foreach ($fitas as $n => $itens): ?>
      <div class="fita" data-fita="<?= $n === 0 ? 'esquerda' : 'direita' ?>" data-velocidade="<?= $n === 0 ? 32 : 36 ?>" tabindex="0" role="group" aria-label="Customer reviews on Google, row <?= $n + 1 ?>">
        <div class="fita__pista">
          <div class="fita__trilho" data-fita-trilho>
            <?php foreach ($itens as $k => $a): ?>
              <article class="avaliacao-card">
                <header class="avaliacao-card__topo">
                  <span class="avaliacao-card__avatar av-<?= $cores[$n][$k] ?>" aria-hidden="true"><?= e($a['iniciais']) ?></span>
                  <span class="avaliacao-card__nome"><?= e(avaliacao_nome_exibido($a)) ?></span>
                </header>
                <div class="avaliacao-card__meta">
                  <span class="avaliacao-card__estrelas" role="img" aria-label="<?= (int) $a['estrelas'] ?> out of 5 stars"><?= str_repeat($estrela, (int) $a['estrelas']) ?></span>
                  <span class="avaliacao-card__data"><?= e($a['mesAno']) ?></span>
                </div>
                <p class="avaliacao-card__texto"><?= e($a['texto']) ?></p>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

