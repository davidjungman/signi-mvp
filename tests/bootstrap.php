<?php declare(strict_types = 1);

use Doctrine\Deprecations\Deprecation;
use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__) . '/vendor/autoload.php';
Deprecation::ignoreDeprecations(
    'https://github.com/doctrine/orm/pull/11211',
);

if (! defined('PROJECT_DIR')) {
    define('PROJECT_DIR', __DIR__ . '/../project');
}

if (method_exists(Dotenv::class, 'bootEnv')) {
    (new Dotenv())->bootEnv(dirname(__DIR__) . '/.env');
}

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}
