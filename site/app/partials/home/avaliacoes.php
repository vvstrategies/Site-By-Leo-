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
?>
<section class="avaliacoes relative overflow-hidden bg-azul-50" id="reviews" aria-labelledby="avaliacoes-titulo" data-light>
  <div class="wrap pt-14 text-center md:pt-20">
    <div class="mx-auto flex max-w-[640px] flex-col items-center">
      <span class="mb-4 block h-[3px] w-10 rounded-full bg-vermelho" aria-hidden="true"></span>
      <p class="t-eyebrow text-azul" data-reveal><?= e($t['kicker']) ?></p>
      <h2 id="avaliacoes-titulo" class="t-h2 mt-4 text-ink" data-reveal="lines"><?= $titulo ?></h2>
    </div>
  </div>

  <?php partial('avaliacoes-fitas'); ?>

  <div class="wrap pb-14 pt-8 text-center md:pb-20" data-reveal>
    <div class="flex flex-col items-center justify-center gap-3 sm:flex-row">
      <?php if (!empty($t['cta'])): ?><?= btn_sms($t['cta']['texto'], ['msg' => $t['cta']['mensagem'] ?? SITE['mensagem_sms']]) ?><?php endif; ?>
      <?= btn($t['botao']['texto'], $t['botao']['href'], ['external' => true, 'tipo' => 'primario', 'class' => '!bg-transparent !text-azul border border-azul hover:!bg-azul-50']) ?>
    </div>
  </div>
</section>
