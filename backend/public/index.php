<?php

declare(strict_types=1);

use OAsys\Migrator\Http\Router;
use OAsys\Migrator\Infrastructure\ModelRepository;
use OAsys\Migrator\Infrastructure\SpreadsheetService;
use OAsys\Migrator\Infrastructure\UploadSessionStore;

require dirname(__DIR__) . '/vendor/autoload.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$router = new Router(
    new ModelRepository(),
    new SpreadsheetService(),
    new UploadSessionStore(),
);

$router->dispatch($method, $path);
