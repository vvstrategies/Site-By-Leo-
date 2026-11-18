<?php
// Roteador do servidor embutido do PHP (somente desenvolvimento local):
// php -S localhost:8080 -t public public/router.php
$file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($_SERVER['REQUEST_URI'] !== '/' && is_file($file)) {
    return false;
}
require __DIR__ . '/index.php';
