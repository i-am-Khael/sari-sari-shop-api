<?php

  declare(strict_types=1);

  namespace Cores;


  class Router
  {

    private array $routes = [];


    public function register(string $requestMethod, string $route, array $action): self
    {
      $this->routes[$requestMethod][$route] = $action;
      return $this;
    }


    public function get(string $route, array $action): self
    {
      return $this->register("GET", $route, $action);
    }


    public function post(string $route, array $action): self
    {
      return $this->register("POST", $route, $action);
    }


    public function patch(string $route, array $action): self
    {
      return $this->register("PATCH", $route, $action);
    }


    public function put(string $route, array $action): self
    {
      return $this->register("PUT", $route, $action);
    }


    public function delete(string $route, array $action): self
    {
      return $this->register("DELETE", $route, $action);
    }


    public function resolve(string $requestMethod, string $route): void
    {

      $route = explode("?", $route)[0];
      $controller = $this->routes[$requestMethod][$route] ?? null;

      $file = __DIR__ . "/../../views/" . "_404.php";

      if (!$controller) {
        http_response_code(404);
        include_once $file;
        die();
        return;
      }

      [$class, $method] = $controller;

      if (class_exists($class) && method_exists($class, $method)) {
        echo call_user_func_array([new $class(), $method], []);
      }

    }


  }
