<?php
/**
 * Seção: Mural de vídeos (Herbo 06) com link do Instagram @pjhigienizacaosp.
 * Dono: B4 (Fase 2). CSS: assets/src/css/secoes/mural-videos.css (fitas: base em avaliacoes.css).
 * JS: fitas.js (loop, carga adiada de imagens/pôsteres e vídeo só toca quando visível; usa data-fita-video, não o video-preguicoso.js) · Mídia: app/data/midia.php (V1–V16, F#).
 * Duas fitas alternadas misturando vídeos, fotos e cartões de avaliação. Fundo azul-50 (home predominantemente clara).
 * Contrato: um único elemento raiz <section class="mural-videos ..."> (o orquestrador posiciona pela home.php).
 */
data('avaliacoes'); // carrega os dados e as funções avaliacoes_*()
$t = data('textos-home')['mural-videos'];
$titulo = e($t['titulo']);
if (!empty($t['destaque'])) {
    $titulo = str_replace(e($t['destaque']) . ',', '<span class="whitespace-nowrap"><strong class="font-bold text-azul">' . e($t['destaque']) . '</strong>,</span>', $titulo, $n);
    if (!$n) {
        $titulo = str_replace(e($t['destaque']), '<strong class="font-bold text-azul">' . e($t['destaque']) . '</strong>', $titulo);
    }
}
// Rótulos curtos dos vídeos (o assunto de cada um); fotos com rótulo e object-position (retrato recortado em moldura mais larga).
$rotulos = [
    'V1' => 'Serviços em um minuto', 'V2' => 'Extração no sofá', 'V3' => 'Proteção contra líquidos', 'V4' => 'Extração no colchão',
    'V5' => 'Do início ao acabamento', 'V6' => 'Preparo do equipamento', 'V7' => 'Cadeiras na varanda', 'V8' => 'Sofá retrátil',
    'V9' => 'Politriz no sofá', 'V10' => 'Raspagem do tecido', 'V11' => 'Extração na chaise', 'V12' => 'Assento de cadeira',
    'V13' => 'Sofá bege', 'V14' => 'Acabamento com pano', 'V15' => 'Teste da água', 'V16' => 'Enxugando as gotas',
];
$fotos = [
    ['F1', 'Higienização de sofá', '50% 55%'], ['F5', 'Persianas e cortinas', '50% 45%'], ['F7', 'Tapetes e carpetes', '50% 50%'],
    ['F3', 'Sofá com cortina', '50% 60%'], ['F8', 'Sofá capitonê', '50% 50%'], ['F4', 'Chaise', '50% 55%'], ['F11', 'Cadeiras', '50% 55%'],
];
// Ordem dos vídeos: primeiro os escolhidos em textos-home, depois os demais (todos os 16 entram).
$ids = $t['midia'] ?? [];
for ($i = 1; $i <= 16; $i++) {
    if (!in_array("V$i", $ids, true)) {
        $ids[] = "V$i";
    }
}
$videos = array_values(array_filter(array_map(fn ($id) => ($m = midia($id)) ? ['id' => $id] + $m : null, $ids)));
// Cartões de avaliação do mural: textos de 131 a 260 caracteres (os da fita das Avaliações têm 50–130, sem repetição) para encher o cartão.
$avals = array_values(array_filter(avaliacoes_todas(false), fn ($a) => mb_strlen($a['texto']) > 130 && mb_strlen($a['texto']) <= 260));
$avals = array_slice($avals, 0, 5);

// Sequência misturada (R R F R A) e distribuição alternada por tipo entre as duas fitas.
$fila = ['v' => $videos, 'f' => $fotos, 'a' => $avals];
$padrao = ['v', 'v', 'f', 'v', 'a'];
$seq = [];
$cont = ['v' => 0, 'f' => 0, 'a' => 0];
while ($fila['v'] || $fila['f'] || $fila['a']) {
    foreach ($padrao as $tipo) {
        if ($fila[$tipo]) {
            $seq[] = [$tipo, array_shift($fila[$tipo])];
        }
    }
}
$fitas = [[], []];
foreach ($seq as [$tipo, $item]) {
    $lado = ($cont[$tipo]++ + ($tipo === 'a' ? 1 : 0)) % 2;
    $fitas[$lado][] = [$tipo, $item];
}
$estrela = '<svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>';
?>
<section class="mural-videos relative overflow-hidden bg-azul-50" aria-labelledby="mural-titulo" data-light>
  <div class="wrap section-y !pb-0 text-center">
    <div class="mx-auto flex max-w-[640px] flex-col items-center">
      <span class="mb-4 block h-[3px] w-10 rounded-full bg-vermelho" aria-hidden="true"></span>
      <p class="t-eyebrow text-azul" data-reveal><?= e($t['kicker']) ?></p>
      <h2 id="mural-titulo" class="t-h2 mt-4 text-ink" data-reveal="lines"><?= $titulo ?></h2>
      <p class="mt-5 max-w-[520px] text-ink/72" data-reveal><?= e($t['texto']) ?></p>
      <a href="<?= e($t['botao']['href']) ?>" class="btn btn--primario mt-8" target="_blank" rel="noopener" data-reveal>
        <?= icon('instagram', 'btn__icon') ?><span class="btn__label"><?= e($t['botao']['texto']) ?></span>
      </a>
    </div>
  </div>

  <div class="mural-videos__fitas mt-10 flex flex-col gap-3 pb-[72px] md:mt-14 md:gap-4 md:pb-[100px]" data-reveal="fade">
    <?php foreach ($fitas as $n => $pecas): ?>
      <div class="fita" data-fita="<?= $n === 0 ? 'esquerda' : 'direita' ?>" data-velocidade="<?= $n === 0 ? 34 : 38 ?>" tabindex="0" role="group" aria-label="Mural de vídeos e fotos dos atendimentos, fileira <?= $n + 1 ?>">
        <div class="fita__pista">
          <div class="fita__trilho" data-fita-trilho>
            <?php foreach ($pecas as [$tipo, $item]): ?>
              <?php if ($tipo === 'v'): ?>
                <figure class="mural-peca mural-peca--reel">
                  <video data-fita-video muted playsinline loop preload="none" width="<?= (int) $item['w'] ?>" height="<?= (int) $item['h'] ?>" data-poster="<?= e(asset(ltrim($item['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($item['src'], '/'))) ?>" aria-label="<?= e($item['alt']) ?>"></video>
                  <span class="mural-peca__selo"><?= icon('instagram') ?></span>
                  <figcaption class="mural-peca__rotulo"><?= e($rotulos[$item['id']] ?? 'Atendimento') ?></figcaption>
                </figure>
              <?php elseif ($tipo === 'f'): ?>
                <?php [$fid, $rotulo, $pos] = $item; $m = midia($fid); ?>
                <figure class="mural-peca mural-peca--foto">
                  <img data-src="<?= e(asset(ltrim($m['sm'] ?? $m['src'], '/'))) ?>" alt="<?= e($m['alt']) ?>" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>" loading="lazy" decoding="async" style="object-position: <?= e($pos) ?>">
                  <figcaption class="mural-peca__rotulo"><?= e($rotulo) ?></figcaption>
                </figure>
              <?php else: ?>
                <figure class="mural-peca mural-peca--aval">
                  <div class="mural-peca__topo">
                    <span class="avaliacao-card__avatar av-<?= avaliacao_cor($item['nome']) ?>" aria-hidden="true"><?= e($item['iniciais']) ?></span>
                    <span class="mural-peca__quem">
                      <span class="mural-peca__nome"><?= e(avaliacao_nome_exibido($item)) ?> · Google</span>
                      <span class="mural-peca__estrelas" role="img" aria-label="<?= (int) $item['estrelas'] ?> de 5 estrelas"><?= str_repeat($estrela, (int) $item['estrelas']) ?></span>
                    </span>
                  </div>
                  <blockquote class="mural-peca__citacao"><?= e($item['texto']) ?></blockquote>
                </figure>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
