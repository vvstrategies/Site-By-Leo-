<?php
declare(strict_types=1);

/**
 * Conexão PDO (MySQL da Hostinger) lida do .env. Retorna null se o banco
 * não estiver configurado (ex.: ambiente local), para os chamadores usarem fallback.
 */
function db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }
    global $env;
    if (empty($env['DB_NAME']) || empty($env['DB_USER'])) {
        return $pdo = null;
    }
    // A Hostinger recusa o socket do MySQL por ~1 s quando há muitas conexões seguidas
    // ("[2002] Operation not permitted"): tenta de novo com espera curta antes de desistir.
    foreach ([0, 250, 600, 1200] as $espera) {
        usleep($espera * 1000);
        try {
            $pdo = new PDO(
                sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $env['DB_HOST'] ?? 'localhost', $env['DB_NAME']),
                $env['DB_USER'],
                $env['DB_PASS'] ?? '',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
            );
            // NOW() do MySQL no mesmo fuso do PHP (o servidor da Hostinger roda em UTC)
            $pdo->exec("SET time_zone = '" . (new DateTime())->format('P') . "'");
            return $pdo;
        } catch (PDOException $e) {
            $pdo = null;
            if ((int) ($e->errorInfo[1] ?? $e->getCode()) !== 2002) {
                break; // senha errada, banco inexistente etc.: não adianta repetir
            }
        }
    }
    error_log('[pj] DB indisponível: ' . $e->getMessage());
    return $pdo;
}
