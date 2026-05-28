<?php
// app/core/Router.php

namespace App\Core;

class Router
{
    /**
     * تخزين جميع الـ Routes
     *
     * @var array
     */
    protected array $routes = [];

    /**
     * تخزين الـ Middlewares
     *
     * @var array
     */
    protected array $middlewares = [];

    /**
     * إضافة Route من نوع GET
     *
     * @param string $uri
     * @param array $handler
     * @return void
     */
    public function get(string $uri, array $handler): void
    {
        $this->routes['GET'][$uri] = $handler;
    }

    /**
     * إضافة Route من نوع POST
     *
     * @param string $uri
     * @param array $handler
     * @return void
     */
    public function post(string $uri, array $handler): void
    {
        $this->routes['POST'][$uri] = $handler;
    }

    /**
     * تسجيل Middleware لمسار معين
     *
     * @param string $uri
     * @param array $middleware
     * @return void
     */
    public function middleware(string $uri, array $middleware): void
    {
        $this->middlewares[$uri] = $middleware;
    }

    /**
     * تشغيل الـ Route المطلوب
     *
     * @param string $uri
     * @param string $method
     * @return void
     */
    public function dispatch(string $uri, string $method): void
    {
        // تنظيف الرابط من Query Parameters
        $uri = parse_url($uri, PHP_URL_PATH);

        // إزالة المسارات غير المطلوبة
        $ignoredPaths = [
            '/auth-system/public',
            '/index.php',
        ];

        foreach ($ignoredPaths as $path) {
            $uri = str_replace($path, '', $uri);
        }

        // إذا كان الرابط فارغاً
        if (empty($uri)) {
            $uri = '/';
        }

        // التحقق من وجود Middleware
        if (isset($this->middlewares[$uri])) {

            $middleware = $this->middlewares[$uri];

            $middlewareClass = $middleware[0];
            $middlewareMethod = $middleware[1];

            // تشغيل الـ Middleware
            if (class_exists($middlewareClass)) {

                $middlewareInstance = new $middlewareClass();

                $middlewareInstance->$middlewareMethod();
            }
        }

        // التحقق من وجود Route
        if (isset($this->routes[$method][$uri])) {

            $handler = $this->routes[$method][$uri];

            $controllerName = $handler[0];
            $methodName = $handler[1];

            // التحقق من وجود الـ Controller
            if (!class_exists($controllerName)) {
                die("Controller '{$controllerName}' not found.");
            }

            // إنشاء كائن Controller
            $controller = new $controllerName();

            // التحقق من وجود الميثود
            if (!method_exists($controller, $methodName)) {
                die("Method '{$methodName}' not found in controller.");
            }

            // تشغيل الميثود
            $controller->$methodName();
        } else {

            // Route غير موجود
            header("HTTP/1.0 404 Not Found");

            echo "<h1>404 - Not Found</h1>";
            echo "<p>The route <b>{$uri}</b> does not exist.</p>";
        }
    }
}
