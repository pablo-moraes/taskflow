<?php

use Core\Router;

use Modules\Site\Controllers\SiteController;
use Modules\Auth\Controllers\AuthController;

$route = new Router();


$route->get("/", [SiteController::class, "index"]);

$route->get("/user/sign-in", [AuthController::class, "signIn"]);
$route->get("/user/sign-up", [AuthController::class, "signUp"]);

$route->post('user/authenticate', [AuthController::class, 'authenticate']);
$route->post('user/register', [AuthController::class, 'register']);