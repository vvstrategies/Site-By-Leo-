<?php
/** /privacy-policy — formulário, SMS/ligação e cookies (EN-US). Dono: B4.
 *  RASCUNHO B1a: texto base em inglês; REVISAR com o Leo (razão social, e-mail, prazos de guarda) antes de publicar.
 *  Âncoras #how-we-use-it e #cookies usadas pelo formulário e pelo aviso de cookies.
 *  Data de atualização: revisar a cada mudança no site (medição, formulário, novos serviços de terceiros). */
$page = '';
$headerTema = 'escuro';
$atualizacao = '2026-11-18';
$meta = [
    'title' => 'Privacy Policy',
    'description' => 'How BY LEO handles the personal information you share through this website, by text message or by phone, what cookies we use, and how to reach us about your privacy.',
];
$secoes = [
    'who-we-are' => 'Who we are',
    'what-we-collect' => 'What we collect',
    'how-we-use-it' => 'How we use it',
    'text-and-calls' => 'Text messages and calls',
    'cookies' => 'Cookies and analytics',
    'sharing' => 'Sharing',
    'retention' => 'Retention and security',
    'your-choices' => 'Your choices',
    'contact-privacy' => 'Contact us about privacy',
];
require APP . '/partials/layout-start.php';
?>

<section class="pg-hero pg-hero--curto" data-hero>
  <div class="wrap">
    <div class="pg-hero__texto">
      <span class="pg-filete" aria-hidden="true" data-hero-item></span>
      <p class="t-eyebrow pg-kicker" data-hero-item>Privacy</p>
      <h1 class="t-h1 text-navy" data-hero-item data-split="lines">Privacy <strong class="font-bold">Policy</strong></h1>
      <p class="pg-hero__intro" data-hero-item>In plain language: what information this website receives, why we use it, and how you stay in control.</p>
      <p class="t-small mt-4 text-ink/60" data-hero-item>Last updated <?= e(data_extenso($atualizacao)) ?>.</p>
    </div>
  </div>
</section>

<section class="pg-secao bg-white" data-light>
  <div class="wrap legal">
    <nav class="legal__indice" aria-label="On this page">
      <p class="t-eyebrow text-azul">On this page</p>
      <ol>
        <?php foreach ($secoes as $id => $rot): ?><li><a href="#<?= $id ?>"><?= e($rot) ?></a></li><?php endforeach; ?>
      </ol>
    </nav>

    <article class="legal__texto">
      <h2 id="who-we-are" class="t-h3">Who we are</h2>
      <p>This website is operated by <strong><?= e(SITE['nome_completo']) ?></strong>, a carpet and upholstery cleaning service in <?= e(SITE['area']) ?>. The person responsible for your information is <?= e(SITE['responsavel']) ?> (Leo).</p>

      <h2 id="what-we-collect" class="t-h3">What we collect</h2>
      <p>We collect only what we need, and only when you send it to us or your browser provides it.</p>
      <ul>
        <li><strong>Contact form:</strong> your name, email (optional), phone number (optional), the topic you pick, your message, and your confirmation that you agree to be contacted.</li>
        <li><strong>Form security:</strong> a code created from your IP address (we do not store the IP address itself) and your browser type, used to block automated spam.</li>
        <li><strong>Text messages and calls:</strong> if you text or call Leo, we receive your phone number and whatever you choose to send, such as photos of the carpet or furniture.</li>
        <li><strong>Cookies and browser data:</strong> described in the cookies section below.</li>
      </ul>
      <p>We do not ask for sensitive information such as financial account numbers, health details or government IDs.</p>

      <h2 id="how-we-use-it" class="t-h3">How we use it</h2>
      <ul>
        <li>to reply to you and prepare the quote you asked for;</li>
        <li>to schedule and perform the cleaning, if you hire us;</li>
        <li>to protect the form from spam and misuse;</li>
        <li>to understand, in aggregate, how the website is used so we can improve it.</li>
      </ul>
      <p>We do not sell your personal information, and we do not use it to send marketing you did not ask for.</p>

      <h2 id="text-and-calls" class="t-h3">Text messages and calls</h2>
      <p>The buttons on this site open a text message or a phone call to <?= e(SITE['telefone_label']) ?>. When you tap one, your phone's messaging or calling app takes over, and your carrier's terms apply. We use your number only to answer you and to coordinate your appointment. Message and data rates may apply. To stop receiving texts from us, reply STOP or tell Leo.</p>

      <h2 id="cookies" class="t-h3">Cookies and analytics</h2>
      <p>Cookies are small files stored in your browser. We use:</p>
      <ul>
        <li><strong>Necessary (always on):</strong> a session cookie (<code>bl_sess</code>) that protects the contact form from forged submissions, and <code>bl_consent</code>, which remembers your choice in the cookie notice.</li>
        <li><strong>Preferences:</strong> the large-text display option and the page transition setting are saved in your browser's local storage and never leave your device.</li>
        <li><strong>Analytics:</strong> when analytics is configured for the site, we use Google Analytics and Google Tag Manager to count visits, pages viewed and traffic sources in aggregate. Google sets its own cookies for this.</li>
      </ul>
      <p>You can turn analytics off under <strong>Settings</strong> in the cookie notice that appears on your first visit, or later under <strong>Cookie preferences</strong> in the footer.</p>

      <h2 id="sharing" class="t-h3">Sharing</h2>
      <p>Your information may be handled by the providers that keep this website running (hosting and email delivery) and by Google, when analytics is on. We may also disclose information when the law requires it. Other than that, we do not share your information with anyone.</p>

      <h2 id="retention" class="t-h3">Retention and security</h2>
      <p>We keep form messages for as long as needed to handle your request and to meet legal obligations, then delete them. You can ask us to delete them sooner. The site uses a secure connection (HTTPS), protection against forged submissions and restricted access to the data. No system is completely secure, but we work to protect yours.</p>

      <h2 id="your-choices" class="t-h3">Your choices</h2>
      <p>You can ask us at any time to:</p>
      <ul>
        <li>tell you what personal information we hold about you;</li>
        <li>correct information that is wrong or out of date;</li>
        <li>delete your information;</li>
        <li>stop contacting you.</li>
      </ul>

      <h2 id="contact-privacy" class="t-h3">Contact us about privacy</h2>
      <p>To make a request or ask a question, text or call <?= e(SITE['responsavel_curto']) ?> at <a href="<?= e(sms('Hi Leo! I have a question about privacy and my information.')) ?>"><?= e(SITE['telefone_label']) ?></a>, or use the <a href="/contact#form">contact form</a>.</p>
      <p class="legal__nota">This policy may change when the website or the law changes. The date of the latest update is always shown at the top of the page. Last updated <?= e(data_extenso($atualizacao)) ?>.</p>
    </article>
  </div>
</section>

<?php require APP . '/partials/layout-end.php'; ?>
