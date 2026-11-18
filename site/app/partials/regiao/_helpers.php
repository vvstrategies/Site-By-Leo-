<?php
/** Auxiliares das páginas de região e do hub (P3). Incluído com require_once. */
if (!function_exists('rg_img')) {
    /** <img> de uma mídia do manifesto: foto (F#) direto, vídeo (V#) pelo poster. */
    function rg_img(string $id, string $class = '', array $o = []): string
    {
        $m = midia($id);
        if (!$m) {
            return '';
        }
        $arq = str_starts_with($id, 'V') ? ($m['poster'] ?? '') : $m['src'];
        $alt = $o['alt'] ?? $m['alt'];
        unset($o['alt']);
        return img(preg_replace('/\.webp$/', '', ltrim($arq, '/')), $alt, $class, $o);
    }

    /** H1 com o nome da região em negrito (texto puro vindo dos dados). */
    function rg_h1(string $titulo, string $nome): string
    {
        $h = e($titulo);
        if (!str_contains($titulo, $nome)) { return $h; }
        // Nome + pontuação colada ficam juntos (evita vírgula abrindo linha no celular).
        return preg_replace('/' . preg_quote(e($nome), '/') . '([,.;:!?]?)/u', '<span class="whitespace-nowrap"><strong class="font-bold">' . e($nome) . '</strong>$1</span>', $h, 1);
    }

    /** Preposição + nome: "na Lapa". */
    function rg_com_prep(array $r): string
    {
        return $r['prep'] . ' ' . $r['nome'];
    }

    /** "de/da/do + nome" a partir da preposição "em/na/no". */
    function rg_de(array $r): string
    {
        return strtr($r['prep'], ['em' => 'de', 'na' => 'da', 'no' => 'do']) . ' ' . $r['nome'];
    }

    /** Mapa nome => slug das regiões, para linkar bairros próximos que têm página. */
    function rg_nomes_para_slug(): array
    {
        $m = [];
        foreach (data('regioes') as $s => $r) {
            $m[$r['nome']] = $s;
        }
        return $m;
    }
}
