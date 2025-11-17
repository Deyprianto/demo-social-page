<?php
declare(strict_types=1);

// autoload
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

// tiny .env loader
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        [$key, $val] = array_map('trim', explode('=', $line, 2) + [1=>null]);
        if ($key && $val !== null) {
            putenv("$key=$val");
            $_ENV[$key] = $val;
        }
    }
}

use App\Core\Router;
use App\Core\Session;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\FeedController;

Session::start();

$router = new Router();
$auth = new AuthController();
$dash = new DashboardController();
$feed = new FeedController();

// Auth routes
$router->get('/', fn() => $auth->showLogin());
$router->get('/login', fn() => $auth->showLogin());
$router->get('/register', fn() => $auth->showRegister());
$router->post('/register', fn() => $auth->register());
$router->post('/login', fn() => $auth->login());
$router->get('/logout', fn() => $auth->logout());

// Dashboard
$router->get('/dashboard', fn() => $dash->index());

// Feed routes
$router->get('/feed', fn() => $feed->index());
$router->post('/feed/create', fn() => $feed->create());
$router->post('/feed/like', fn() => $feed->toggleLike());
$router->post('/feed/comment', fn() => $feed->addComment());
$router->post('/feed/delete', fn() => $feed->delete());

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');