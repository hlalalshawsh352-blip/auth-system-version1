<?php
// app/models/User.php

require_once __DIR__ . '/../../config/database.php';

class User
{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->connect();
    }

    /**
     * إنشاء مستخدم جديد
     */
    public function create($uuid, $name, $email, $password)
    {
        $query = "
            INSERT INTO users (uuid, name, email, password)
            VALUES (:uuid, :name, :email, :password)
        ";

        $stmt = $this->connection->prepare($query);

        return $stmt->execute([
            ':uuid' => $uuid,
            ':name' => $name,
            ':email' => $email,
            ':password' => $password
        ]);
    }

    /**
     * البحث بواسطة البريد
     */
    public function findByEmail($email)
    {
        $query = "
            SELECT * FROM users
            WHERE email = :email
            LIMIT 1
        ";

        $stmt = $this->connection->prepare($query);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * جلب المستخدم بواسطة الـ ID
     */
    public function findById($id)
    {
        $query = "
            SELECT * FROM users
            WHERE id = :id
            LIMIT 1
        ";

        $stmt = $this->connection->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * تحديث آخر تسجيل دخول
     */
    public function updateLastLogin($id)
    {
        $query = "
            UPDATE users
            SET last_login_at = NOW()
            WHERE id = :id
        ";

        $stmt = $this->connection->prepare($query);

        return $stmt->execute([':id' => $id]);
    }
}
