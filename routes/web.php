<?php

use App\Core\Router;
// routes/web.php

require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$router = new Router();

$router->get('/', ['AuthController', 'showLogin']);
$router->get('/login', ['AuthController', 'showLogin']);
$router->post('/login', ['AuthController', 'login']);

$router->get('/register', ['AuthController', 'showRegister']);
$router->post('/register', ['AuthController', 'register']);

$router->get('/dashboard', ['AuthController', 'dashboard']);
$router->get('/logout', ['AuthController', 'logout']);
