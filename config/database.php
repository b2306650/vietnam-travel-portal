<?php
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        // Load .env file
        $envFile = __DIR__ . '/../.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                    list($key, $value) = explode('=', $line, 2);
                    $_ENV[trim($key)] = trim($value);
                }
            }
        }
        $dsn = isset($_ENV['DB_DSN']) ? $_ENV['DB_DSN'] : 'pgsql:host=localhost;port=5432;dbname=vietnam_travel';
        $user = isset($_ENV['DB_USER']) ? $_ENV['DB_USER'] : 'postgres';
        $pass = isset($_ENV['DB_PASS']) ? $_ENV['DB_PASS'] : '';
        try {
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
// Get global PDO instance
$db = Database::getInstance()->getConnection();
$pdo = $db; // Alias for convenience
?>