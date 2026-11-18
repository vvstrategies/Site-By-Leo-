<?php
/** /politica-de-privacidade — LGPD, formulário, WhatsApp e cookies. Dono: P4 (Fase 3).
 *  Controladora: MEI (SITE['razao_social'], CNPJ). Âncoras #finalidades e #cookies usadas pelo formulário e pelo aviso de cookies.
 *  Data de atualização: 16/11/2026 (revisar a cada mudança no site: medição, formulário, novos serviços de terceiros). */
$page = '';
$headerTema = 'escuro';
$atualizacao = '2026-11-16';
$meta = [
    'title' => 'Política de privacidade',
    'description' => 'Como a PJ Higienização trata seus dados pessoais no site, no formulário e no WhatsApp, o que são os cookies que usamos e como exercer seus direitos pela LGPD.',
];
$secoes = [
    'quem-somos' => 'Quem é a controladora',
    'dados' => 'Dados que coletamos',
    'finalidades' => 'Para que usamos',
    'whatsapp' => 'WhatsApp e Instagram',
    'cookies' => 'Cookies e medição',
    'compartilhamento' => 'Compartilhamento',
    'guarda' => 'Guarda e segurança',
    'direitos' => 'Seus direitos',
    'contato-lgpd' => 'Contato sobre privacidade',
];
require APP . '/partials/layout-start.php';
?>

<section class="pg-hero pg-hero--curto" data-hero>
  <div class="wrap">
    <div class="pg-hero__texto">
      <span class="pg-filete" aria-hidden="true" data-hero-item></span>
      <p class="t-eyebrow pg-kicker" data-hero-item>Privacidade e LGPD</p>
      <h1 class="t-h1 text-navy" data-hero-item data-split="lines">Política de <strong class="font-bold">privacidade</strong></h1>
      <p class="pg-hero__intro" data-hero-item>Aqui explicamos, sem juridiquês, quais dados o site da PJ Higienização recebe, para que usamos e como você controla tudo isso.</p>
      <p class="t-small mt-4 text-ink/60" data-hero-item>Atualizada em <?= e(data_extenso($atualizacao)) ?>.</p>
    </div>
  </div>
</section>

<section class="pg-secao bg-white" data-light>
  <div class="wrap legal">
    <nav class="legal__indice" aria-label="Nesta página">
      <p class="t-eyebrow text-azul">Nesta página</p>
      <ol>
        <?php foreach ($secoes as $id => $rot): ?><li><a href="#<?= $id ?>"><?= e($rot) ?></a></li><?php endforeach; ?>
      </ol>
    </nav>

    <article class="legal__texto">
      <h2 id="quem-somos" class="t-h3">Quem é a controladora</h2>
      <p>A controladora dos dados tratados neste site é a <strong><?= e(SITE['razao_social']) ?></strong>, microempreendedora individual (MEI), CNPJ <?= e(SITE['cnpj']) ?>, nome fantasia PJ Higienização, com sede na <?= e(SITE['endereco']) ?>. O responsável é <?= e(SITE['responsavel']) ?>.</p>

      <h2 id="dados" class="t-h3">Dados que coletamos</h2>
      <p>Coletamos o mínimo necessário, e só quando você nos envia ou quando o navegador informa.</p>
      <ul>
        <li><strong>Formulário de contato:</strong> nome, e-mail (opcional), telefone (opcional), assunto, a mensagem que você escrever e a confirmação de que concorda com esta política.</li>
        <li><strong>Segurança do formulário:</strong> um código criado a partir do seu endereço de IP (o IP em si não é guardado) e o tipo de navegador, usados para barrar envios automáticos e abusos.</li>
        <li><strong>Cookies e dados do navegador:</strong> descritos na seção de cookies abaixo.</li>
        <li><strong>WhatsApp:</strong> se você nos chamar por lá, recebemos o seu número e o que escrever. Veja a seção sobre WhatsApp.</li>
      </ul>
      <p>Não pedimos dados sensíveis, como saúde, religião ou documentos. Se algo assim for mencionado em uma mensagem, será usado apenas para entender o seu pedido.</p>

      <h2 id="finalidades" class="t-h3">Para que usamos</h2>
      <p>Usamos seus dados apenas para:</p>
      <ul>
        <li>responder ao seu contato e enviar o orçamento que você pediu (base legal: consentimento e procedimentos preliminares a um contrato);</li>
        <li>combinar e realizar o serviço, se você o contratar (execução de contrato);</li>
        <li>proteger o formulário contra spam e uso indevido (legítimo interesse);</li>
        <li>entender, de forma agregada, como o site é usado e melhorá-lo, por meio da medição de audiência, que vem ativada e pode ser desligada por você a qualquer momento (veja a seção de cookies);</li>
        <li>cumprir obrigações legais, como as fiscais, quando houver um serviço contratado.</li>
      </ul>
      <p>Não vendemos seus dados e não os usamos para enviar propaganda que você não pediu.</p>

      <h2 id="whatsapp" class="t-h3">WhatsApp e Instagram</h2>
      <p>Os botões do site abrem uma conversa no WhatsApp (<?= e(SITE['whatsapp_label']) ?>) e há um link para o Instagram da PJ (<?= e(SITE['instagram_label']) ?>). Ao clicar, você sai do nosso site e passa a seguir os termos e a política de privacidade da Meta, dona dessas plataformas. As conversas no WhatsApp ficam no aparelho de quem atende e são usadas só para o atendimento.</p>

      <h2 id="cookies" class="t-h3">Cookies e medição</h2>
      <p>Cookies são pequenos arquivos guardados no seu navegador. Usamos:</p>
      <ul>
        <li><strong>Necessários (sempre ativos):</strong> o cookie de sessão <code>pj_sess</code>, que protege o formulário contra envios forjados, e o <code>pj_consent</code>, que guarda a sua escolha no aviso de cookies. Sem eles o formulário não funciona direito.</li>
        <li><strong>Preferências:</strong> o modo de leitura ampliada e a transição entre páginas ficam salvos no próprio navegador (armazenamento local), sem sair do seu aparelho.</li>
        <li><strong>Medição de audiência:</strong> quando o site tem a medição configurada, ela <strong>vem ativada por padrão</strong>: usamos o Google Analytics e o Google Tag Manager para contar visitas, páginas vistas e origem do acesso, de forma agregada. Esses serviços do Google gravam cookies próprios e podem tratar dados fora do Brasil. Se o site passar a usar também ferramentas de anúncios do Google (como remarketing), elas seguirão a mesma escolha que você fizer no aviso de cookies e serão descritas aqui.</li>
      </ul>
      <p>Você pode desligar a medição em <strong>Configurações</strong>, no aviso de cookies que aparece na primeira visita, ou depois, em <strong>Preferências de cookies</strong>, no rodapé do site. Quem ignora o aviso continua sendo medido; quem recusa deixa de receber os scripts de medição nas páginas seguintes, e a escolha vale por 12 meses. Recusar não impede o uso do site. Também é possível apagar ou bloquear cookies nas configurações do navegador.</p>

      <h2 id="compartilhamento" class="t-h3">Compartilhamento</h2>
      <p>Seus dados podem ser acessados por prestadores que mantêm o site no ar (hospedagem e envio de e-mail), pelo Google (quando a medição estiver configurada) e pela Meta (se você usar o WhatsApp ou o Instagram). Também podemos informar dados a autoridades quando a lei exigir. Fora isso, não repassamos suas informações.</p>

      <h2 id="guarda" class="t-h3">Guarda e segurança</h2>
      <p>Guardamos as mensagens do formulário pelo tempo necessário para atender o seu pedido e para cumprir obrigações legais. Depois, apagamos ou anonimizamos. Você pode pedir a exclusão antes disso. Usamos conexão segura (HTTPS), proteção contra envios forjados e acesso restrito aos dados. Nenhum sistema é totalmente imune: se houver um incidente que afete seus dados, avisaremos você e a Autoridade Nacional de Proteção de Dados (ANPD), como a lei determina.</p>

      <h2 id="direitos" class="t-h3">Seus direitos</h2>
      <p>A Lei Geral de Proteção de Dados (Lei 13.709/2018) garante que você pode, a qualquer momento:</p>
      <ul>
        <li>confirmar se tratamos seus dados e ter acesso a eles;</li>
        <li>corrigir dados incompletos, inexatos ou desatualizados;</li>
        <li>pedir anonimização, bloqueio ou eliminação de dados desnecessários ou tratados em desacordo com a lei;</li>
        <li>pedir a portabilidade dos dados;</li>
        <li>saber com quem os compartilhamos;</li>
        <li>revogar o consentimento e pedir a eliminação dos dados tratados com base nele;</li>
        <li>reclamar à ANPD (<a href="https://www.gov.br/anpd" target="_blank" rel="noopener">gov.br/anpd</a>).</li>
      </ul>

      <h2 id="contato-lgpd" class="t-h3">Contato sobre privacidade</h2>
      <p>Para exercer qualquer direito ou tirar dúvidas, fale com <?= e(SITE['responsavel']) ?> pelo <a href="<?= e(wa('Olá! Tenho uma dúvida sobre privacidade e meus dados.')) ?>" target="_blank" rel="noopener">WhatsApp <?= e(SITE['whatsapp_label']) ?></a> ou pelo <a href="/contato#formulario">formulário de contato</a>. Respondemos de segunda a sábado, das 8h às 19h. Podemos pedir uma confirmação de identidade antes de atender o pedido, para proteger você.</p>
      <p class="legal__nota">Esta política pode mudar quando o site ou a lei mudarem. A data da última atualização fica sempre no topo da página. Atualizada em <?= e(data_extenso($atualizacao)) ?>.</p>
    </article>
  </div>
</section>

<?php require APP . '/partials/layout-end.php'; ?>
