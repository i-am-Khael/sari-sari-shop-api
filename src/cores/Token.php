<?php

  declare(strict_types=1);

  namespace Cores;

  class Token
  {

    private const JWT_ALG = "HS256";
    private const JWT_TTL = "86400";


    public static function generateCSRF(): string
    {
      $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
      return $_SESSION["csrf_token"];
    }


    public static function generateJWT(int $userID, array $otherData = []): string
    {

      $config = parse_ini_file(__DIR__ . "/../../config.ini");
      $secret = $config["JWT_SECRET"];

      $issuedAt = time();

      $header = [
        "alg" => self::JWT_ALG,
        "typ" => "JWT",
      ];

      $payload = array_merge(
        [
          "sub" => $userID,
          "iat" => $issuedAt,
          "exp" => self::JWT_TTL,
        ],
        $otherData,
      );

      $encodedHeader = self::base64UrlEncode(json_encode($header));
      $encodedPayload = self::base64UrlEncode(json_encode($payload));

      $signature = hash_hmac(
        "sha256",
        $encodedHeader . "." . $encodedPayload,
        $secret,
        true,
      );

      $encodedSignature = self::base64UrlEncode($signature);

      return $encodedHeader . "." . $encodedPayload . "." . $encodedSignature;

    }


    public static function verifyCSRF(string $csrf): bool
    {
      return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $csrf);
    }


    public static function verifyJWT(string $token): bool
    {

      $config = parse_ini_file(__DIR__ . "/../../config.ini");
      $secret = $config["JWT_SECRET"];

      $parts = explode(".", $token);
      if (count($parts) !== 3) return false;

      [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

      $header = json_decode(self::base64UrlDecode($encodedHeader, true));
      if (!is_array($header) ||($header["alg"] ?? "") !== "HS256" || ($header["typ"] ?? "") !== "JWT") return false;

      $expectedSignature = self::base64UrlDecode(
        hash_hmac(
          "sha256",
          $encodedHeader . "." . $encodedPayload,
          $secret,
          true,
        ),
      );
      if (!hash_equals($expectedSignature, $encodedSignature)) return false;

      $payload = json_decode(self::base64UrlDecode($encodedPayload, true));
      if (!is_array($payload)) return false;

      if (($payload["exp"] ?? 0) < time()) return false;

      return is_array($payload);

    }


    public static function base64UrlEncode(string $data): string
    {
      return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
    }


    public static function base64UrlDecode(string $data): string|false
    {
      return base64_decode(strtr($data, "-", "+/"));
    }


  }
