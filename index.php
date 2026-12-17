<?php
/**
 * index.php — Front Controller / Router
 *
 * All HTTP requests are rewritten here by .htaccess.
 * Clean URL examples:
 *   GET  /menu          → page=menu,         action=index
 *   GET  /menu/product  → page=menu,         action=product
 *   POST /cart/add      → page=cart,         action=add
 *   GET  /admin         → page=admin,        action=index
 *   GET  /admin/orders  → page=admin/orders, action=index
 */

declare(strict_types=1);

// ── Bootstrap ────────────────────────────────────────────────
ini_set('display_errors', '0');
$sessionStarted = session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/middleware/Auth.php';
require_once __DIR__ . '/helpers/session.php';
require_once __DIR__ . '/helpers/format.php';
require_once __DIR__ . '/helpers/validation.php';

// ── Parse route from REQUEST_URI ─────────────────────────────
// Strip query string and leading slash, then split into segments.
$uri      = (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$uri      = ltrim($uri, '/');
// Remove the sub-directory prefix when running inside /Chingu-Chikin/
$baseDir  = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($baseDir !== '' && ($uri === $baseDir || str_starts_with($uri, $baseDir . '/'))) {
    $uri = ltrim(substr($uri, strlen($baseDir)), '/');
}

$segments = array_filter(explode('/', $uri), 'strlen');
$segments = array_values($segments);

// Fallback to 'menu' (homepage) when the root is requested.
$controller = $segments[0] ?? 'menu';
$action     = $segments[1] ?? 'index';

// ── Admin 3-segment routing ───────────────────────────────────
// /admin/categories/create   → action = "categoriesCreate"
// /admin/categories/5/edit   → action = "categoriesEdit",  $_GET['id'] = 5
// /admin/categories/5/delete → action = "categoriesDelete", $_GET['id'] = 5
if ($controller === 'admin' && isset($segments[2])) {
    $seg2 = $segments[2];
    $seg3 = $segments[3] ?? null;
    if ($seg3 !== null) {
        // /admin/{resource}/{id}/{verb}
        if (is_numeric($seg2)) {
            $_GET['id'] = (int) $seg2;
            $action = $segments[1] . ucfirst($seg3);
        } else {
            // /admin/{resource}/{sub-resource}/...
            $action = $segments[1] . ucfirst($seg2);
        }
    } elseif (is_numeric($seg2)) {
        // /admin/{resource}/{id}  → resource + "Detail"
        $_GET['id'] = (int) $seg2;
        $action = $segments[1] === 'orders' ? 'ordersDetail' : $segments[1];
    } else {
        // /admin/{resource}/{verb}  e.g. categories/create
        $action = $segments[1] . ucfirst($seg2);
    }
}

// Map GET /auth (no action segment) to showLogin
if ($controller === 'auth' && $action === 'index') {
    $action = 'showLogin';
}


if (!$sessionStarted) {
    http_response_code(500);
    require __DIR__ . '/views/errors/500.php';
    return;
}

// Each controller explicitly lists its HTTP actions and access policy.
$routes = [
    'menu' => ['MenuController', '',
        'index product',
        ''],
    'auth' => ['AuthController', '',
        'showLogin showRegister profile',
        'login register logout profile'],
    'cart' => ['CartController', 'customer',
        'index count',
        'add update remove applyPromo removePromo'],
    'checkout' => ['OrderController', 'customer',
        'index showCheckout',
        ''],
    'orders' => ['OrderController', 'customer',
        'confirmation history detail track',
        'placeOrder track cancelOrder'],
    'staff' => ['StaffController', 'staff',
        'index queue orderDetail',
        'updateStatus confirmPayment cancelOrder'],
    'admin' => ['AdminController', 'admin',
        'index dashboard categories categoriesCreate categoriesEdit products productsCreate productsEdit flavors flavorsCreate flavorsEdit users promos promosCreate promosEdit orders ordersDetail reports',
        'categoriesStore categoriesUpdate categoriesDestroy productsStore productsUpdate productsDestroy variantsStore variantsUpdate variantsDestroy flavorsStore flavorsUpdate flavorsDestroy productFlavorsAssign productFlavorsUnassign updateUserRole toggleUserActive promosStore promosUpdate promosDeactivate ordersUpdateStatus cancelOrder'],
];
$verb = $_SERVER['REQUEST_METHOD'];
if ($controller === 'auth' && in_array($verb, ['GET', 'HEAD'], true)) {
    $action = match ($action) {
        'login' => 'showLogin',
        'register' => 'showRegister',
        default => $action,
    };
}
$method = lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $action))));

if (!isset($routes[$controller]) || count($segments) > ($controller === 'admin' ? 4 : 2)) {
    http_response_code(404);
    require __DIR__ . '/views/errors/404.php';
    return;
}
[$class, $role, $get, $post] = $routes[$controller];
$allowed = [];
if ($get !== '' && in_array($method, explode(' ', $get), true)) {
    $allowed = ['GET', 'HEAD'];
}
if ($post !== '' && in_array($method, explode(' ', $post), true)) {
    $allowed[] = 'POST';
}
if (!$allowed) {
    http_response_code(404);
    require __DIR__ . '/views/errors/404.php';
    return;
}
if (!in_array($verb, $allowed, true)) {
    header('Allow: ' . implode(', ', $allowed));
    http_response_code(405);
    exit('Method not allowed.');
}

ob_start();
try {
    Auth::refresh();
    if ($controller === 'orders' && $method === 'track') {
        $role = '';
    }
    if ($controller === 'auth' && $method === 'logout') {
        Auth::requireLogin();
    } elseif ($role === 'staff') {
        Auth::requireStaffOrAdmin();
    } elseif ($role !== '') {
        Auth::requireRole($role);
    }

    if ($verb === 'POST') {
        csrf_verify();
        foreach ($_POST as $field => $value) {
            if (!is_string($value) && !($controller === 'cart' && $method === 'add'
                && $field === 'flavor_allocations' && is_array($value))) {
                http_response_code(400);
                exit('Invalid form field.');
            }
        }
    }
    foreach ($_GET as $value) {
        if (is_array($value)) {
            http_response_code(400);
            exit('Invalid query parameter.');
        }
    }

    require_once __DIR__ . '/controllers/' . $class . '.php';
    (new $class())->$method();
    ob_end_flush();
} catch (Throwable $error) {
    ob_end_clean();
    error_log((string) $error);
    http_response_code(500);
    require __DIR__ . '/views/errors/500.php';
}
