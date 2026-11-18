<?php
declare(strict_types=1);

/** Escapa texto para HTML. */
function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL de um arquivo em public/, com versão pelo mtime (cache-busting). */
function asset(string $path): string
{
    $path = '/' . ltrim($path, '/');
    $file = PUB . $path;
    return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}

/** Link do WhatsApp oficial, com mensagem opcional. */
function wa(string $msg = ''): string
{
    $url = 'https://wa.me/' . SITE['whatsapp'];
    return $msg === '' ? $url : $url . '?text=' . rawurlencode($msg);
}

/**
 * Ícone SVG exportado do Figma, inline, com a cor herdada (currentColor).
 * Os arquivos ficam em public/assets/img/icons.
 */
function icon(string $name, string $class = ''): string
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $svg = (string) @file_get_contents(PUB . "/assets/img/icons/$name.svg");
        $svg = preg_replace('/\s(preserveAspectRatio|overflow|style)="[^"]*"/', '', $svg);
        $svg = str_ireplace(['fill="white"', 'stroke="white"', 'fill="#1F5BC1"', 'stroke="#1F5BC1"'], ['fill="currentColor"', 'stroke="currentColor"', 'fill="currentColor"', 'stroke="currentColor"'], $svg);
        $cache[$name] = trim($svg);
    }
    $attrs = ' aria-hidden="true" focusable="false"' . ($class !== '' ? ' class="' . e($class) . '"' : '');
    return preg_replace('/<svg\b/', '<svg' . $attrs, $cache[$name], 1);
}

/**
 * Imagem WebP responsiva. Usa a variante "-sm" (800px) no srcset quando existir.
 * $src é relativo a public/ e sem extensão: "assets/img/home/zeiss".
 */
function img(string $src, string $alt, string $class = '', array $o = []): string
{
    $big = PUB . "/$src.webp";
    $sm = PUB . "/$src-sm.webp";
    [$w, $h] = is_file($big) ? (getimagesize($big) ?: [0, 0]) : [0, 0];
    $attrs = [
        'src' => asset("$src.webp"),
        'alt' => $alt,
        'width' => $o['width'] ?? $w,
        'height' => $o['height'] ?? $h,
        'class' => $class,
        'loading' => !empty($o['eager']) ? 'eager' : 'lazy',
        'decoding' => 'async',
    ];
    // eager = acima da dobra: baixa já e com prioridade alta (desligável com 'alta' => false)
    if (!empty($o['eager']) && ($o['alta'] ?? true)) {
        $attrs['fetchpriority'] = 'high';
    }
    if (is_file($sm)) {
        $smw = getimagesize($sm)[0] ?? 800;
        $attrs['srcset'] = asset("$src-sm.webp") . " {$smw}w, " . asset("$src.webp") . " {$w}w";
        $attrs['sizes'] = $o['sizes'] ?? '100vw';
    }
    foreach ($o['attrs'] ?? [] as $k => $v) {
        $attrs[$k] = $v;
    }
    $html = '<img';
    foreach ($attrs as $k => $v) {
        // alt="" fica: marca a imagem como decorativa para leitores de tela
        if (($v === '' && $k !== 'alt') || $v === null) {
            continue;
        }
        $html .= ' ' . $k . '="' . e((string) $v) . '"';
    }
    return $html . '>';
}

/**
 * Botão padrão (componente Figma "Botão" 1306:518).
 * $tipo: primario (azul) | secundario (vidro branco 20%) | claro (branco, texto azul-marinho)
 */
function btn(string $texto, string $href, array $o = []): string
{
    $tipo = $o['tipo'] ?? 'primario';
    $wa = !empty($o['whatsapp']);
    $ext = $wa || !empty($o['external']);
    $cls = trim("btn btn--$tipo " . ($o['class'] ?? ''));
    $attrs = ' href="' . e($href) . '" class="' . e($cls) . '"';
    if ($ext) {
        $attrs .= ' target="_blank" rel="noopener"';
    }
    foreach ($o['attrs'] ?? [] as $k => $v) {
        $attrs .= ' ' . $k . '="' . e((string) $v) . '"';
    }
    $ico = $wa ? icon('whatsapp', 'btn__icon') : '';
    return '<a' . $attrs . '><span class="btn__label">' . e($texto) . '</span>' . $ico . '</a>';
}

/** Botão de WhatsApp padrão ("Pedir orçamento"). */
function btn_wa(string $texto = 'Pedir orçamento', array $o = []): string
{
    return btn($texto, wa($o['msg'] ?? SITE['mensagem_wa']), $o + ['whatsapp' => true]);
}

/** Renderiza um partial de app/partials com variáveis. */
function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require APP . "/partials/$name.php";
}

/**
 * Conteúdo do site (arquivos de app/data): data('servicos'), data('regioes'),
 * data('avaliacoes'), data('midia'). Arquivo inexistente devolve [].
 */
function data(string $name): array
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $file = APP . "/data/$name.php";
        $cache[$name] = is_file($file) ? (array) require $file : [];
    }
    return $cache[$name];
}

/** Mídia do manifesto (app/data/midia.php, agente F1) pelo id: midia('F1'), midia('V9'). */
function midia(string $id): ?array
{
    return data('midia')[$id] ?? null;
}

/** Inclui um partial de seção da home: app/partials/home/<nome>.php */
function secao(string $nome, array $vars = []): void
{
    partial('home/' . $nome, $vars);
}

/** Slug simples (minúsculas, sem acentos, hífens). */
function slug(string $s): string
{
    $s = strtr(mb_strtolower($s, 'UTF-8'), ['á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e', 'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-');
}

/** Data por extenso em português: "07 de outubro de 2026". */
function data_extenso(string $ymd): string
{
    static $m = [1 => 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
    [$y, $mo, $d] = array_map('intval', explode('-', $ymd));
    return sprintf('%02d de %s de %d', $d, $m[$mo], $y);
}

/**
 * JSON-LD do negócio (HomeAndConstructionBusiness), impresso em todas as páginas pelo layout.
 * Só dados reais de SITE. Sem aggregateRating: avaliação do próprio negócio marcada no próprio
 * site não gera estrela no Google e pode ser vista como autoavaliação.
 */
function schema_negocio(): array
{
    $area = [['@type' => 'AdministrativeArea', 'name' => 'Zona Oeste de São Paulo']];
    foreach (data('regioes') as $r) {
        $area[] = $r['tipo'] === 'cidade'
            ? ['@type' => 'City', 'name' => $r['nome']]
            : ['@type' => 'Place', 'name' => $r['nome'] . ', ' . $r['municipio'] . ' - SP'];
    }
    $h = SITE['horario_schema'];
    $end = SITE['endereco_partes'];
    return [
        '@context' => 'https://schema.org',
        '@type' => 'HomeAndConstructionBusiness',
        '@id' => SITE['url'] . '/#negocio',
        'name' => SITE['name'],
        'alternateName' => SITE['nome_google'],
        'description' => 'Limpeza, higienização e impermeabilização de sofás, colchões, tapetes, carpetes, cadeiras, poltronas, persianas e cortinas em Osasco e na Zona Oeste de São Paulo.',
        'url' => SITE['url'] . '/',
        'logo' => SITE['url'] . '/assets/img/marca/pj-logo-circular-512.png',
        'image' => [SITE['url'] . '/assets/img/og.jpg', SITE['url'] . '/assets/img/marca/pj-logo-circular-512.png'],
        'telephone' => SITE['telefone'],
        'foundingDate' => (string) SITE['desde'],
        'founder' => ['@type' => 'Person', 'name' => SITE['responsavel']],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $end['rua'] . ' - ' . $end['bairro'],
            'addressLocality' => $end['cidade'],
            'addressRegion' => $end['uf'],
            'postalCode' => $end['cep'],
            'addressCountry' => 'BR',
        ],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => SITE['geo']['lat'], 'longitude' => SITE['geo']['lng']],
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => $h['dias'],
            'opens' => $h['abre'],
            'closes' => $h['fecha'],
        ]],
        'areaServed' => $area,
        'sameAs' => array_values(array_filter([SITE['instagram'], SITE['facebook']])),
    ];
}

