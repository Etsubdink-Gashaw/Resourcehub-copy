
<?php

class RH_DB {
    private static $pdo = null;

    public static function get() {
        if (self::$pdo === null) {
            $config = rh_config();
            $db = $config['db'];

            self::$pdo = new PDO(
                'mysql:host=' . $db['host'] .
                ';port=' . ($db['port'] ?? 3306) .
                ';dbname=' . $db['dbname'] .
                ';charset=utf8mb4',
                $db['username'],
                $db['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }

        return self::$pdo;
    }
}
