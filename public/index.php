<?php


use Core\Database\Connection;

require "../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../");

$dotenv->load();

var_dump(Connection::getInstance());