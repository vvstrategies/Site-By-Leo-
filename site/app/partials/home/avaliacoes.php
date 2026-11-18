<?php
/**
 * Seção: Avaliações do Google (Herbo 02, fita dupla). Dados: app/data/avaliacoes.php; textos: textos-home.php.
 * CSS: assets/src/css/secoes/avaliacoes.css (também traz o CSS base das fitas). JS: modulos/fitas.js.
 * Sem foto de perfil: avatar com as iniciais, cor por nome. Sem nota/contagem (pendente: Leo confirmar no GBP).
 * Contrato: um único elemento raiz <section class="avaliacoes ..."> (o orquestrador posiciona pela home.php).
 */
data('avaliacoes'); // carrega os dados e as funções avaliacoes_*()
$t = data('textos-home')['avaliacoes'];
$titulo = e($t['titulo']);
if (!empty($t['destaque'])) {
    $titulo = str_replace(e($t['destaque']), '<strong class="font-bold text-azul">' . e($t['destaque']) . '</strong>', $titulo);
}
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
<section class="avaliacoes relative overflow-hidden bg-azul-50" id="reviews" aria-labelledby="avaliacoes-titulo" data-light>
  <div class="wrap section-y !pb-0 text-center">
    <div class="mx-auto flex max-w-[640px] flex-col items-center">
      <span class="mb-4 block h-[3px] w-10 rounded-full bg-vermelho" aria-hidden="true"></span>
      <p class="t-eyebrow text-azul" data-reveal><?= e($t['kicker']) ?></p>
      <h2 id="avaliacoes-titulo" class="t-h2 mt-4 text-ink" data-reveal="lines"><?= $titulo ?></h2>
      <p class="mt-5 max-w-[520px] text-ink/72" data-reveal><?= e($t['texto']) ?></p>
    </div>
  </div>

  <div class="avaliacoes__fitas mt-10 flex flex-col gap-3 md:mt-14 md:gap-4" data-reveal="fade">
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

  <div class="wrap pb-[72px] pt-10 text-center md:pb-[100px]" data-reveal>
    <div class="flex flex-col items-center justify-center gap-3 sm:flex-row">
      <?php if (!empty($t['cta'])): ?><?= btn_sms($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? SITE['mensagem_sms']]) ?><?php endif; ?>
      <?= btn($t['botao']['texto'], $t['botao']['href'], ['external' => true, 'tipo' => 'primario', 'class' => '!bg-transparent !text-azul border border-azul hover:!bg-azul-50']) ?>
    </div>
  </div>
</section>
