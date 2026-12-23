<?php

  declare(strict_types=1);

  namespace Controllers;

  use Cores\View;

  class Home
  {

    public function home(): View
    {
      return View::set("home");
    }

  }
