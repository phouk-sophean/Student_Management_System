<?php
session_start();

require __DIR__ . '/controllers/StudentController.php';
require __DIR__ . '/controllers/AuthController.php';

$action = $_GET['action'] ?? 'dashboard';

$publicActions = ['login', 'logout'];

if (!in_array($action, $publicActions) && empty($_SESSION['user'])) {
    header('Location: index.php?action=login');
    exit;
}

$authController = new AuthController();

if ($action === 'login') {
    $authController->login();
    exit;
}

if ($action === 'logout') {
    $authController->logout();
    exit;
}

$controller = new StudentController($action);

switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'show':
        $controller->show();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'dashboard':
    default:
        $controller->dashboard();
        break;
}