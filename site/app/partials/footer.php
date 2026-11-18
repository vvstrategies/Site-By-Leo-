<?php
/**
 * Rodapé (base Riveliny, Figma 1351:28, versão compacta). Dono na Fase 2: B3.
 * Links de serviços vêm de app/data/servicos.php; institucionais, de NAV. Só SMS e ligação.
 */
$contatos = [
    ['Text', sms(SITE['mensagem_sms']), 'sms', 'Text Leo: ' . SITE['telefone_label']],
    ['Call', tel(), 'phone', 'Call: ' . SITE['telefone_label']],
];
?>
<footer class="site-footer border-t border-white/10 bg-night text-white">
  <div class="wrap flex flex-col gap-10 pb-8 pt-14 lg:gap-12 lg:pt-16">
    <div class="grid grid-cols-2 gap-x-6 gap-y-9 lg:grid-cols-[1.4fr_1fr_1fr_1.3fr] lg:gap-8">
      <div class="col-span-2 flex flex-col gap-5 lg:col-span-1 lg:gap-4">
        <a href="/" aria-label="BY LEO, Carpet &amp; Upholstery Care: home" class="block w-fit flex-none">
          <img src="<?= asset('assets/img/marca/by-leo-horizontal.svg') ?>" alt="BY LEO, Carpet &amp; Upholstery Care" width="146" height="40" loading="lazy" class="h-[48px] w-auto lg:h-[56px]">
        </a>
        <address class="t-small flex flex-col gap-1 not-italic text-white/75">
          <span>Mobile service at your home</span>
          <span><?= e(SITE['area']) ?></span>
        </address>
      </div>
      <nav class="flex flex-col gap-4" aria-label="Company">
        <p class="t-eyebrow text-white/60">Company /</p>
        <ul class="t-small rodape__lista flex flex-col gap-2.5 text-white/85">
          <?php foreach (NAV as [$href, $label]): if ($href === '/services') continue; ?>
            <li><a href="<?= $href ?>"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <nav class="flex flex-col gap-4" aria-label="Services">
        <p class="t-eyebrow text-white/60">Services /</p>
        <ul class="t-small rodape__lista flex flex-col gap-2.5 text-white/85">
          <?php foreach (data('servicos') as $slug => $s): ?>
            <li><a href="<?= e(url_servico($slug)) ?>"><?= e($s['nome']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <div class="col-span-2 flex flex-col gap-4 sm:col-span-2 lg:col-span-1">
        <p class="t-eyebrow text-white/60">Contact /</p>
        <ul class="flex flex-row flex-wrap items-start gap-3 lg:flex-col lg:gap-2.5">
          <?php foreach ($contatos as [$nome, $url, $ic, $txt]): ?>
            <li>
              <a href="<?= e($url) ?>" class="rede" aria-label="<?= e($txt) ?>">
                <span class="rede__icone"><?= icon($ic, 'size-[15px]') ?></span>
                <span class="rede__texto"><?= e($txt) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <nav class="rodape__regioes" aria-label="Areas we serve">
      <p class="t-eyebrow text-white/60">We serve /</p>
      <ul class="t-small flex flex-wrap gap-x-5 gap-y-2 text-white/85">
        <?php foreach (data('regioes') as $slug => $r): ?>
          <li><a href="<?= e(url_regiao((string) $slug)) ?>" class="rodape__link"><?= e((string) ($r['nome'] ?? $slug)) ?></a></li>
        <?php endforeach; ?>
        <li><a href="/service-areas" class="rodape__link font-semibold text-white">All service areas</a></li>
      </ul>
    </nav>
    <div class="t-small flex flex-col gap-5 border-t border-white/10 pt-6 text-white/65 lg:flex-row lg:items-center lg:justify-between">
      <p>© <?= date('Y') ?> <?= e(SITE['name']) ?>. All rights reserved.</p>
      <div class="rodape__legal flex flex-wrap gap-x-7 gap-y-0">
        <a href="/privacy-policy">Privacy policy</a>
        <button type="button" class="transition-colors hover:text-white" data-cookie-config>Cookie preferences</button>
        <a href="#topo" class="inline-flex items-center gap-1.5 text-white/85" data-to-top>Back to top<?= icon('topo', 'size-3') ?></a>
      </div>
    </div>
  </div>
</footer>
