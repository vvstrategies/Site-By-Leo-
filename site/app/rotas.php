<?php
declare(strict_types=1);

/**
 * Lista central de rotas públicas (sitemap.xml e scripts de verificação, que leem o sitemap).
 * Rotas fixas + uma por serviço (app/data/servicos.php) + uma por região (app/data/regioes.php).
 */
function rotas_site(): array
{
    $rotas = ['/', '/servicos'];
    foreach (array_keys(data('servicos')) as $slug) {
        $rotas[] = '/servicos/' . $slug;
    }
    $rotas[] = '/areas-atendidas';
    foreach (array_keys(data('regioes')) as $slug) {
        $rotas[] = '/limpeza-de-sofa-' . $slug;
    }
    array_push($rotas, '/sobre', '/como-trabalhamos', '/contato', '/politica-de-privacidade');
    return $rotas;
}

/** URL de uma região: /limpeza-de-sofa-<slug> */
function url_regiao(string $slug): string
{
    return '/limpeza-de-sofa-' . $slug;
}

/** URL de um serviço: /servicos/<slug> */
function url_servico(string $slug): string
{
    return '/servicos/' . $slug;
}
