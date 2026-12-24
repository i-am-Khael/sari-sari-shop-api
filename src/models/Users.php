<?php

  declare(strict_types=1);

  namespace Models;

  use Cores\Helper;


  class Users
  {


    public function create(array $params): int | string
    {
      try {

        $conn = Database::connect();
        $query = "INSERT INTO users() VALUES()";
        $stmt = $conn->prepare($query);
        $stmt->execute($params);

        return $conn->lastInsertId();

      } catch (\Throwable $e) {
        Helper::logExceptionError($e, 'Users::create');
        return 'error';
      }
    }


    public function readByUsername(string $username): array | string
    {
      try {

        $conn = Database::connect();
        $query = "SELECT id, role, username, password FROM users WHERE username = :username AND isActive = 1";
        $stmt = $conn->prepare($query);
        $stmt->execute([ ':username' => $username ]);

        return $stmt->fetch() ?: [];

      } catch (\Throwable $e) {
        Helper::logExceptionError($e, 'Users::readByUsername');
        return 'error';
      }
    }


  }
