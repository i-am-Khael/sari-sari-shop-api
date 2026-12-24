<?php

  declare(strict_types=1);

  namespace Models;

  class Database
  {

    private static ?\PDO $connection = null;


    public static function connect(): \PDO
    {

      $config = parse_ini_file(__DIR__ . '/../../config.ini');

      if (self::$connection !== null) return self::$connection;

      $host = $config['HOST'] ?: '127.0.0.1';
      $port = $config['PORT'] ?: '3306';
      $db = $config['DBNAME'] ?: '';
      $user = $config['DBUSER'] ?: '';
      $pass = $config['DBPASS'] ?: '';
      $charset = $config['CHARSET'] ?: 'utf8mb4';

      if ( $db === '' || $user === '' ) throw new \RuntimeException('Database is not properly configured.');

      $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

      $options = [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES => false
      ];

      self::$connection = new \PDO($dsn, $user, $pass, $options);

      return self::$connection;

    }

  }
