<?php
/**
 * Seção: Galeria de antes e depois (Herbo 05; divisor dourado).
 * Dono: B3a. CSS: assets/src/css/secoes/galeria-antes-depois.css (fitas: base em avaliacoes.css).
 * JS: assets/src/js/modulos/fitas.js · Mídia: app/data/midia.php ('pares').
 * Dípticos parados (antes e depois lado a lado) em duas fitas de sentidos opostos. Pares reais do cliente + pares gerados
 * (origem 'gerada-ia', marcados com * na legenda e explicados na nota de rodapé 'nota_banco'; nunca selo sobre a foto).
 * Contrato: um único elemento raiz <section class="galeria-antes-depois ..."> (o orquestrador posiciona pela home.php).
 */
$t = data('textos-home')['galeria-antes-depois'];
$titulo = e($t['titulo']);
if (!empty($t['destaque'])) {
    $titulo = str_replace(e($t['destaque']), '<strong class="font-bold">' . e($t['destaque']) . '</strong>', $titulo);
}
$pares = [];
foreach (data('midia')['pares'] ?? [] as $p) {
    $pares[$p['id']] = $p;
}
// Duas fitas (ordem de leitura; pares reais abrem cada fita, gerados intercalados). Só pares com o mesmo enquadramento.
$fitas = [
    ['par01', 'par05', 'par06', 'par04'],
    ['par02', 'par07', 'par03', 'par08'],
];
$gerado = fn(array $p): bool => ($p['origem'] ?? '') === 'gerada-ia';
$temGerado = false;
foreach ($fitas as $ids) {
    foreach ($ids as $id) {
        if (isset($pares[$id]) && $gerado($pares[$id])) { $temGerado = true; }
    }
}
$nota = $temGerado ? ($t['nota_banco'] ?? '') : ($t['nota'] ?? '');
$img = function (array $m): string {
    $srcset = !empty($m['sm'])
        ? ' data-srcset="' . e(asset(ltrim($m['sm'], '/'))) . ' 400w, ' . e(asset(ltrim($m['src'], '/'))) . ' ' . (int) $m['w'] . 'w" sizes="(min-width: 768px) 220px, 140px"'
        : '';
    return '<img data-src="' . e(asset(ltrim($m['src'], '/'))) . '"' . $srcset . ' alt="' . e($m['alt']) . '" width="' . (int) $m['w'] . '" height="' . (int) $m['h'] . '" loading="lazy" decoding="async">';
};
$num = 0;
$rot = $t['rotulos'];
$legenda = function (array $p): string {
    $nome = rtrim($p['legenda'] ?? preg_replace('/^(Before|After):\s*/u', '', $p['antes']['alt']), '.');
    $nome = mb_strtoupper(mb_substr($nome, 0, 1)) . mb_substr($nome, 1);
    return $nome; // sem selo "imagem ilustrativa" na foto (pedido do usuário 16/11); a nota da seção cobre os pares gerados
};
?>
<section class="galeria-antes-depois relative overflow-hidden bg-white" aria-labelledby="galeria-titulo" data-light>
  <div class="wrap section-y !pb-0 text-center">
    <div class="mx-auto flex max-w-[640px] flex-col items-center">
      <span class="mb-4 block h-[3px] w-10 rounded-full bg-vermelho" aria-hidden="true"></span>
      <p class="t-eyebrow text-azul" data-reveal><?= e($t['kicker']) ?></p>
      <h2 id="galeria-titulo" class="t-h2 mt-4 text-ink" data-reveal><?= $titulo ?></h2>
      <p class="mt-5 max-w-[520px] text-ink/72" data-reveal><?= e($t['texto']) ?></p>
    </div>
  </div>

  <div class="galeria-antes-depois__fitas mt-10 flex flex-col gap-6 md:mt-14 md:gap-8" data-reveal="fade">
    <?php foreach ($fitas as $n => $ids): ?>
      <div class="fita" data-fita="<?= $n === 0 ? 'esquerda' : 'direita' ?>" data-velocidade="<?= $n === 0 ? 30 : 34 ?>" tabindex="0" role="group" aria-label="Before and after gallery, row <?= $n + 1 ?>">
        <div class="fita__pista">
          <div class="fita__trilho" data-fita-trilho>
            <?php foreach ($ids as $id): if (!isset($pares[$id])) { continue; } $p = $pares[$id]; $num++; ?>
              <figure class="par-card">
                <div class="par-card__diptico">
                  <div class="par-card__meia">
                    <?= $img($p['antes']) ?>
                    <span class="par-card__rotulo"><?= e($rot['antes']) ?></span>
                  </div>
                  <div class="par-card__meia">
                    <?= $img($p['depois']) ?>
                    <span class="par-card__rotulo par-card__rotulo--depois"><?= e($rot['depois']) ?></span>
                  </div>
                </div>
                <figcaption class="par-card__legenda"><span class="par-card__num"><?= str_pad((string) $num, 2, '0', STR_PAD_LEFT) ?></span><span><?= e($legenda($p)) ?><?= $gerado($p) ? '<sup class="par-card__ast" aria-hidden="true">*</sup>' : '' ?></span></figcaption>
              </figure>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($t['cta'])): ?>
    <div class="wrap pt-10 text-center md:pt-12" data-reveal><?= btn_sms($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? '']) ?></div>
  <?php endif; ?>
  <?php if ($nota !== ''): ?>
    <p class="wrap pt-6 text-center text-[13px] leading-5 text-ink/65 pb-8 md:pb-12"><?= e($nota) ?></p>
  <?php endif; ?>
</section>
