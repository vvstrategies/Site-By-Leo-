<?php
/**
 * Seção: Grade de serviços (Herbo 03, véu preto). Dados: app/data/servicos.php (chave 'card') + textos-home.php.
 * Dono: B2 (Fase 2). CSS: assets/src/css/secoes/grade-servicos.css · vídeo do card: modulos/video-preguicoso.js.
 * Card inteiro é um <a> (foco visível); mídia do card pode ser foto (F#) ou vídeo (V#, só com poster até entrar na tela).
 * Contrato: um único elemento raiz <section class="grade-servicos ..."> (o orquestrador posiciona pela home.php).
 */
$t = data('textos-home')['grade-servicos'];
$destacar = static function (string $titulo, ?string $dest): string {
    $h = e($titulo);
    return $dest && str_contains($titulo, $dest) ? str_replace(e($dest), '<strong class="font-bold">' . e($dest) . '</strong>', $h) : $h;
};
// recorte por mídia (object-position), para não cortar o assunto no quadrado
$pos = ['F06' => '50% 55%', 'F17' => '50% 50%', 'F14' => '50% 45%', 'F07' => '50% 88%', 'F23' => '50% 58%'];
// serviços.php só usa mídia aprovada: sem trocas (o card de mattress usa F23, imagem gerada)
$trocas = [];
?>
<section class="grade-servicos relative isolate overflow-hidden bg-white" aria-labelledby="grade-servicos-titulo">
  <div class="wrap section-y">
    <header class="m-centro mx-auto max-w-[680px] text-center" data-stagger>
      <img src="<?= asset('assets/img/icons/line-red.svg') ?>" alt="" aria-hidden="true" width="169" height="5" class="mx-auto h-[5px] w-[169px]">
      <p class="t-eyebrow mt-6 text-azul"><?= e($t['kicker']) ?></p>
      <h2 id="grade-servicos-titulo" class="t-h2 mt-3 text-navy"><?= $destacar($t['titulo'], $t['destaque'] ?? null) ?></h2>
      <p class="mx-auto mt-5 max-w-[520px] text-ink/72"><?= e($t['texto']) ?></p>
    </header>

    <ul class="grade-servicos__grade mt-12 lg:mt-16" data-stagger="0.08">
      <?php foreach (data('servicos') as $slug => $s):
          $c = $s['card'] ?? null;
          if (!$c) { continue; }
          $mid = $trocas[$c['midia']] ?? $c['midia'];
          $m = midia($mid);
          $video = str_starts_with($mid, 'V');
      ?>
        <li>
          <a href="/services/<?= e($slug) ?>" class="grade-servicos__card group">
            <?php if ($m && $video): ?>
              <video class="grade-servicos__midia" data-video-preguicoso muted loop playsinline preload="none" poster="<?= e(asset(ltrim($m['poster'], '/'))) ?>" data-src="<?= e(asset(ltrim($m['src'], '/'))) ?>" aria-hidden="true" tabindex="-1" width="<?= (int) $m['w'] ?>" height="<?= (int) $m['h'] ?>"></video>
            <?php elseif ($m): ?>
              <?= img(ltrim(preg_replace('/\.webp$/', '', $m['src']), '/'), '', 'grade-servicos__midia', ['sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 50vw', 'attrs' => ['style' => 'object-position:' . ($pos[$mid] ?? '50% 50%'), 'aria-hidden' => 'true']]) ?>
            <?php endif; ?>
            <span class="grade-servicos__abrir" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8.5 7H17v8.5"/></svg></span>
            <span class="grade-servicos__corpo">
              <span class="t-h3 grade-servicos__titulo"><?= e($c['titulo']) ?></span>
              <span class="grade-servicos__frase"><?= e($c['frase']) ?></span>
              <span class="grade-servicos__link"><?= e($t['link_card']) ?><?= icon('chevron', 'grade-servicos__seta h-[10px] w-[17px]') ?></span>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="mt-12 flex flex-col items-center justify-center gap-3 sm:flex-row" data-reveal>
      <?php if (!empty($t['cta'])): ?><?= btn_sms($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? '']) ?><?php endif; ?>
      <?= btn($t['botao']['texto'], $t['botao']['href'], ['tipo' => !empty($t['cta']) ? 'secundario' : 'primario', 'class' => !empty($t['cta']) ? 'btn--sobre-claro' : '']) ?>
    </div>
  </div>
</section>
