<?php

namespace App\Middleware;

use App\Services\AuthService;

class AuthMiddleware
{
    public static function handle()
    {
        $authService = new AuthService();
        if (!$authService->isLoggedIn()) {
            header("Location: /login");
            exit;
        }
        return true;
    }
}
