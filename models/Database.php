<?php
class Database
{
    private string $host = "localhost";
    private string $dbname = "base_test";
    private string $user = "root";
    private string $pass = "";

    public function getPDOConnection(): \PDO
    {
        $pdo = new \PDO(
            "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
            $this->user,
            $this->pass
        );

        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }
}