<?php
declare(strict_types=1);

class Database
{
    private static ?PDO $pdo = null;

    public static function boot(?array $cfg = null): PDO
    {
        if (self::$pdo) {
            return self::$pdo;
        }
        $cfg = $cfg ?: require CONFIG . '/database.php';
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $cfg['host'],
            $cfg['port'] ?? '3306',
            $cfg['name'],
            $cfg['charset'] ?? 'utf8mb4'
        );
        self::$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return self::$pdo;
    }

    public static function pdo(): PDO
    {
        return self::$pdo ?: self::boot();
    }

    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function execute(string $sql, array $params = []): bool
    {
        $stmt = self::pdo()->prepare($sql);
        return $stmt->execute($params);
    }

    public static function insert(string $table, array $data): int
    {
        $cols = implode(', ', array_map(fn($c) => "`$c`", array_keys($data)));
        $ph = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO `$table` ($cols) VALUES ($ph)";
        self::execute($sql, array_values($data));
        return (int) self::pdo()->lastInsertId();
    }

    public static function update(string $table, array $data, string $where, array $params = []): bool
    {
        $set = implode(', ', array_map(fn($c) => "`$c` = ?", array_keys($data)));
        $sql = "UPDATE `$table` SET $set WHERE $where";
        return self::execute($sql, array_merge(array_values($data), $params));
    }

    public static function delete(string $table, string $where, array $params = []): bool
    {
        return self::execute("DELETE FROM `$table` WHERE $where", $params);
    }

    public static function count(string $table, string $where = '1=1', array $params = []): int
    {
        $row = self::fetch("SELECT COUNT(*) AS c FROM `$table` WHERE $where", $params);
        return (int) ($row['c'] ?? 0);
    }

    public static function sum(string $table, string $column, string $where = '1=1', array $params = []): float
    {
        $row = self::fetch("SELECT COALESCE(SUM(`$column`),0) AS s FROM `$table` WHERE $where", $params);
        return (float) ($row['s'] ?? 0);
    }
}
