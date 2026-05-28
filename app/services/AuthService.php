<?php
// app/services/AuthService.php

require_once __DIR__ . '/../models/User.php';

class AuthService
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * تسجيل دخول المستخدم
     */
    public function login($email, $password)
    {
        $email = trim($email);
        $password = trim($password);

        if (empty($email) || empty($password)) {
            return 'All fields are required';
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return 'Invalid email or password';
        }

        if (!password_verify($password, $user['password'])) {
            return 'Invalid email or password';
        }

        // حماية من Session Fixation
        session_regenerate_id(true);

        // تخزين user_id في الـ Session
        $_SESSION['user_id'] = $user['id'];

        // اختياري: بيانات مفيدة للواجهة
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        // تحديث آخر تسجيل دخول
        $this->userModel->updateLastLogin($user['id']);

        return true;
    }

    /**
     * هل المستخدم مسجل دخول؟
     */
    public function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * جلب المستخدم الحالي من قاعدة البيانات
     */
    public function getCurrentUser()
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return $this->userModel->findById($_SESSION['user_id']);
    }

    /**
     * تسجيل الخروج
     */
    public function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 3600,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
    public function register($name, $email, $password)
    {
        // تنظيف البيانات
        $name = trim($name);
        $email = trim($email);
        $password = trim($password);

        /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

        if (
            empty($name) ||
            empty($email) ||
            empty($password)
        ) {
            return 'All fields are required';
        }

        /*
    |--------------------------------------------------------------------------
    | التحقق من البريد
    |--------------------------------------------------------------------------
    */

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Invalid email format';
        }

        /*
    |--------------------------------------------------------------------------
    | التحقق من التكرار
    |--------------------------------------------------------------------------
    */

        $existingUser = $this->userModel->findByEmail($email);

        if ($existingUser) {
            return 'Email already exists';
        }

        /*
    |--------------------------------------------------------------------------
    | تشفير كلمة المرور
    |--------------------------------------------------------------------------
    */

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        /*
    |--------------------------------------------------------------------------
    | إنشاء UUID
    |--------------------------------------------------------------------------
    */

        $uuid = uniqid('user_', true);

        /*
    |--------------------------------------------------------------------------
    | إنشاء المستخدم
    |--------------------------------------------------------------------------
    */

        $created = $this->userModel->create(
            $uuid,
            $name,
            $email,
            $hashedPassword
        );

        if ($created) {
            return true;
        }

        return 'Registration failed';
    }
}
