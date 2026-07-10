<?php

use Core\Router;

use Modules\Site\Controllers\{SiteController};

$route = new Router();


$route->get("/", [SiteController::class, "index"]);

// $route->get("/user/sign-in", [AuthController::class, "signIn"]);
// $route->get("/user/sign-up", [AuthController::class, "signUp"]);