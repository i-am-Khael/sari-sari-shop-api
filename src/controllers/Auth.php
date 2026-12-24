<?php

  declare(strict_types=1);

  namespace Controllers;

  use Cores\Constants as TXT;
  use Cores\Helper;
  use Models\Users;


  class Auth
  {

    private Users $user;


    public function __construct()
    {
      $this->user = new Users();
    }


    public function register(): string
    {

      $errors = [];
      $username = Helper::sanitize($_POST['username'] ?? '');
      $password = Helper::sanitize($_POST['password'] ?? '');

      if (!Helper::isValidUsername($username)) $errors['username'] = 'Invalid username.';
      if (!Helper::isValidUsername($password)) $errors['password'] = 'Invalid password.';

      if ( !empty($errors) ) {
        return Helper::response([ 'status' => 400, 'errors' => $errors ], 400);
      }

      $result = $this->user->readByUsername($username);

      if ( $result === 'error' ) {
        return Helper::response([
          'status' => 500,
          'errors' => [
            'registration_failed' => TXT::FAILED_REGISTRATION,
            'server' => 'An internal server error occurred.'
          ]
        ], 500);
      }

      if ( count($result) > 0 ) {
        return Helper::response([ 'status' => 400, 'errors' => [ 'username' => TXT::USERNAME_ALREADY_TAKEN ] ], 400);
      }

      return Helper::response([ 'status' => 200, 'success' => [ 'registration_success' => TXT::SUCCESS_REGISTRATION ] ]);

    }


  }
