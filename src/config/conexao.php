<?php

function pcstore_env(string $name, string $default): string
{
    $value = getenv($name);
    if ($value !== false) {
        return $value;
    }

    static $environment = null;
    if ($environment === null) {
        $environment = [];
        $envFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';

        if (is_file($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES);
            if ($lines === false) {
                throw new RuntimeException('Não foi possível ler o arquivo .env.');
            }

            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#') {
                    continue;
                }

                $separator = strpos($line, '=');
                if ($separator === false) {
                    throw new RuntimeException('Formato inválido no arquivo .env.');
                }

                $key = trim(substr($line, 0, $separator));
                $entry = trim(substr($line, $separator + 1));
                if (preg_match('/^[A-Z_][A-Z0-9_]*$/', $key) !== 1) {
                    throw new RuntimeException('Nome de variável inválido no arquivo .env.');
                }

                $quote = substr($entry, 0, 1);
                if (($quote === '"' || $quote === "'") && substr($entry, -1) === $quote) {
                    $entry = substr($entry, 1, -1);
                }

                $environment[$key] = $entry;
            }
        }
    }

    return $environment[$name] ?? $default;
}

/** Cria e reutiliza a conexão PDO com o banco da loja.
 * @return PDO Conexão configurada para MySQL.
 */
function pcstore_db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host = pcstore_env('DB_HOST', 'localhost');
        $database = pcstore_env('DB_NAME', 'db_pcstore');
        $username = pcstore_env('DB_USER', '');
        if ($username === '') {
            throw new RuntimeException('Configure DB_USER no ambiente ou no arquivo .env.');
        }
        $password = pcstore_env('DB_PASSWORD', '');

        $pdo = new PDO(
            "mysql:host={$host};dbname={$database};charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    return $pdo;
}
