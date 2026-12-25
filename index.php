<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
require 'app/db.php';
require 'app/helpers.php';
require 'app/models.php';
require 'app/controllers.php';
require 'app/extras.php';

set_exception_handler(function (Throwable $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Something went wrong. Please try again.');
});

if (isPost() && !hash_equals($_SESSION['csrf'] ?? '', input('csrf'))) {
    http_response_code(403);
    exit('Invalid request. Refresh the page.');
}

if (!empty($_SESSION['user']))
    $_SESSION['user']['role'] = query('SELECT role FROM users WHERE id=?', [$_SESSION['user']['id']])->fetchColumn();

$page = $_GET['page'] ?? 'dashboard';
if (!in_array($page, ['login', 'register']) && empty($_SESSION['user'])) go('login');

switch ($page) {
    case 'login':
    case 'register':   auth($page); break;
    case 'products':   productList(); break;
    case 'form':       productForm(); break;
    case 'categories': categoryPage(); break;
    case 'buy':    buyPage(); break;
    case 'orders': ordersPage(); break;
    case 'admin':  adminPage(); break;
    case 'delete':
        if (isPost() && isAdmin()) {
            query('DELETE FROM products WHERE id = ?', [(int)input('id')]);
            logActivity('Deleted a product');
            go('products', 'Product deleted.');
        }
        go('products', 'Not allowed.');
    case 'logout':
        if (isPost()) { session_destroy(); header('Location: index.php?page=login'); exit; }
        go('dashboard');

    
    default: dashboard();
}