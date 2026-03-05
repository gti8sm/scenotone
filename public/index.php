<?php

declare(strict_types=1);

use App\Core\App;
use App\Core\Router;

session_start();

$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require $composerAutoload;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $relativePath = str_replace('\\', '/', $relative);
    $file = dirname(__DIR__) . '/app/' . $relativePath . '.php';

    if (is_file($file)) {
        require $file;
    }
});

$config = require dirname(__DIR__) . '/config/config.php';
$localConfigFile = dirname(__DIR__) . '/config/config.local.php';
if (is_file($localConfigFile)) {
    $localConfig = require $localConfigFile;
    if (is_array($localConfig)) {
        $config = array_replace_recursive($config, $localConfig);
    }
}

$scriptName = (string)($_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}

App::setConfig($config);
App::setBaseUrl($baseUrl);

$isInstalled = is_file(dirname(__DIR__) . '/storage/installed.lock') || is_file($localConfigFile);
$requestPath = (string)(parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
if ($baseUrl !== '' && str_starts_with($requestPath, $baseUrl . '/')) {
    $requestPath = substr($requestPath, strlen($baseUrl));
}
if ($requestPath === '') {
    $requestPath = '/';
}

$router = new Router();
$router->get('/', [App\Controllers\HomeController::class, 'index']);
$router->get('/login', [App\Controllers\AuthController::class, 'loginForm']);
$router->post('/login', [App\Controllers\AuthController::class, 'login']);
$router->get('/logout', [App\Controllers\AuthController::class, 'logout']);

$router->get('/admin/settings', [App\Controllers\AdminSettingsController::class, 'index']);
$router->post('/admin/settings', [App\Controllers\AdminSettingsController::class, 'save']);

$router->get('/plays', [App\Controllers\PlayController::class, 'index']);
$router->get('/plays/upload', [App\Controllers\PlayController::class, 'uploadForm']);
$router->post('/plays/upload', [App\Controllers\PlayController::class, 'upload']);

$router->get('/training/select', [App\Controllers\TrainingController::class, 'select']);
$router->get('/training/play', [App\Controllers\TrainingController::class, 'play']);

$router->get('/prompter/select', [App\Controllers\PrompterController::class, 'select']);
$router->get('/prompter/play', [App\Controllers\PrompterController::class, 'play']);

$router->get('/audio/polly', [App\Controllers\AudioController::class, 'polly']);

$router->get('/install', [App\Controllers\InstallController::class, 'index']);
$router->post('/install', [App\Controllers\InstallController::class, 'run']);
$router->get('/migrate', [App\Controllers\MigrationController::class, 'run']);

if (!$isInstalled && $requestPath !== '/install') {
    header('Location: ' . App::baseUrl('/install'));
    return;
}

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $requestPath);
