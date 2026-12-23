<?php

  declare(strict_types=1);

  namespace Cores;


  class Bootstrap
  {


    public function setAllowedOrigins(array $allowedOrigins): void
    {

      $origin = $_SERVER['HTTP_ORIGIN'] ?? null;

      header('Vary: Origin', false);

      if ( $origin === null || !in_array($origin, $allowedOrigins, true) ) return;

      header("Access-Control-Allow-Origin: {$origin}");
      header("Access-Control-Allow-Credentials: true");
      header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
      header("Access-Control-Allow-Headers: Content-Type, X-CSRF-Token, Authorization");

    }


    public function setSession(): void
    {

      session_set_cookie_params([
        "lifetime" => 86400, // set 86400 for 24 hours
        "path" => "/",
        "secure" => true,
        "httponly" => true,
        "samesite" => "Strict",
      ]);

      ini_set('session.use_strict_mode', '1');
      ini_set('session.use_only_cookies', '1');
      session_name("SSS_SESS_ID");
      session_start();

    }


  }
