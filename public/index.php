<?php declare(strict_types = 1);

use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\ErrorHandler\Debug;
use Symfony\Component\HttpFoundation\Request;
use App\Infrastructure\Symfony\Kernel;

require __DIR__ . '/../config/bootstrap.php';

if (! defined("PROJECT_DIR")) {
    define('PROJECT_DIR', __DIR__ . '/../project');
}

(new Dotenv())->bootEnv(dirname(__DIR__) . '/.env');

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
    Debug::enable();
}

$request = Request::createFromGlobals();
$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);

$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
