<?php

use Core\Router;

define("BASE_PATH", dirname(__DIR__) . "/src");

require "../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../");
$dotenv->load();

require "../src/routes/web.php";

Router::dispatch(
    parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH)
);