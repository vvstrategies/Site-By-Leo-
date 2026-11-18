<?php
/**
 * Seção: Galeria de antes e depois (Herbo 05, LIGADA; divisor AZUL).
 * Dono: B4 (Fase 2). CSS: assets/src/css/secoes/galeria-antes-depois.css (fitas: base em avaliacoes.css).
 * JS: assets/src/js/modulos/fitas.js · Mídia: app/data/midia.php ('pares'; par12 = real da PJ, os demais do banco).
 * Dípticos parados (antes e depois lado a lado) em duas fitas de sentidos opostos. Pares do banco levam legenda
 * neutra ("imagem ilustrativa"); só o par12 é apresentado como atendimento da PJ. Pares 01, 02 e 07 ficam de fora.
 * Contrato: um único elemento raiz <section class="galeria-antes-depois ..."> (o orquestrador posiciona pela home.php).
 */
$t = data('textos-home')['galeria-antes-depois'];
$titulo = e($t['titulo']);
if (!empty($t['destaque'])) {
    $titulo = str_replace(e($t['destaque']), '<strong class="font-bold text-azul">' . e($t['destaque']) . '</strong>', $titulo);
}
$pares = [];
foreach (data('midia')['pares'] ?? [] as $p) {
    $pares[$p['id']] = $p;
}
// Duas fitas (ordem de leitura; o par real da PJ abre a primeira). Só pares com o mesmo enquadramento.
$fitas = [
    ['par12', 'par03', 'par05', 'par10', 'par09'],
    ['par04', 'par08', 'par06', 'par11'],
];
$rot = $t['rotulos'];
$legenda = function (array $p): string {
    $nome = rtrim(preg_replace('/^(Antes|Depois):\s*/u', '', $p['antes']['alt']), '.');
    $nome = mb_strtoupper(mb_substr($nome, 0, 1)) . mb_substr($nome, 1);
    return $nome; // sem selo "imagem ilustrativa" na foto (pedido do usuário 16/11); a nota da seção cobre os pares do banco
};
$pos = '50% 40%';
?>
<section class="galeria-antes-depois relative overflow-hidden bg-white" aria-labelledby="galeria-titulo" data-light>
  <div class="wrap section-y !pb-0 text-center">
    <div class="mx-auto flex max-w-[640px] flex-col items-center">
      <span class="mb-4 block h-[3px] w-10 rounded-full bg-vermelho" aria-hidden="true"></span>
      <p class="t-eyebrow text-azul" data-reveal><?= e($t['kicker']) ?></p>
      <h2 id="galeria-titulo" class="t-h2 mt-4 text-ink" data-reveal="lines"><?= $titulo ?></h2>
      <p class="mt-5 max-w-[520px] text-ink/72" data-reveal><?= e($t['texto']) ?></p>
    </div>
  </div>

  <div class="galeria-antes-depois__fitas mt-10 flex flex-col gap-6 md:mt-14 md:gap-8" data-reveal="fade">
    <?php foreach ($fitas as $n => $ids): ?>
      <div class="fita" data-fita="<?= $n === 0 ? 'esquerda' : 'direita' ?>" data-velocidade="<?= $n === 0 ? 30 : 34 ?>" tabindex="0" role="group" aria-label="Galeria de antes e depois, fileira <?= $n + 1 ?>">
        <div class="fita__pista">
          <div class="fita__trilho" data-fita-trilho>
            <?php foreach ($ids as $i => $id): if (!isset($pares[$id])) { continue; } $p = $pares[$id]; ?>
              <figure class="par-card">
                <div class="par-card__diptico">
                  <div class="par-card__meia">
                    <img data-src="<?= e(asset(ltrim($p['antes']['src'], '/'))) ?>" alt="<?= e($p['antes']['alt']) ?>" width="<?= (int) $p['antes']['w'] ?>" height="<?= (int) $p['antes']['h'] ?>" loading="lazy" decoding="async" style="object-position: <?= $pos ?>">
                    <span class="par-card__rotulo"><?= e($rot['antes']) ?></span>
                  </div>
                  <div class="par-card__meia">
                    <img data-src="<?= e(asset(ltrim($p['depois']['src'], '/'))) ?>" alt="<?= e($p['depois']['alt']) ?>" width="<?= (int) $p['depois']['w'] ?>" height="<?= (int) $p['depois']['h'] ?>" loading="lazy" decoding="async" style="object-position: <?= $pos ?>">
                    <span class="par-card__rotulo par-card__rotulo--depois"><?= e($rot['depois']) ?></span>
                  </div>
                </div>
                <figcaption class="par-card__legenda"><span class="par-card__num"><?= str_pad((string) ($i + 1 + $n * 5), 2, '0', STR_PAD_LEFT) ?></span><?= e($legenda($p)) ?></figcaption>
              </figure>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($t['cta'])): ?>
    <div class="wrap pt-10 text-center md:pt-12" data-reveal><?= btn_wa($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? '']) ?></div>
  <?php endif; ?>
  <?php if (!empty($t['nota'])): ?>
    <p class="wrap pt-6 text-center text-[13px] leading-5 text-ink/65 pb-8 md:pb-12"><?= e($t['nota']) ?></p>
  <?php endif; ?>
</section>
