<?php
// app/core/Model.php

class Model
{
    protected $db;

    public function __construct()
    {
        $config = require "../config/database.php";
        $dsn = "mysql:host={$config['host']};dbname={$config['db']};charset={$config['charset']}";

        try {
            $this->db = new PDO($dsn, $config['user'], $config['pass'], $config['options']);
        } catch (PDOException $e) {
            die("DB Connection Error: " . $e->getMessage());
        }
    }
}
