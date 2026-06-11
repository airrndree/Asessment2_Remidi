<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/UserModel.php';
require_once __DIR__ . '/Models/LaporanModel.php';
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/LaporanController.php';
require_once __DIR__ . '/Controllers/DashboardController.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$routes = [
    'login'     => ['AuthController', 'login'],
    'register'  => ['AuthController', 'register'],
    'logout'    => ['AuthController', 'logout'],
    'dashboard' => ['DashboardController', 'index'],
    'laporan'   => ['LaporanController', 'index'],
    'laporan_tambah' => ['LaporanController', 'tambah'],
    'laporan_edit'   => ['LaporanController', 'edit'],
    'laporan_hapus'  => ['LaporanController', 'hapus'],
];

$publicPages = ['login', 'register'];

if (!in_array($page, $publicPages) && !isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '?page=login');
    exit;
}


if (in_array($page, $publicPages) && isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '?page=dashboard');
    exit;
}

if (isset($routes[$page])) {
    [$controllerName, $method] = $routes[$page];
    $controller = new $controllerName();
    $controller->$method();
} else {
    
    http_response_code(404);
    echo '<h1>404 - Halaman tidak ditemukan</h1>';
}
