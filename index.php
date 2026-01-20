<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once "app/controller/controller.php";
require_once "app/controller/premiumController.php";
require_once "app/controller/adminController.php";
require_once "app/controller/dBController.php";

$requestUrl = $_SERVER['REQUEST_URI'];
$parsedUrl = parse_url($requestUrl);
$requestPath = $parsedUrl['path'];

$routes = [
    '/' => 'Controller@index',
    '/abouts' => 'Controller@abouts',
    '/allproducts' => 'Controller@allproducts',
    '/premium/allpremiumproducts' => 'PremiumController@allpremiumproducts',
    '/singleproduct' => 'Controller@singleproduct',
    '/contact' => 'Controller@contact',
    '/test' => 'Controller@test',
    '/admin' => 'AdminController@adminLogin',
    '/logout' => 'AdminController@adminLogout',
    '/admin/adminDashboard' => 'AdminController@index',
    '/premium/singleproduct' => 'PremiumController@singleproduct',
    '/admin/adminCompanySettings' => 'AdminController@adminCompanySettings',
    '/admin/productDashboard' => 'AdminController@productDashboard',
    '/admin/clientDashboard' => 'AdminController@clientDashboard',
    '/admin/premiumMember' => 'AdminController@premiumMember',
    '/admin/adminCategory' => 'AdminController@adminCategory',
    '/login' => 'Controller@login',
];

function isLoggedIn()
{
    return isset($_SESSION['username']) && isset($_SESSION['type']);
}

function isAdmin()
{
    return isLoggedIn() && AdminController::decrypt($_SESSION['type']) === 'admin';
}

function isMember()
{
    return isLoggedIn() && AdminController::decrypt($_SESSION['type']) === 'member';
}

function isAuthorized($requiredRole = null)
{
    if (!isLoggedIn()) {
        return false;
    }

    if ($requiredRole === null) {
        return true;
    } elseif ($requiredRole === 'admin') {
        return isAdmin();
    } elseif ($requiredRole === 'member') {
        return isMember();
    } elseif ($requiredRole === 'any') {
        return isAdmin() || isMember();
    }

    return false;
}

$accessRules = [
    'premium' => [
        'requiresAuth' => true,
        'role' => 'any',
        'redirect' => '/login',
    ],
    'admin' => [
        'requiresAuth' => true,
        'role' => 'admin',
        'redirect' => '/admin',
        'successRedirect' => '/admin/adminDashboard',
    ],
    'login' => [
        'redirectIfAuth' => true,
        'redirect' => '/premium/allpremiumproducts',
    ],
];

if (strpos($requestPath, '/premium') === 0) {
    if (!isAuthorized('any')) {
        header("Location: {$accessRules['premium']['redirect']}");
        exit();
    }
}

if ($requestPath === '/admin') {
    if (isAdmin()) {
        header("Location: {$accessRules['admin']['successRedirect']}");
        exit();
    }
    if (isMember()) {
        header("Location: {$accessRules['login']['redirect']} ");
        exit();
    }
}

if ($requestPath === '/login') {
    if (isAuthorized('any')) {
        header("Location: {$accessRules['login']['redirect']}");
        exit();
    }
}

if (strpos($requestPath, '/admin/') === 0) {
    if (!isAdmin()) {
        header("Location: {$accessRules['admin']['redirect']}");
        exit();
    }
}

$controllerMethod = $routes[$requestPath] ?? null;

try {
    if ($controllerMethod !== null) {
        list($controllerName, $methodName) = explode('@', $controllerMethod);

        spl_autoload_register(function ($class) {
            $filePath = __DIR__ . "/app/controller/{$class}.php";
            if (file_exists($filePath)) {
                include $filePath;
            }
        });

        if (class_exists($controllerName) && method_exists($controllerName, $methodName)) {
            $controller = new $controllerName();
            $queryParams = $_GET;
            if ($methodName === 'singleproduct' && isset($queryParams['id'])) {
                $controller->$methodName($queryParams['id']);
            } else {
                $controller->$methodName();
            }
        } else {
            $controller = new Controller();
            $controller->notFound();
        }
    } else {
        $controller = new Controller();
        $controller->notFound();
    }
} catch (Exception $e) {
    $controller = new Controller();
    $controller->error505($e->getMessage());
}
?>