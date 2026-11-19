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

/** Link de SMS com mensagem opcional (iOS/Android: "sms:<número>?&body="). Canal oficial. */
function sms(string $msg = ''): string
{
    $url = 'sms:' . SITE['telefone'];
    return $msg === '' ? $url : $url . '?&body=' . rawurlencode($msg);
}

/** Link de ligação: tel:+1... */
function tel(): string
{
    return 'tel:' . SITE['telefone'];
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
 * $tipo: primario (dourado, texto preto) | secundario (vidro branco 20%) | claro (branco, texto preto)
 * $o['icone'] = nome de um ícone de public/assets/img/icons (ex.: 'sms', 'phone') ao fim do botão.
 */
function btn(string $texto, string $href, array $o = []): string
{
    $tipo = $o['tipo'] ?? 'primario';
    $cls = trim("btn btn--$tipo " . ($o['class'] ?? ''));
    $attrs = ' href="' . e($href) . '" class="' . e($cls) . '"';
    if (!empty($o['external'])) {
        $attrs .= ' target="_blank" rel="noopener"';
    }
    foreach ($o['attrs'] ?? [] as $k => $v) {
        $attrs .= ' ' . $k . '="' . e((string) $v) . '"';
    }
    $ico = !empty($o['icone']) ? icon((string) $o['icone'], 'btn__icon') : '';
    // $o['curto']: rótulo alternativo para celular (< 640px); o longo some lá (CSS .btn__label--longo/--curto)
    if (!empty($o['curto'])) {
        return '<a' . $attrs . '><span class="btn__label btn__label--longo">' . e($texto) . '</span><span class="btn__label btn__label--curto">' . e((string) $o['curto']) . '</span>' . $ico . '</a>';
    }
    return '<a' . $attrs . '><span class="btn__label">' . e($texto) . '</span>' . $ico . '</a>';
}

/** CTA primário: "Text Leo for a Quote" (SMS). $o['msg'] = mensagem pré-preenchida. */
function btn_sms(string $texto = '', array $o = []): string
{
    $texto = $texto !== '' ? $texto : SITE['cta_sms'];
    return btn($texto, sms($o['msg'] ?? SITE['mensagem_sms']), $o + ['icone' => 'sms']);
}

/** CTA secundário: "Call (407) 473-8876". */
function btn_tel(string $texto = '', array $o = []): string
{
    $texto = $texto !== '' ? $texto : SITE['cta_tel'];
    return btn($texto, tel(), $o + ['tipo' => 'claro', 'icone' => 'phone']);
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

/**
 * Mídia do manifesto (app/data/midia.php: 'fotos' F01–F21 e 'videos' V01–V22) pelo id.
 * Aceita "F1" ou "F01". Devolve null se não existir.
 */
function midia(string $id): ?array
{
    $id = strtoupper($id);
    if (preg_match('/^([FV])(\d+)$/', $id, $m)) {
        $d = data('midia');
        return $d[$m[1] === 'F' ? 'fotos' : 'videos'][$m[1] . sprintf('%02d', (int) $m[2])] ?? null;
    }
    return null;
}

/** True se algum id de mídia é imagem gerada (origem 'gerada-ia'). */
function midia_gerada(array $ids): bool
{
    foreach ($ids as $id) {
        if ($id && (midia((string) $id)['origem'] ?? '') === 'gerada-ia') { return true; }
    }
    return false;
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

/** Data por extenso em inglês americano: "October 7, 2026". */
function data_extenso(string $ymd): string
{
    $d = DateTime::createFromFormat('Y-m-d', $ymd);
    return $d ? $d->format('F j, Y') : $ymd;
}

/**
 * JSON-LD do negócio (LocalBusiness), impresso em todas as páginas pelo layout.
 * Negócio que atende no endereço do cliente (service-area business): sem endereço, horário, nota ou
 * data de fundação até o Leo confirmar. Sem aggregateRating (autoavaliação não gera estrela).
 */
function schema_negocio(): array
{
    $area = [];
    foreach (data('regioes') as $r) {
        $area[] = ['@type' => 'City', 'name' => $r['nome']];
    }
    if (!$area) {
        $area[] = ['@type' => 'City', 'name' => 'Orlando'];
    }
    return array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        '@id' => SITE['url'] . '/#business',
        'name' => SITE['name'],
        'alternateName' => SITE['nome_completo'],
        'description' => 'Carpet, upholstery, sectional, area rug and mattress cleaning, plus pet stain and odor treatment, at your home in Orlando, Kissimmee and Greater Orlando, FL.',
        'url' => SITE['url'] . '/',
        'logo' => SITE['url'] . '/favicon-512.png',
        'image' => [SITE['url'] . '/assets/img/og.jpg'],
        'telephone' => SITE['telefone'],
        // 'founder' omitido até o Leo confirmar owner/founder (FICHA)
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => SITE['cidade_base'], 'postalCode' => SITE['cep'], 'addressRegion' => SITE['estado'], 'addressCountry' => SITE['pais']],
        'areaServed' => $area,
        'sameAs' => array_values(array_filter([SITE['instagram'], SITE['facebook']])) ?: null,
    ], static fn ($v) => $v !== null);
}

/** Arquivo onde a página /ajustes/cards salva os ajustes dos cartões do "Why BY LEO". */
const POR_QUE_AJUSTES_JSON = APP . '/data/por-que-ajustes.json';

/**
 * Valores finais dos cartões do "Why BY LEO": padrão de app/data/por-que-ajustes.php + o que estiver salvo no .json,
 * só com chaves conhecidas e dentro dos limites. Retorna [índice do cartão => [chave => número]].
 */
function por_que_ajustes(?array $salvos = null): array
{
    $cfg = data('por-que-ajustes');
    if ($salvos === null) {
        $json = is_file(POR_QUE_AJUSTES_JSON) ? json_decode((string) file_get_contents(POR_QUE_AJUSTES_JSON), true) : null;
        $salvos = is_array($json) ? $json : [];
    }
    $out = [];
    foreach ($cfg['padrao'] as $i => $padrao) {
        $vals = $padrao;
        foreach (($salvos[$i] ?? []) as $k => $v) {
            if (!isset($padrao[$k], $cfg['campos'][$k]) || !is_numeric($v)) { continue; }
            [, , $min, $max] = $cfg['campos'][$k];
            $vals[$k] = max($min, min($max, (float) $v));
        }
        $out[$i] = $vals;
    }
    return $out;
}

/** Variáveis CSS inline de um cartão do "Why BY LEO" (ex.: "--img-l:54%;--img-w:46%;..."). */
function por_que_estilo(int $i): string
{
    $campos = data('por-que-ajustes')['campos'];
    $css = '';
    foreach (por_que_ajustes()[$i] ?? [] as $k => $v) {
        $css .= '--' . $k . ':' . rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.') . $campos[$k][5] . ';';
    }
    return $css;
}
