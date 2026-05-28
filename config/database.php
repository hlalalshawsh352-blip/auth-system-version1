<?php

class Database
{
    private $host = "localhost";
    private $dbname = "auth_system";
    private $username = "hilal";
    private $password = "";

    public $connection;

    /**
     * إنشاء الاتصال
     */
    public function connect()
    {
        try {

            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}",
                $this->username,
                $this->password
            );

            // إظهار الأخطاء
            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $this->connection;
        } catch (PDOException $e) {

            die("Database Connection Failed: " . $e->getMessage());
        }
    }
}
