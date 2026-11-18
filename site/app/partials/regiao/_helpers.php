<?php
/** Helpers for region pages and the hub. Included with require_once. */
if (!function_exists('rg_img')) {
    /** <img> of a manifest media item: photo (F#) directly, video (V#) via poster. */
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

    /** H1 with the region name in bold (plain text from the data). */
    function rg_h1(string $titulo, string $nome): string
    {
        $h = e($titulo);
        if (!str_contains($titulo, $nome)) { return $h; }
        // Name + attached punctuation stay together (no comma opening a line on mobile).
        return preg_replace('/' . preg_quote(e($nome), '/') . '([,.;:!?]?)/u', '<span class="whitespace-nowrap"><strong class="font-bold">' . e($nome) . '</strong>$1</span>', $h, 1);
    }

    /** Preposition + name: "in Orlando". */
    function rg_com_prep(array $r): string
    {
        return $r['prep'] . ' ' . $r['nome'];
    }

    /** Name used after "near". */
    function rg_de(array $r): string
    {
        return $r['nome'];
    }

    /** Name => slug map of regions, to link nearby places that have a page. */
    function rg_nomes_para_slug(): array
    {
        $m = [];
        foreach (data('regioes') as $s => $r) {
            $m[$r['nome']] = $s;
        }
        return $m;
    }
}
