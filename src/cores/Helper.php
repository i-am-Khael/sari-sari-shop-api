<?php

  declare(strict_types=1);

  namespace Cores;

  use DateTime;
  use DateTimeZone;

  class Helper
  {


    public static function logExceptionError(\Throwable $e, string $context = ''): string
    {

      $message = sprintf(
        "{$context}: %s in %s:%d",
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
      );

      error_log($message);

      return 'error';

    }


    public static function response(array $data, int $status = 200): string
    {
      header("Content-Type: application/json");
      http_response_code($status);
      return json_encode($data);
    }


    public static function sanitize(string|int|float $input): string
    {
      $input = (string) $input;
      $input = stripcslashes($input);
      $input = trim($input);
      return strip_tags($input);
    }


    public static function isValidUsername(string $input): bool
    {
      $input = self::sanitize($input);
      return preg_match('/^[a-zA-Z0-9]{3,20}$/', $input) === 1;
    }


    public static function isValidPassword(string $input): bool
    {
      $input = strlen(self::sanitize($input));
      return $input >= 8 && $input <= 255;
    }


    public static function isValidEmail(string $input): bool
    {
      $input = self::sanitize($input);
      return filter_var($input, FILTER_VALIDATE_EMAIL) !== false;
    }


    public static function isValidText(string $input, int $min = 1, int $max = 100): bool
    {

      $input = self::sanitize($input);
      $lenght = mb_strlen($input, 'UTF-8');

      if ( $lenght < $min || $lenght > $max ) return false;

      return preg_match("/^[\\p{L}\\p{M}]+(?:[ '\\x{2019}-][\\p{L}\\p{M}]+)*$/u", $input) === 1;

    }


    public static function isValidInteger(string|int $input, ?int $min, ?int $max,): bool
    {

      $input = (int) self::sanitize($input);
      $input = filter_var($input, FILTER_VALIDATE_INT);

      if ($input === false) return false;

      if ($min !== null && input < $min) return false;

      if ($max !== null && $input > $max) return false;

      return true;

    }


    public static function isValidMoney(string|float $input): bool
    {
      $input = (float) self::sanitize($input);
      return filter_var($input, FILTER_VALIDATE_FLOAT) !== false;
    }


    public static function formatDate(string $date, string $timezone): string
    {
      $newDate = new DateTime($date, new DateTimeZone("UTC"));
      $newDate->setTimezone(new DateTimeZone($timezone));
      return $newDate->format("Y-m-d H:i:s");
    }


  }
