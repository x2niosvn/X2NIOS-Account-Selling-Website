<?php
/**
 * Database Class - PDO Singleton
 * Kết nối MySQL qua PDO, prepared statements
 */

require_once dirname(__DIR__) . '/config.php';

class Database
{
    private static ?PDO $instance = null;
    private static array $config = [
        'host' => DB_HOST,
        'dbname' => DB_NAME,
        'charset' => DB_CHARSET,
        'user' => DB_USER,
        'pass' => DB_PASS
    ];

    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                self::$config['host'],
                self::$config['dbname'],
                self::$config['charset']
            );
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            self::$instance = new PDO($dsn, self::$config['user'], self::$config['pass'], $options);
        }
        return self::$instance;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function fetchOne(string $sql, array $params = []): array|false
    {
        return self::query($sql, $params)->fetch();
    }

    public static function lastInsertId(): string
    {
        return self::getInstance()->lastInsertId();
    }

    public static function rowCount(string $sql, array $params = []): int
    {
        return self::query($sql, $params)->rowCount();
    }
}
