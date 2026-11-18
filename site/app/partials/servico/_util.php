<?php
/** Utilitários das páginas de serviço (P1). Seguro para require_once em qualquer bloco (P2 pode usar). */
const SV_SO_QUADRO = ['V08', 'V09', 'V10', 'V16'];
if (!function_exists('sv_midia')) {
    /** Mídia do manifesto: V# = vídeo preguiçoso mudo com poster; F# = foto. Nunca estica: object-fit cover. */
    function sv_midia(string $id, array $o = []): string
    {
        $m = midia($id);
        if (!$m) { return ''; }
        $cls = $o['class'] ?? 'sv-fig__m';
        $pos = $o['pos'] ?? '50% 45%';
        // vídeos não aprovados na íntegra (V08 V09 V10 V16): só o quadro (poster) como foto
        if (in_array($id, SV_SO_QUADRO, true) && !empty($m['poster'])) {
            return img(ltrim(preg_replace('/\.webp$/', '', $m['poster']), '/'), $m['alt'], $cls, [
                'sizes' => $o['sizes'] ?? '(min-width: 1024px) 40vw, 90vw',
                'attrs' => ['style' => 'object-position:' . $pos],
            ]);
        }
        if (str_starts_with($id, 'V')) {
            return '<video class="' . e($cls) . '" data-video-preguicoso muted loop playsinline preload="none" poster="' . e(asset(ltrim($m['poster'], '/'))) . '" data-src="' . e(asset(ltrim($m['src'], '/'))) . '" aria-label="' . e($m['alt']) . '" width="' . (int) $m['w'] . '" height="' . (int) $m['h'] . '" style="object-position:' . e($pos) . '"></video>';
        }
        return img(ltrim(preg_replace('/\.webp$/', '', $m['src']), '/'), $m['alt'], $cls, [
            'sizes' => $o['sizes'] ?? '(min-width: 1024px) 40vw, 90vw',
            'eager' => !empty($o['eager']),
            'attrs' => ['style' => 'object-position:' . $pos],
        ]);
    }
    function sv_fig(string $id, string $mod = ''): string
    {
        $h = sv_midia($id);
        if ($h === '') { return ''; }
        $m = midia($id);
        $ar = (!empty($m['w']) && !empty($m['h'])) ? ' style="aspect-ratio:' . (int) $m['w'] . ' / ' . (int) $m['h'] . '"' : '';
        $vert = $ar && $m['h'] > $m['w'] * 1.2 ? ' sv-fig--vert' : '';
        return '<figure class="sv-fig ' . e($mod) . $vert . '"' . $ar . '>' . $h . '</figure>';
    }
    /** Filete + kicker + H2 (campos opcionais tolerados). */
    function sv_cabeca(array $b, string $cls = ''): string
    {
        $h = '<div class="sv-cabeca ' . e($cls) . '" data-reveal><span class="sv-filete" aria-hidden="true"></span>';
        if (!empty($b['kicker'])) { $h .= '<p class="t-eyebrow sv-kicker">' . e($b['kicker']) . '</p>'; }
        if (!empty($b['titulo'])) { $h .= '<h2 class="t-h2 text-navy">' . e($b['titulo']) . '</h2>'; }
        return $h . '</div>';
    }
    function sv_paras(array $b): string
    {
        $h = '';
        foreach (array_filter((array) ($b['paragrafos'] ?? []), 'is_string') as $p) { $h .= '<p>' . e($p) . '</p>'; }
        // campo extra opcional (copywriter): beneficios = lista de strings ou de [titulo, texto]
        $bn = (array) ($b['beneficios'] ?? []);
        if ($bn) {
            $h .= '<ul class="sv-beneficios">';
            foreach ($bn as $x) {
                $t = is_array($x) ? trim(($x['titulo'] ?? '') . ' ' . ($x['texto'] ?? '')) : (string) $x;
                if ($t !== '') { $h .= '<li>' . sv_ico('check') . '<span>' . e($t) . '</span></li>'; }
            }
            $h .= '</ul>';
        }
        return $h === '' ? '' : '<div class="sv-paras" data-reveal>' . $h . '</div>';
    }
    /** nota, link e links (pílulas) de um bloco. */
    function sv_rodape(array $b): string
    {
        $h = '';
        if (!empty($b['objecao']['pergunta'])) {
            $h .= '<div class="sv-objecao"><p class="sv-objecao__p">' . e($b['objecao']['pergunta']) . '</p><p class="sv-nota">' . e($b['objecao']['resposta'] ?? '') . '</p></div>';
        }
        if (!empty($b['nota'])) { $h .= '<p class="sv-nota">' . e($b['nota']) . '</p>'; }
        if (!empty($b['links'])) {
            $h .= '<ul class="sv-links">';
            foreach ($b['links'] as $l) { $h .= '<li><a href="' . e($l['href']) . '">' . e($l['texto']) . sv_ico('seta') . '</a></li>'; }
            $h .= '</ul>';
        }
        if (!empty($b['link']['href'])) { $h .= '<p class="sv-link"><a href="' . e($b['link']['href']) . '">' . e($b['link']['texto'] ?? 'Learn more') . sv_ico('seta') . '</a></p>'; }
        if (!empty($b['cta']['texto'])) {
            $h .= '<div class="sv-cta-bloco">' . btn_sms($b['cta']['texto'], ['msg' => $b['cta']['mensagem'] ?? SITE['mensagem_sms']]) . '</div>';
        }
        return $h === '' ? '' : '<div class="sv-rodape" data-reveal>' . $h . '</div>';
    }
    function sv_ico(string $n): string
    {
        $p = ['check' => '<path d="m5 12.5 4.2 4.2L19 7" />', 'x' => '<path d="M6.5 6.5l11 11M17.5 6.5l-11 11" />', 'seta' => '<path d="M5 12h14m-5-5 5 5-5 5" />'];
        return '<svg class="sv-ico sv-ico--' . $n . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ($p[$n] ?? '') . '</svg>';
    }
}
