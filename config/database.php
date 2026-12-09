<?php
declare(strict_types=1);
final class Database {
    private array $config;
    private ?PDO $connection = null;
    public function __construct() {
        $this->config = is_file(__DIR__.'/local.php') ? require __DIR__.'/local.php' : [
            'host'=>getenv('DB_HOST') ?: '127.0.0.1', 'port'=>getenv('DB_PORT') ?: '3306',
            'dbname'=>getenv('DB_NAME') ?: 'dblibreria', 'user'=>getenv('DB_USER') ?: 'root',
            'pass'=>getenv('DB_PASS') ?: ''
        ];
    }
    public function connect(): PDO {
        if (!$this->connection) {
            $c=$this->config;
            $this->connection=new PDO("mysql:host={$c['host']};port={$c['port']};dbname={$c['dbname']};charset=utf8mb4", $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false
            ]);
        }
        return $this->connection;
    }
}
