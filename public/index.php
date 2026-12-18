<?php

use src\Controllers\AuthController;
use src\Controllers\AuthorController;
use src\Controllers\BookController;
use src\Controllers\HomeController;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

$route = $_GET['route'] ?? 'home';

switch ($route) {
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;
    
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'admin/dashboard':
    case 'admin/authors':
        $controller = new AuthorController();
        $controller->index();
        break;

    case 'admin/authors/create':
        $controller = new AuthorController();
        $controller->create();
        break;
    
    case 'admin/authors/edit':
        $controller = new AuthorController();
        $controller->edit();
        break;

    case 'admin/authors/delete':
        $controller = new AuthorController();
        $controller->delete();
        break;

    case 'admin/books':
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ?route=login');
            exit;
        }
        $contentView = __DIR__ . '/../src/Views/admin/books.php';
        require_once __DIR__ . '/../src/Views/admin/dashboard.php';
        break;
        
    case 'admin/books/create':
        $controller = new BookController();
        $controller->create();
        break;

    case 'authors':
        $controller = new HomeController();
        $controller->authors();
        break;

    case 'author':
        $controller = new HomeController();
        $controller->author();
        break;

    case 'home':
    default:
        $controller = new HomeController();
        $controller->index();
}
