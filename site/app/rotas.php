<?php
declare(strict_types=1);

/**
 * Lista central de rotas públicas (sitemap.xml e scripts de verificação, que leem o sitemap).
 * Rotas fixas + uma por serviço (app/data/servicos.php) + uma por região (app/data/regioes.php).
 * URLs em inglês: /services/<slug>, /carpet-cleaning-<cidade>, /service-areas, /about, /how-we-work, /contact.
 */
function rotas_site(): array
{
    $rotas = ['/', '/services'];
    foreach (array_keys(data('servicos')) as $slug) {
        $rotas[] = url_servico((string) $slug);
    }
    $rotas[] = '/service-areas';
    foreach (array_keys(data('regioes')) as $slug) {
        $rotas[] = url_regiao((string) $slug);
    }
    array_push($rotas, '/about', '/how-we-work', '/contact', '/privacy-policy');
    return $rotas;
}

/** URL de uma região: /carpet-cleaning-<cidade> (ex.: /carpet-cleaning-orlando) */
function url_regiao(string $slug): string
{
    return '/carpet-cleaning-' . $slug;
}

/** URL de um serviço: /services/<slug> */
function url_servico(string $slug): string
{
    return '/services/' . $slug;
}
