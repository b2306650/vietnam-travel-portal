<?php
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $databaseUrl = getenv('DATABASE_URL');
        
        if ($databaseUrl) {
            $dbParams = parse_url($databaseUrl);
            $host = $dbParams['host'];
            $port = $dbParams['port'] ?? 5432;
            $user = $dbParams['user'];
            $pass = $dbParams['pass'];
            $dbname = ltrim($dbParams['path'], '/');
        } else {
            $host = getenv('PGHOST') ?: 'localhost';
            $port = getenv('PGPORT') ?: 5432;
            $user = getenv('PGUSER') ?: 'postgres';
            $pass = getenv('PGPASSWORD') ?: '';
            $dbname = getenv('PGDATABASE') ?: 'vietnam_travel';
        }
        
        try {
            $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
            $this->connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
}
