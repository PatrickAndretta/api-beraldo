<?php

namespace Garrafa\Pet\Core;
use Garrafa\Pet\Controller\Controller;

class Route
{
    protected array $route;

    public function getMethod()
    {
        return $_SERVER['REQUEST_METHOD'];
    }
    public function getRoute()
    {
        return $_SERVER['REQUEST_URI'] ?? "/";
    }
    public function get(string $route, $callback){
        $this->route["GET"][$route] = $callback;
    }
    public function post(string $route, $callback){
        $this->route["POST"][$route] = $callback;
    }
    public function resolve()
    {
        $method = $this->getMethod();
        $route = $this->getRoute();
        $callback = $this->route[$method][$route] ?? false;
        if(!$callback){
            return "Rota Não existe";
        }
        if(is_string($callback)){
            return $callback;
        }
        if(is_array($callback)){           
            $controllerClass = new $callback[0];
            $callback[0] = $controllerClass;
            $controllerClass->action = $callback[1];
        }
        return call_user_func($callback);
    }
}