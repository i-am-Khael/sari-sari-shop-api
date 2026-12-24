<?php

  declare(strict_types=1);

  namespace Middlewares;

  use Cores\Constants as TXT;
  use Cores\Helper;
  use Cores\Token;

  class CsrfToken
  {


    public function verifyCSRF(): string
    {

      $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

      if ( !Token::verifyCSRF($token) ) {
        return Helper::response([ 'status' => 400, 'errors' => [ 'csrf' => TXT::INVALID_CSRF ] ]);
      }

    }


  }
