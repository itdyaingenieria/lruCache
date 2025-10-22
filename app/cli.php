<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Infrastructure\LRUCache;

$cache = new LRUCache(3);

echo "=== LRU Cache CLI- DFYA ===\n";
echo "Comandos:\n put <key> <value>\n get <key>\n dump\n exit\n";

while (true) {
    echo "\n> ";
    $input = trim(fgets(STDIN));
    $parts = explode(' ', $input);
    $cmd = strtolower($parts[0] ?? '');

    switch ($cmd) {
        case 'put':
            if (count($parts) < 3) {
                echo "Uso: put <key> <value>\n";
                break;
            }
            [$cmd, $key, $value] = $parts;
            $cache->put($key, $value);
            echo "✔ Guardado {$key}={$value}\n";
            break;
        case 'get':
            $key = $parts[1] ?? '';
            $val = $cache->get($key);
            echo $val !== null ? "Valor: $val\n" : "No encontrado\n";
            break;
        case 'dump':
            print_r($cache->dump());
            break;
        case 'exit':
            exit("Bye!\n");
        default:
            echo "Comando no reconocido.\n";
    }
}
