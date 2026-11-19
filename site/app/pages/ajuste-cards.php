<?php
/**
 * Ferramenta LOCAL (não entra no sitemap; só responde em localhost): ajuste visual dos cartões do "Why BY LEO".
 * GET  /ajustes/cards → a seção real + painel com controles (foto, esmaecimento, texto, balão) por cartão.
 * POST /ajustes/cards → recebe {"valores":[{...},{...},{...}]} e grava app/data/por-que-ajustes.json (vale na home na hora).
 * Campos e limites: app/data/por-que-ajustes.php. Validação: por_que_ajustes() em app/helpers.php.
 */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $in = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($in) || !is_array($in['valores'] ?? null)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'erro' => 'formato inválido']);
        exit;
    }
    $vals = por_que_ajustes($in['valores']);
    $ok = file_put_contents(POR_QUE_AJUSTES_JSON, json_encode($vals, JSON_PRETTY_PRINT) . "\n") !== false;
    echo json_encode(['ok' => $ok, 'valores' => $vals]);
    exit;
}

$cfg = data('por-que-ajustes');
$page = '';
$headerTema = 'escuro';
$meta = ['title' => 'Ajuste dos cartões', 'noindex' => true];
require APP . '/partials/layout-start.php';
?>
<div style="height:96px;background:#000"></div>
<?php secao('por-que'); ?>
<div style="height:60vh;background:#fff"></div>

<aside class="aj" id="aj" aria-label="Ajuste dos cartões">
  <div class="aj__topo">
    <strong>Ajuste dos cartões</strong>
    <button type="button" class="aj__min" data-aj-min aria-label="Recolher painel">–</button>
  </div>
  <div class="aj__corpo">
    <p class="aj__dica">Arraste os controles e veja o cartão mudar. Os ajustes valem para telas a partir de 640px (os cartões horizontais). Clique num cartão para selecioná-lo.</p>
    <div class="aj__abas" role="tablist">
      <button type="button" data-aj-card="0" class="is-on">1 · Leo</button>
      <button type="button" data-aj-card="1">2 · Carpete</button>
      <button type="button" data-aj-card="2">3 · Prancheta</button>
    </div>
    <div class="aj__campos" data-aj-campos></div>
    <div class="aj__acoes">
      <button type="button" class="aj__btn aj__btn--ouro" data-aj-salvar>Salvar no site</button>
      <button type="button" class="aj__btn" data-aj-balao>Repetir balão</button>
      <button type="button" class="aj__btn" data-aj-desfazer>Desfazer alterações</button>
      <button type="button" class="aj__btn" data-aj-padrao>Voltar ao padrão deste cartão</button>
    </div>
    <p class="aj__status" data-aj-status aria-live="polite"></p>
  </div>
</aside>

<style>
  .aj { position: fixed; left: 16px; top: 96px; z-index: 9999; width: 340px; max-height: calc(100vh - 112px); display: flex; flex-direction: column;
        background: #fff; color: #111; border-radius: 14px; box-shadow: 0 20px 60px -10px rgb(0 0 0 / .55); font: 13px/1.4 var(--font-sans, system-ui); }
  .aj__topo { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-bottom: 1px solid #eee; }
  .aj__min { width: 32px; height: 32px; border-radius: 8px; background: #f2f0ea; font-size: 18px; line-height: 1; }
  .aj.is-min .aj__corpo { display: none; }
  .aj__corpo { overflow: auto; padding: 12px 14px 14px; }
  .aj__dica { color: #666; margin-bottom: 10px; }
  .aj__abas { display: flex; gap: 6px; margin-bottom: 10px; }
  .aj__abas button { flex: 1; padding: 8px 6px; border-radius: 8px; background: #f2f0ea; font-weight: 600; }
  .aj__abas button.is-on { background: #000; color: #C9AA5C; }
  .aj__grupo { margin: 14px 0 6px; font-weight: 700; font-size: 11px; letter-spacing: .08em; text-transform: uppercase; color: #7D6119; }
  .aj__campo { display: grid; grid-template-columns: 1fr 64px; gap: 2px 8px; align-items: center; margin-bottom: 8px; }
  .aj__campo label { grid-column: 1 / -1; color: #333; }
  .aj__campo input[type=range] { width: 100%; accent-color: #7D6119; }
  .aj__campo input[type=number] { width: 64px; padding: 3px 4px; border: 1px solid #ddd; border-radius: 6px; font: inherit; }
  .aj__acoes { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-top: 14px; }
  .aj__btn { padding: 9px 8px; border-radius: 8px; background: #f2f0ea; font-weight: 600; }
  .aj__btn--ouro { grid-column: 1 / -1; background: #C9AA5C; color: #000; }
  .aj__status { margin-top: 8px; min-height: 18px; color: #2e7d32; font-weight: 600; }
  .por-que__cartao.aj-sel { outline: 2px dashed #C9AA5C; outline-offset: 4px; }
</style>
<script>
(() => {
  const CAMPOS = <?= json_encode($cfg['campos'], JSON_UNESCAPED_UNICODE) ?>;
  const PADRAO = <?= json_encode($cfg['padrao']) ?>;
  const SALVOS = <?= json_encode(por_que_ajustes()) ?>;
  let vals = JSON.parse(JSON.stringify(SALVOS));
  let card = 0;
  const $ = (s, r = document) => r.querySelector(s);
  const cards = () => [...document.querySelectorAll('[data-pq-cartao]')];
  const status = (t, erro) => { const el = $('[data-aj-status]'); el.textContent = t; el.style.color = erro ? '#c62828' : '#2e7d32'; };
  const aplicar = (i) => {
    const el = cards()[i]; if (!el) return;
    Object.entries(vals[i]).forEach(([k, v]) => el.style.setProperty('--' + k, v + CAMPOS[k][5]));
  };
  const montar = () => {
    const box = $('[data-aj-campos]'); box.innerHTML = '';
    let grupo = '';
    Object.entries(CAMPOS).forEach(([k, [rot, g, min, max, passo]]) => {
      if (!(k in vals[card])) return;
      if (g !== grupo) { grupo = g; box.insertAdjacentHTML('beforeend', `<p class="aj__grupo">${g}</p>`); }
      const id = 'aj-' + k;
      box.insertAdjacentHTML('beforeend', `<div class="aj__campo"><label for="${id}">${rot}</label>
        <input type="range" id="${id}" min="${min}" max="${max}" step="${passo}" value="${vals[card][k]}" data-k="${k}">
        <input type="number" min="${min}" max="${max}" step="${passo}" value="${vals[card][k]}" data-k="${k}" aria-label="${rot}"></div>`);
    });
    box.querySelectorAll('input').forEach((inp) => inp.addEventListener('input', () => {
      const k = inp.dataset.k, v = parseFloat(inp.value); if (Number.isNaN(v)) return;
      vals[card][k] = v;
      box.querySelectorAll(`[data-k="${k}"]`).forEach((o) => { if (o !== inp) o.value = v; });
      aplicar(card); status('Alterado, ainda não salvo.');
    }));
    cards().forEach((c, i) => c.classList.toggle('aj-sel', i === card));
    document.querySelectorAll('[data-aj-card]').forEach((b) => b.classList.toggle('is-on', +b.dataset.ajCard === card));
  };
  const escolher = (i) => { card = i; montar(); };
  document.querySelectorAll('[data-aj-card]').forEach((b) => b.addEventListener('click', () => escolher(+b.dataset.ajCard)));
  cards().forEach((c, i) => c.addEventListener('click', () => escolher(i)));
  $('[data-aj-min]').addEventListener('click', () => $('#aj').classList.toggle('is-min'));
  $('[data-aj-desfazer]').addEventListener('click', () => { vals = JSON.parse(JSON.stringify(SALVOS)); cards().forEach((_, i) => aplicar(i)); montar(); status('Voltou ao último salvo.'); });
  $('[data-aj-padrao]').addEventListener('click', () => { vals[card] = { ...PADRAO[card] }; aplicar(card); montar(); status('Cartão no padrão (ainda não salvo).'); });
  $('[data-aj-balao]').addEventListener('click', () => {
    const b = $('[data-pq-sms]'); if (!b) return;
    b.classList.remove('is-on'); void b.offsetWidth; b.classList.add('pq-sms--anim', 'is-on');
  });
  $('[data-aj-salvar]').addEventListener('click', async () => {
    status('Salvando…');
    try {
      const r = await fetch(location.pathname, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ valores: vals }) });
      const j = await r.json();
      if (!j.ok) throw new Error(j.erro || 'falhou');
      vals = j.valores; Object.assign(SALVOS, JSON.parse(JSON.stringify(j.valores)));
      status('Salvo! Já vale na home (recarregue a home para ver).');
    } catch (e) { status('Não salvou: ' + e.message, true); }
  });
  // começa com a seção na tela e o balão visível
  window.addEventListener('load', () => { $('.por-que').scrollIntoView({ block: 'start' }); window.scrollBy(0, -80); });
  montar();
})();
</script>
<?php require APP . '/partials/layout-end.php'; ?>
