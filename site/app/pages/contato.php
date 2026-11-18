<?php
/** Contato (base Riveliny, Figma v2 `1422:734`). Formulário com PRG (POST → 303 → GET).
 *  Adaptado pela Fundação (F0) com os dados da PJ; dono na Fase 3: P4. */
require APP . '/lib/contato.php';
contato_sessao();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $r = contato_processar($_POST);
    if ($r['ok']) {
        header('Location: /contato?enviado=1#formulario', true, 303);
        exit;
    }
    $_SESSION['contato_flash'] = $r;
    header('Location: /contato#formulario', true, 303);
    exit;
}
$flash = $_SESSION['contato_flash'] ?? null;
unset($_SESSION['contato_flash']);
$erros = $flash['erros'] ?? [];
$v = $flash['dados'] ?? [];
$enviado = isset($_GET['enviado']);
$csrf = contato_csrf();

$t = data('institucional')['contato'];
$page = 'contato';
$headerTema = 'escuro';
$meta = $t['meta'];
$semExt = static fn (array $m): string => preg_replace('/\.webp$/', '', ltrim($m['src'], '/'));
$f1 = midia('F11');
$campo = static function (string $nome) use ($erros): string {
    return isset($erros[$nome]) ? ' aria-invalid="true" aria-describedby="erro-' . $nome . '"' : '';
};
$erro = static function (string $nome) use ($erros): string {
    return isset($erros[$nome]) ? '<p class="contato-erro" id="erro-' . $nome . '">' . e($erros[$nome]) . '</p>' : '';
};
require APP . '/partials/layout-start.php';
?>

<!-- ============================================================ HERO -->
<section class="pg-hero" data-hero>
  <div class="wrap pg-hero__grid">
    <div class="pg-hero__texto">
      <span class="pg-filete" aria-hidden="true" data-hero-item></span>
      <p class="t-eyebrow pg-kicker" data-hero-item><?= e($t['kicker']) ?></p>
      <h1 class="t-h1 text-navy" data-hero-item data-split="lines"><?= $t['titulo'] ?></h1>
      <p class="pg-hero__intro" data-hero-item><?= e($t['intro']) ?></p>
      <div class="mt-8 flex flex-wrap gap-4 max-lg:justify-center" data-hero-item>
        <?= btn_wa('Falar no WhatsApp') ?>
        <?= btn('Enviar mensagem', '#formulario', ['tipo' => 'claro', 'class' => 'btn--contorno']) ?>
      </div>
      <p class="mt-6 text-ink/65 t-small" data-hero-item><?= e(SITE['whatsapp_label']) ?> · <?= e(SITE['horario']) ?></p>
    </div>
    <div class="contato-visual mx-auto w-full max-w-[420px] lg:max-w-none" data-hero-item="media">
      <div class="pg-frame pg-frame--retrato">
        <?php if ($f1): ?><?= img($semExt($f1), $f1['alt'], '', ['eager' => true, 'sizes' => '(min-width: 1024px) 480px, 90vw', 'attrs' => ['style' => 'object-position:50% 50%']]) ?><?php endif; ?>
      </div>
      <a href="<?= e(wa()) ?>" target="_blank" rel="noopener" class="contato-selo">
        <?= icon('contato-whatsapp', 'size-10 flex-none') ?>
        <span><strong class="block">Chame no WhatsApp</strong><span class="t-small"><?= e(SITE['whatsapp_label']) ?></span></span>
      </a>
    </div>
  </div>
</section>

<!-- ============================================================ ASSUNTOS -->
<section class="pg-secao bg-white " data-light aria-labelledby="contato-assuntos" style="padding-bottom:48px">
  <div class="wrap">
    <div class="pg-cabeca pg-cabeca--centro" data-reveal>
      <h2 id="contato-assuntos" class="t-h3 text-navy"><?= e($t['assuntos_titulo']) ?></h2>
    </div>
    
    <ul class="contato-chips" data-stagger="0.05">
      <?php foreach ($t['assuntos'] as $a): ?>
        <li><a class="contato-chip" href="<?= e($a['msg'] !== '' ? wa($a['msg']) : wa()) ?>" target="_blank" rel="noopener"><?= e($a['rotulo']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <?php if (!empty($t['o_que_mandar'])): ?>
      <div class="contato-mandar" data-reveal>
        <h3 class="t-h3 text-navy"><?= e($t['o_que_mandar']['titulo']) ?></h3>
        <ul>
          <?php foreach ($t['o_que_mandar']['itens'] as $i): ?><li><?= e($i) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============================================================ FORMULÁRIO + CANAIS -->
<section id="formulario" class="relative overflow-x-clip bg-azul-50" data-light>
  <div class="wrap grid gap-4 py-[72px] lg:grid-cols-[minmax(0,860px)_428px] lg:justify-between lg:py-[100px]">

    <div class="rounded-[32px] border border-ink/8 bg-white p-6 md:p-12" data-reveal>
      <h2 class="t-h2 font-bold text-black">Envie sua mensagem</h2>
      <p class="t-small mt-2 text-ink/60">Campos com * são obrigatórios.</p>

      <?php if ($enviado): ?>
        <div class="contato-aviso contato-aviso--ok mt-8" role="status" tabindex="-1" data-focus>
          <strong class="font-bold">Mensagem enviada!</strong> Obrigado pelo contato. <?= e($t['depois_envio']) ?>
        </div>
      <?php elseif (isset($erros['_form'])): ?>
        <div class="contato-aviso contato-aviso--erro mt-8" role="alert"><?= e($erros['_form']) ?></div>
      <?php elseif ($erros): ?>
        <div class="contato-aviso contato-aviso--erro mt-8" role="alert">Confira os campos destacados abaixo.</div>
      <?php endif; ?>

      <form method="post" action="/contato#formulario" class="mt-8 grid gap-5 md:grid-cols-2" novalidate>
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <div class="contato-hp" aria-hidden="true"><label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <div class="md:col-span-2">
          <label for="f-nome" class="contato-label">Nome completo<span aria-hidden="true">*</span></label>
          <input id="f-nome" name="nome" type="text" class="contato-input" placeholder="Seu nome" autocomplete="name" required maxlength="120" value="<?= e($v['nome'] ?? '') ?>"<?= $campo('nome') ?>>
          <?= $erro('nome') ?>
        </div>
        <div>
          <label for="f-email" class="contato-label">E-mail</label>
          <input id="f-email" name="email" type="email" class="contato-input" placeholder="seu@email.com" autocomplete="email" inputmode="email" maxlength="160" value="<?= e($v['email'] ?? '') ?>"<?= $campo('email') ?>>
          <?= $erro('email') ?>
        </div>
        <div>
          <label for="f-tel" class="contato-label">Telefone / WhatsApp</label>
          <input id="f-tel" name="telefone" type="tel" class="contato-input" placeholder="(00) 00000-0000" autocomplete="tel-national" inputmode="tel" maxlength="20" value="<?= e($v['telefone'] ?? '') ?>"<?= $campo('telefone') ?>>
          <?= $erro('telefone') ?>
        </div>
        <div class="md:col-span-2">
          <label for="f-assunto" class="contato-label">Assunto</label>
          <div class="relative">
            <select id="f-assunto" name="assunto" class="contato-input appearance-none pr-12"<?= $campo('assunto') ?>>
              <?php foreach (CONTATO_ASSUNTOS as $a): ?>
                <option value="<?= e($a) ?>"<?= ($v['assunto'] ?? 'Orçamento de sofá') === $a ? ' selected' : '' ?>><?= e($a) ?></option>
              <?php endforeach; ?>
            </select>
            <?= icon('contato-chevron', 'pointer-events-none absolute right-5 top-1/2 h-[10px] w-[17px] -translate-y-1/2 rotate-180 text-black') ?>
          </div>
          <?= $erro('assunto') ?>
        </div>
        <div class="md:col-span-2">
          <label for="f-msg" class="contato-label">Mensagem<span aria-hidden="true">*</span></label>
          <textarea id="f-msg" name="mensagem" rows="5" class="contato-input h-[140px] resize-y py-4" placeholder="Como podemos ajudar?" required maxlength="4000"<?= $campo('mensagem') ?>><?= e($v['mensagem'] ?? '') ?></textarea>
          <?= $erro('mensagem') ?>
        </div>
        <div class="md:col-span-2">
          <label class="flex cursor-pointer items-start gap-3 t-small text-ink/75">
            <input type="checkbox" name="consentimento" value="1" class="contato-check" required<?= !empty($v['consentimento']) ? ' checked' : '' ?><?= $campo('consentimento') ?>>
            <span>Autorizo o uso dos meus dados para resposta a este contato, conforme a <a href="/politica-de-privacidade#finalidades" class="underline underline-offset-2">Política de Privacidade</a>. *</span>
          </label>
          <?= $erro('consentimento') ?>
        </div>
        <div class="md:col-span-2">
          <button type="submit" class="btn btn--primario"><span class="btn__label">Enviar mensagem</span></button>
        </div>
      </form>
    </div>

    <div class="flex flex-col gap-4" data-stagger="0.12">
      <div class="hcard rounded-[32px] border border-ink/8 p-9 [--hc-bg:#fff]">
        <?= icon('contato-whatsapp', 'hc-icon size-12') ?>
        <h3 class="hc-title t-h3 mt-5 max-w-[356px]">Fale direto com a PJ pelo WhatsApp</h3>
        <p class="hc-muted t-small mt-1"><?= e(SITE['whatsapp_label']) ?></p>
        <div class="mt-6"><?= btn_wa('Falar no WhatsApp') ?></div>
      </div>
      <div class="hcard rounded-[32px] border border-ink/8 p-9 [--hc-bg:#fff]">
        <?= icon('contato-pin', 'hc-icon h-10 w-[31px]') ?>
        <h3 class="hc-title t-h3 mt-4">Endereço e horário</h3>
        <p class="hc-muted t-small mt-1"><?= e(SITE['endereco']) ?></p>
        <p class="hc-muted t-small mt-1"><?= e(SITE['horario']) ?></p>
        <div class="mt-6"><?= btn('Ver áreas atendidas', '/areas-atendidas', ['class' => 'hcard__btn']) ?></div>
      </div>
      <div class="hcard rounded-[32px] border border-ink/8 p-9 [--hc-bg:#fff]">
        <?= icon('instagram', 'hc-icon size-10') ?>
        <h3 class="hc-title t-h3 mt-4">Acompanhe no Instagram</h3>
        <p class="hc-muted t-small mt-1"><?= e(SITE['instagram_label']) ?>: serviços e resultados do dia a dia.</p>
        <div class="mt-6"><?= btn('Abrir o Instagram', SITE['instagram'], ['external' => true, 'class' => 'hcard__btn']) ?></div>
      </div>
    </div>
  </div>
</section>

<?php require APP . '/partials/layout-end.php'; ?>
