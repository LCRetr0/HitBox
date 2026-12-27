<?php

class ConexaoPostgres {
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO {
        if (self::$instance === null) {
        
            $configPath = __DIR__ . '/../config/database.php';
            
            if (!file_exists($configPath)) {
               
                $config = [
                    'host'    => getenv('DB_HOST') ?: '',
                    'port'    => getenv('DB_PORT') ?: '',
                    'db'      => getenv('DB_NAME') ?: '',
                    'user'    => getenv('DB_USER') ?: '',
                    'pass'    => getenv('DB_PASS') ?: '',
                    'sslmode' => 'require'
                ];
            } else {
                $config = require $configPath;
            }

            try {
                $dsn = sprintf(
                    "pgsql:host=%s;port=%s;dbname=%s;sslmode=%s;options='--search_path=public'",
                    $config['host'],
                    $config['port'],
                    $config['db'],
                    $config['sslmode']
                );

                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_TIMEOUT => 5,
                    PDO::ATTR_PERSISTENT => false
                ];

                self::$instance = new PDO($dsn, $config['user'], $config['pass'], $options);

            } catch (\PDOException $e) {
                if (function_exists('applog')) {
                    applog('error', "Falha de conexão PDO: " . $e->getMessage());
                }
                throw new \Exception("Erro ao conectar com o banco de dados: " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}