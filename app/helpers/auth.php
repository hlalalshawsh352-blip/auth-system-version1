<?php

if (!function_exists('auth')) {
    function auth(): bool
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']);
    }
}

if (!function_exists('guest')) {
    function guest(): bool
    {
        return !auth();
    }
}

if (!function_exists('user')) {
    function user(): ?array
    {
        return auth() ? $_SESSION['user'] : null;
    }
}
