/**
 * Comparador antes/depois (Herbo 01) — dono: B1. JS puro, sem dependências.
 * Inicializa todo [data-comparador] da página (home e páginas de serviço).
 *
 * HTML esperado (CSS genérico em assets/src/css/secoes/antes-e-depois.css, classes .comparador*):
 *   <div class="comparador" data-comparador style="--pct:50%">
 *     <img class="comparador__img comparador__depois" src=".." alt="Depois: ..">   <!-- por baixo, inteira -->
 *     <img class="comparador__img comparador__antes"  src=".." alt="Antes: ..">    <!-- por cima, recortada até --pct -->
 *     <div class="comparador__rotulos" aria-hidden="true">
 *       <span class="comparador__rotulo">Antes</span><span class="comparador__rotulo">Depois</span>
 *     </div>
 *     <input class="comparador__range" type="range" min="0" max="100" step="any" value="50" aria-label="Arraste para comparar">
 *     <span class="comparador__fio" aria-hidden="true"><span class="comparador__punho">(svg setas)</span></span>
 *   </div>
 * O <input type="range"> cobre a moldura (transparente) e dá mouse, toque, teclado (setas, Home, End,
 * PageUp/PageDown) e leitor de tela. O JS só copia o valor para --pct (em %); o CSS desenha clip-path,
 * fio e punho (azuis). Opcional: data-comparador-inicial="35" define a posição inicial.
 * O JS também mantém aria-valuetext ("42% antes, 58% depois"). Recorte por foto: defina no elemento raiz
 * style="--pos-antes:15%; --pos-depois:55%" (object-position vertical; padrão 40%).
 */
export function init({ reduced = false } = {}) {
  document.querySelectorAll('[data-comparador]').forEach((raiz) => {
    if (raiz.dataset.comparadorPronto) return;
    const range = raiz.querySelector('input[type="range"]');
    if (!range) return;
    raiz.dataset.comparadorPronto = '1';
    if (raiz.dataset.comparadorInicial) range.value = raiz.dataset.comparadorInicial;
    const aplicar = () => {
      const v = Math.round(parseFloat(range.value) || 0);
      raiz.style.setProperty('--pct', `${range.value}%`);
      range.setAttribute('aria-valuetext', `${v}% antes, ${100 - v}% depois`);
    };
    range.addEventListener('input', aplicar);
    range.addEventListener('change', aplicar);
    aplicar();
  });
  return reduced;
}
