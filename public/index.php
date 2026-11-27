<?php
declare(strict_types=1);

/* ------------------------------------------------------------
   Front controller / router — based on mini-spms-secured, with
   method-aware routes, dynamic {id} segments and auth guards.
   ------------------------------------------------------------ */

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require dirname(__DIR__) . '/src/Support/autoload.php';

use App\Controllers\AdminController;
use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\MealPlanController;
use App\Controllers\MealPlanItemController;
use App\Controllers\ProfileController;
use App\Controllers\RecipeController;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;

/* Base path is computed from where index.php lives, so the app works in a subfolder. */
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = str_replace('\\', '/', dirname($script)); // dirname() returns "\" on Windows
define('BASE', rtrim($basePath, '/'));

$uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';
if (BASE !== '' && str_starts_with($path, BASE)) $path = substr($path, strlen(BASE));
$path = '/' . trim($path, '/');
if ($path === '/index.php') $path = '/';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/* [HTTP method, path pattern, controller, action, login required, role required] */
$routes = [
    ['GET',  '/',                                   HomeController::class,        'index',       false, null],
    ['GET',  '/login',                              AuthController::class,        'loginForm',   false, null],
    ['POST', '/login',                              AuthController::class,        'login',       false, null],
    ['GET',  '/register',                           AuthController::class,        'registerForm',false, null],
    ['POST', '/register',                           AuthController::class,        'register',    false, null],
    ['POST', '/logout',                             AuthController::class,        'logout',      true,  null],

    ['GET',  '/dashboard',                          DashboardController::class,   'index',       true,  null],

    ['GET',  '/recipes',                            RecipeController::class,      'index',       true,  null],
    ['GET',  '/recipes/create',                     RecipeController::class,      'createForm',  true,  null],
    ['POST', '/recipes',                            RecipeController::class,      'store',       true,  null],
    ['GET',  '/recipes/{id}',                       RecipeController::class,      'show',        true,  null],
    ['GET',  '/recipes/{id}/edit',                  RecipeController::class,      'editForm',    true,  null],
    ['POST', '/recipes/{id}/update',                RecipeController::class,      'update',      true,  null],
    ['POST', '/recipes/{id}/delete',                RecipeController::class,      'destroy',     true,  null],

    ['GET',  '/meal-plans',                         MealPlanController::class,    'index',       true,  null],
    ['GET',  '/meal-plans/create',                  MealPlanController::class,    'createForm',  true,  null],
    ['POST', '/meal-plans',                         MealPlanController::class,    'store',       true,  null],
    ['GET',  '/meal-plans/{id}',                    MealPlanController::class,    'show',        true,  null],
    ['GET',  '/meal-plans/{id}/edit',               MealPlanController::class,    'editForm',    true,  null],
    ['POST', '/meal-plans/{id}/update',             MealPlanController::class,    'update',      true,  null],
    ['POST', '/meal-plans/{id}/delete',             MealPlanController::class,    'destroy',     true,  null],
    ['POST', '/meal-plans/{id}/items',              MealPlanItemController::class,'store',       true,  null],
    ['POST', '/meal-plans/{id}/items/{item}/update',MealPlanItemController::class,'update',      true,  null],
    ['POST', '/meal-plans/{id}/items/{item}/delete',MealPlanItemController::class,'destroy',     true,  null],

    ['GET',  '/profile',                            ProfileController::class,     'index',       true,  null],
    ['POST', '/profile',                            ProfileController::class,     'update',      true,  null],

    ['GET',  '/admin',                              AdminController::class,       'index',       true,  'admin'],
    ['POST', '/admin/recipes/{id}/delete',          AdminController::class,       'deleteRecipe',true,  'admin'],
    ['POST', '/admin/users/{id}/delete',            AdminController::class,       'deleteUser',  true,  'admin'],

    ['GET',  '/api/recipes/search',                 ApiController::class,         'search',      true,  null],
];

/** Convert '/recipes/{id}' to a regex with a numeric named group. */
function routeRegex(string $pattern): string {
    $parts = preg_split('/(\{[a-z_]+\})/', $pattern, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
    $regex = '';
    foreach ($parts as $part) {
        if (preg_match('/^\{([a-z_]+)\}$/', $part, $m)) {
            $regex .= '(?P<' . $m[1] . '>\d+)';
        } else {
            $regex .= preg_quote($part, '#');
        }
    }
    return '#^' . $regex . '$#';
}

$matched = null;
foreach ($routes as $route) {
    if ($route[0] !== $method) continue;
    if (preg_match(routeRegex($route[1]), $path, $m)) {
        $params = [];
        foreach ($m as $key => $value) {
            if (is_string($key)) $params[$key] = (int)$value;
        }
        $matched = [$route, $params];
        break;
    }
}

if ($matched === null) {
    http_response_code(404);
    exit('404 — Not found.');
}

[$route, $params] = $matched;

/* CSRF applies to every state-changing request, including AJAX if added later. */
Csrf::requireValid();

if ($route[4] && !Auth::check()) {
    Flash::set('error', 'Please log in to continue.');
    header('Location: ' . BASE . '/login', true, 303);
    exit;
}
if ($route[5] !== null && Auth::role() !== $route[5]) {
    http_response_code(403);
    exit('403 — Access denied.');
}

(new $route[2]())->{$route[3]}($params);
