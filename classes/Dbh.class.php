<?php
class Dbh {
    protected function connect(){
        $host = getenv('SRP_DB_HOST');
        $user = getenv('SRP_DB_USER');
        $password = getenv('SRP_DB_PASSWORD');
        $dbname = getenv('SRP_DB_NAME');

        if ($host === false || $host === '' ||
            $user === false || $user === '' ||
            $password === false || $password === '' ||
            $dbname === false || $dbname === '') {
            $configPath = dirname(__DIR__, 2) . '/srp-db-config.php';
            if (!is_file($configPath) || !is_readable($configPath)) {
                throw new RuntimeException('Database configuration file is missing or unreadable.');
            }

            $config = require $configPath;
            if (!is_array($config) ||
                !isset($config['host'], $config['user'], $config['password'], $config['name']) ||
                !is_string($config['host']) || $config['host'] === '' ||
                !is_string($config['user']) || $config['user'] === '' ||
                !is_string($config['password']) || $config['password'] === '' ||
                !is_string($config['name']) || $config['name'] === '') {
                throw new RuntimeException('Database configuration file is invalid.');
            }

            $host = $config['host'];
            $user = $config['user'];
            $password = $config['password'];
            $dbname = $config['name'];
        }

        $dbs = 'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8mb4';
        $pdo = new PDO($dbs, $user, $password);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    }
}
?>