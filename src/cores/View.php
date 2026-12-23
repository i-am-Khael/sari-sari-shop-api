<?php

  declare(strict_types=1);

  namespace Cores;


  class View
  {

    protected string $view = "";
    protected array $params = [];


    public function __construct(string $view, array $params = [])
    {
      $this->view = $view;
      $this->params = $params;
    }


    public static function set(string $view, array $params = []): static
    {
      return new static($view, $params);
    }


    public function render(): string
    {

      $file = __DIR__ . "/../../views/" . $this->view . ".php";

      if (!file_exists($file)) die();

      if ($this->params) extract($this->params);

      ob_start();

      include_once $file;

      return (string) ob_get_clean();

    }


    public function __toString(): string
    {
      return $this->render();
    }


  }
