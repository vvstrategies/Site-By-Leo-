<?php
/**
 * Avaliações do Google da BY LEO (ex-Mint). ESQUELETO: 'itens' vazio até o B2/B3 importar de
 * _handoff/dados/avaliacoes.json (texto fiel; as 6 em espanhol usam text_en; NÃO publicar a que cita concorrente).
 * 'nota' e 'total' ficam vazios até o Leo confirmar (FICHA: GBP 5.0 / 29 hoje, mas o painel mostra "Temporarily closed").
 *
 * ATENÇÃO: as funções só existem depois de chamar data('avaliacoes') uma vez (ex.: no topo do partial/página).
 * Uso:  data('avaliacoes')['itens']  ·  avaliacoes_todas() · avaliacoes_destaques(?int) · avaliacoes_por_servico(string, ?int)
 *       avaliacoes_resumo() · avaliacoes_perfil_url()
 * Campos de cada item: id, nome, iniciais, estrelas, mesAno, texto, destaque, servicos[] (slugs EN de app/data/servicos.php).
 */
if (!function_exists('avaliacoes_todas')) {
    /** Todas as avaliações com texto. */
    function avaliacoes_todas(bool $comAntigos = true): array
    {
        $itens = data('avaliacoes')['itens'] ?? [];
        if ($comAntigos) {
            return $itens;
        }
        return $itens;
    }

    /** Só os destaques (para fitas curtas e páginas de serviço). $limite opcional. */
    function avaliacoes_destaques(?int $limite = null): array
    {
        $r = array_values(array_filter(avaliacoes_todas(false), fn ($a) => $a['destaque']));
        return $limite ? array_slice($r, 0, $limite) : $r;
    }

    /** Avaliações cujo texto cita o serviço (slug de app/data/servicos.php); destaques primeiro. */
    function avaliacoes_por_servico(string $slug, ?int $limite = null): array
    {
        $r = array_values(array_filter(avaliacoes_todas(false), fn ($a) => in_array($slug, $a['servicos'], true)));
        usort($r, fn ($a, $b) => (int) $b['destaque'] <=> (int) $a['destaque']);
        return $limite ? array_slice($r, 0, $limite) : $r;
    }

    /** Resumo do perfil: nota, total, quantidade com texto. */
    function avaliacoes_resumo(): array
    {
        $d = data('avaliacoes');
        return ['nota' => $d['nota'], 'total' => $d['total'], 'comTexto' => count($d['itens'])];
    }

    /** Índice estável (0–7) da cor do avatar, derivado do nome (crc32 do nome sem acento/caixa); paleta em avaliacoes.css (.av-0 a .av-7). */
    function avaliacao_cor(string $nome): int
    {
        $n = mb_strtolower(trim($nome));
        $n = strtr($n, ['á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e', 'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ç' => 'c']);
        return crc32($n) % 8;
    }

    /** Cores (índices 0–7) para uma lista de avaliações: a do nome, pulando para a seguinte se repetir a do vizinho (inclui a emenda da fita). Determinístico. */
    function avaliacao_cores(array $itens): array
    {
        $r = [];
        foreach ($itens as $i => $a) {
            $c = avaliacao_cor($a['nome']);
            if ($i > 0 && $c === $r[$i - 1]) {
                $c = ($c + 1) % 8;
            }
            $r[$i] = $c;
        }
        $n = count($r);
        if ($n > 2 && $r[$n - 1] === $r[0]) {
            $r[$n - 1] = ($r[$n - 1] + 1) % 8;
            if ($r[$n - 1] === $r[$n - 2]) {
                $r[$n - 1] = ($r[$n - 1] + 1) % 8;
            }
        }
        return $r;
    }

    /** Nome para exibir: nome só com a inicial ("S.") vira "Customer S."; não inventa nome. */
    function avaliacao_nome_exibido(array $a): string
    {
        return mb_strlen(rtrim($a['nome'], '. ')) < 2 ? 'Customer ' . rtrim($a['nome'], ' ') : $a['nome'];
    }

    /** Link do perfil no Google Maps (sem parâmetros de rastreio). */
    function avaliacoes_perfil_url(): string
    {
        return data('avaliacoes')['perfil'];
    }
}

return [
    'nota' => '',
    'total' => 0,
    'perfil' => 'https://share.google/rUZePHsBiaJQlCpaK',
    'itens' => [],
];
