<?php
/**
 * Seção: Mural de vídeos (Herbo 06). B3b. CSS: assets/src/css/secoes/mural-videos.css (fitas: base em avaliacoes.css).
 * JS: fitas.js (loop, carga adiada de imagens/pôsteres; vídeo só toca quando visível; usa data-fita-video). Mídia: app/data/midia.php (V01–V22, F#).
 * Botão do Instagram só aparece com href em textos-home (hoje vazio: perfil BY LEO pendente); o CTA por SMS (`cta`) sempre aparece.
 * Duas fitas alternadas misturando vídeos, fotos e cartões de avaliação. Fundo off-white.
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
// Rótulos dos vídeos: textos-home['mural-videos']['rotulos'] (V01..V22, EN). Fotos aprovadas com rótulo e object-position.
// (F01, F05, F08, F11, F13, F18, F19, F20 NÃO são aprovadas: não entram aqui.)
$rotulos = $t['rotulos'] ?? [];
$fotos = [
    ['F07', 'Area rug', '50% 60%'], ['F03', 'Staircase', '50% 60%'], ['F16', 'Bedroom', '50% 60%'], ['F14', 'Sectional, halfway', '50% 50%'],
    ['F17', 'Dining chairs', '50% 55%'], ['F10', 'Living room', '50% 55%'], ['F02', 'Carpet, halfway', '50% 60%'],
];
$temInstagram = trim((string) ($t['botao']['href'] ?? '')) !== '';
// Ordem dos vídeos: primeiro os escolhidos em textos-home, depois os demais (V01–V22, todos entram).
$ids = $t['midia'] ?? [];
for ($i = 1; $i <= 22; $i++) {
    $vid = sprintf('V%02d', $i);
    if (!in_array($vid, $ids, true)) {
        $ids[] = $vid;
    }
}
$videos = array_values(array_filter(array_map(fn ($id) => ($m = midia($id)) ? ['id' => $id] + $m : null, $ids)));
// Cartões de avaliação do mural: as marcadas `mural` em avaliacoes.php (curtas; a fita das Avaliações usa as demais, sem repetição).
$avals = array_values(array_filter(avaliacoes_todas(false), fn ($a) => !empty($a['mural'])));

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
      <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row" data-reveal>
        <?php if (!empty($t['cta'])): ?><?= btn_sms($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? SITE['mensagem_sms']]) ?><?php endif; ?>
        <?php if ($temInstagram): ?><?= btn($t['botao']['texto'], $t['botao']['href'], ['external' => true, 'tipo' => !empty($t['cta']) ? 'secundario' : 'primario', 'icone' => 'instagram', 'class' => !empty($t['cta']) ? 'mural-videos__btn-sec' : '']) ?><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="mural-videos__fitas mt-10 flex flex-col gap-3 pb-[72px] md:mt-14 md:gap-4 md:pb-[100px]" data-reveal="fade">
    <?php foreach ($fitas as $n => $pecas): ?>
      <div class="fita" data-fita="<?= $n === 0 ? 'esquerda' : 'direita' ?>" data-velocidade="<?= $n === 0 ? 34 : 38 ?>" tabindex="0" role="group" aria-label="Videos and photos from real jobs, row <?= $n + 1 ?>">
        <div class="fita__pista">
          <div class="fita__trilho" data-fita-trilho>
            <?php foreach ($pecas as [$tipo, $item]): ?>
              <?php if ($tipo === 'v'): ?>
                <figure class="mural-peca mural-peca--reel">
                  <video data-fita-video muted playsinline loop preload="none" width="<?= (int) $item['w'] ?>" height="<?= (int) $item['h'] ?>" data-poster="<?= e(asset(ltrim($item['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($item['src'], '/'))) ?>" aria-label="<?= e($item['alt']) ?>"></video>
                  <?php if ($temInstagram): ?><span class="mural-peca__selo"><?= icon('instagram') ?></span><?php endif; ?>
                  <figcaption class="mural-peca__rotulo"><?= e($rotulos[$item['id']] ?? 'On the job') ?></figcaption>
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
                      <span class="mural-peca__estrelas" role="img" aria-label="<?= (int) $item['estrelas'] ?> out of 5 stars"><?= str_repeat($estrela, (int) $item['estrelas']) ?></span>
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
