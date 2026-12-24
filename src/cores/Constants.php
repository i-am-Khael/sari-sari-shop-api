<?php

  declare(strict_types=1);

  namespace Cores;


  class Constants
  {

    public const INVALID_CSRF = 'CSRF Token is invalid or expired.';
    public const INVALID_EMAIL = 'Enter a valid email.';
    public const INVALID_USERNAME = 'Username must be between 3 and 20 characters.';
    public const INVALID_PASSWORD = 'Password must be atleast 8 characters.';
    public const EMAIL_ALREADY_TAKEN = 'Email is already registered.';
    public const USERNAME_ALREADY_TAKEN = 'Username is unavailable.';

    public const FAILED_REGISTRATION = 'We couldn`t create your account. Please try again.';
    public const FAILED_LOGIN = 'We couldn`t log you in. Please try again.';

    public const SUCCESS_REGISTRATION = 'Account has been registered successfully!';
    public const SUCCESS_LOGIN = 'Welcome back.';

  }
