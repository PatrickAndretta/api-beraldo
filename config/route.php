<?php

use Garrafa\Pet\Controller\{
    MainController,
    LoginController
};

    return [
        "GET|/" => MainController::class,
        "GET|/login" => LoginController::class,
        "GET|/logout" => "rota logout",
        "GET|/lego" => "rota lego",
    ];