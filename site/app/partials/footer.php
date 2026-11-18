<?php
/**
 * Rodapé (base Riveliny, Figma 1351:28, versão compacta). Dono na Fase 2: B3.
 * Links de serviços vêm de app/data/servicos.php; institucionais, de NAV.
 */
$redes = [
    ['WhatsApp', wa(SITE['mensagem_wa']), 'whatsapp', SITE['whatsapp_label']],
    ['Instagram', SITE['instagram'], 'instagram', SITE['instagram_label']],
];
?>
<footer class="site-footer border-t border-white/10 bg-night text-white">
  <div class="wrap flex flex-col gap-10 pb-8 pt-14 lg:gap-12 lg:pt-16">
    <div class="grid grid-cols-2 gap-x-6 gap-y-9 lg:grid-cols-[1.4fr_1fr_1fr_1.3fr] lg:gap-8">
      <div class="col-span-2 flex flex-col gap-5 lg:col-span-1 lg:gap-4">
        <a href="/" aria-label="PJ Higienização — página inicial" class="block w-fit flex-none">
          <img src="<?= asset('assets/img/marca/pj-logo-horizontal-branca.svg') ?>" alt="PJ Higienização" width="276" height="56" loading="lazy" class="h-[48px] w-auto lg:h-[56px]">
        </a>
        <address class="t-small flex flex-col gap-1 not-italic text-white/75">
          <span><?= e(SITE['endereco_partes']['rua']) ?>, <?= e(SITE['endereco_partes']['bairro']) ?></span>
          <span><?= e(SITE['endereco_partes']['cidade']) ?>-<?= e(SITE['endereco_partes']['uf']) ?>, CEP <?= e(SITE['endereco_partes']['cep']) ?></span>
          <span><?= e(SITE['horario']) ?></span>
        </address>
      </div>
      <nav class="flex flex-col gap-4" aria-label="Institucional">
        <p class="t-eyebrow text-white/60">Institucional /</p>
        <ul class="t-small rodape__lista flex flex-col gap-2.5 text-white/85">
          <?php foreach (NAV as [$href, $label]): if ($href === '/servicos') continue; ?>
            <li><a href="<?= $href ?>"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <nav class="flex flex-col gap-4" aria-label="Serviços">
        <p class="t-eyebrow text-white/60">Serviços /</p>
        <ul class="t-small rodape__lista flex flex-col gap-2.5 text-white/85">
          <?php foreach (data('servicos') as $slug => $s): ?>
            <li><a href="<?= e(url_servico($slug)) ?>"><?= e($s['nome']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="col-span-2 flex flex-col gap-4 sm:col-span-2 lg:col-span-1">
        <p class="t-eyebrow text-white/60">Contato /</p>
        <ul class="flex flex-row flex-wrap items-start gap-3 lg:flex-col lg:gap-2.5">
          <?php foreach ($redes as [$nome, $url, $ic, $txt]): ?>
            <li>
              <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="rede" aria-label="<?= e($nome . ': ' . $txt) ?>">
                <span class="rede__icone"><?= icon($ic, 'size-[15px]') ?></span>
                <span class="rede__texto"><?= e($txt) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <nav class="rodape__regioes" aria-label="Regiões atendidas">
      <p class="t-eyebrow text-white/60">Atendemos /</p>
      <ul class="t-small flex flex-wrap gap-x-5 gap-y-2 text-white/85">
        <?php foreach (data('regioes') as $slug => $r): ?>
          <li><a href="<?= e(url_regiao((string) $slug)) ?>" class="rodape__link"><?= e((string) ($r['nome'] ?? $slug)) ?></a></li>
        <?php endforeach; ?>
        <li><a href="/areas-atendidas" class="rodape__link font-semibold text-white">Todas as áreas</a></li>
      </ul>
    </nav>
    <div class="t-small flex flex-col gap-5 border-t border-white/10 pt-6 text-white/65 lg:flex-row lg:items-center lg:justify-between">
      <p>© <?= date('Y') ?> <?= e(SITE['name']) ?> · <?= e(SITE['razao_social']) ?> · CNPJ <?= e(SITE['cnpj']) ?>. Todos os direitos reservados.</p>
      <div class="rodape__legal flex flex-wrap gap-x-7 gap-y-0">
        <a href="/politica-de-privacidade">Política de privacidade</a>
        <button type="button" class="transition-colors hover:text-white" data-cookie-config>Preferências de cookies</button>
        <a href="#topo" class="inline-flex items-center gap-1.5 text-white/85" data-to-top>Voltar ao topo<?= icon('topo', 'size-3') ?></a>
      </div>
    </div>
  </div>
</footer>
