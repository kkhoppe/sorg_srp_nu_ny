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
            throw new RuntimeException('Database environment variables are not configured.');
        }

        $dbs = 'mysql:host=' . $host . ';dbname=' . $dbname;
        $pdo = new PDO($dbs, $user, $password);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    }
}
?>