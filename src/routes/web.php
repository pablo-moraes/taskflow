<?php

use Core\Router;

use Modules\Site\Controllers\{SiteController};

$route = new Router();


$route->get("/", [SiteController::class => "index"]);