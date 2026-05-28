<?php
// app/controllers/AuthController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../services/AuthService.php';

class AuthController extends Controller
{
    private $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLogin()
    {
        if ($this->authService->isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }

        $this->view('auth/login');
    }

    /**
     * تنفيذ تسجيل الدخول
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showLogin();
            return;
        }

        $result = $this->authService->login(
            $_POST['email'] ?? '',
            $_POST['password'] ?? ''
        );

        if ($result === true) {
            $this->redirect(BASE_URL . '/dashboard');
        } else {
            $this->view('auth/login', [
                'error' => $result
            ]);
        }
    }

    /**
     * صفحة التسجيل
     */
    public function showRegister()
    {
        if ($this->authService->isLoggedIn()) {

            $this->redirect(BASE_URL . '/dashboard');
        }

        $this->view('auth/register');
    }

    /**
     * تنفيذ التسجيل
     */
    public function register()
    {
        // التأكد أن الطلب POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            $this->showRegister();
            return;
        }

        $result = $this->authService->register(

            $_POST['name'] ?? '',
            $_POST['email'] ?? '',
            $_POST['password'] ?? ''
        );

        // نجاح التسجيل
        if ($result === true) {

            $this->redirect(BASE_URL . '/login');
        } else {

            $this->view('auth/register', [
                'error' => $result
            ]);
        }
    }

    /**
     * لوحة التحكم
     */
    public function dashboard()
    {
        // إذا لم يكن المستخدم مسجل دخول
        if (!$this->authService->isLoggedIn()) {

            $this->redirect(BASE_URL . '/login');
        }

        $user = $this->authService->getCurrentUser();

        $this->view('dashboard', [
            'user' => $user
        ]);
    }

    /**
     * تسجيل الخروج
     */
    public function logout()
    {
        $this->authService->logout();
        $this->redirect(BASE_URL . '/login');
    }
}
