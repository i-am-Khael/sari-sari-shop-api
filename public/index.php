<?php

  spl_autoload_register(function ($class) {
    require_once dirname(__DIR__) . "/src/" . lcfirst(str_replace("\\", "/", $class)) . ".php";
  });

  use Cores\Bootstrap;
  use Cores\Router;

  $bs = new Bootstrap();
  $router = new Router();

  $bs->setAllowedOrigins([]);
  $bs->setSession();

  $router
    ->get("/", [Controllers\Home::class, 'home']);

  $router->resolve($_SERVER["REQUEST_METHOD"], $_SERVER["REQUEST_URI"]);
