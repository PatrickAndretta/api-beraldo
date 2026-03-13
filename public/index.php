<?php

use Garrafa\Pet\Controller\LoginController;
use Garrafa\Pet\Controller\MainController;
use Garrafa\Pet\Core\Route;
require_once __DIR__ . "/../vendor/autoload.php";
$route = require_once __DIR__ . '/../config/route.php';

echo "<pre>";
$route = new Route();
$route->get("/",[MainController::class, "foundMain"]);
$route->get("/login",[LoginController::class, "theLogin"]);
$route->get("/logout",[MainController::class, "index"]);
$route->post("/home",[MainController::class, "index"]);
$route->get("/lego",function(){return "oir sou o lego";});
echo $route->resolve();
echo "</pre>"; 
