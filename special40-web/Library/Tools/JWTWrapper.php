<?php

namespace Library\Tools;

use App\Configs\Authentication;
use App\Models\Authentication\Config;
use App\ResponseCodes;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class JWTWrapper
{
    private static string $algorithm = "HS256";
    
    /**
     * Generate a JWT token with user details and an expiration time.
     *
     * @param array $userDetailsArray Array of user details to include in the token.
     * @return string The generated JWT token.
     */
    public static function generateToken(array $userDetailsArray): string
    {
        $payload = [
            "iat" => time(),
            "exp" => time() + (60 * 60 * 24 * 10), // Token expires in 10 days
        ];

        // Add user details to the token payload
        foreach ($userDetailsArray as $key => $value) {
            $payload[$key] = $value;
        }
        //print_r(Authentication::$jwtSecret);exit();
        return JWT::encode($payload, Config::$jwtSecret, static::$algorithm);
        /*return JWT::encode($token, Authentication::$jwtSecret, static::$algorithm);*/
    }

    /**
     * Retrieve the JWT token from the specified cookie or default cookie.
     *
     * @param string $tokenName The name of the cookie storing the token.
     * @return string|false The token if it exists, otherwise false.
     */
    private static function getToken(string $tokenName = ''): string|bool
    {
        if ($tokenName === '') {
            $tokenName = Config::getJWTTokenCookieName();
        }
        return $_COOKIE[$tokenName] ?? false;
    }

    /**
     * Authorize the user by checking the validity of the token.
     *
     * @param string $tokenName The name of the cookie storing the token.
     * @throws Exception If the token is invalid or not present.
     */
    public static function authorizeUser(string $tokenName = ''): void
    {
        static::getPayload($tokenName);
    }

    /**
     * Check if the user is logged in by verifying the token.
     *
     * @param string $tokenName The name of the cookie storing the token.
     * @return bool True if the user is logged in, otherwise false.
     * @throws Exception
     */
    public static function checkUserLoginStatus(string $tokenName = ''): bool
    {
        return static::getPayload($tokenName,false ) !== false;
    }

    /**
     * Get the payload from the JWT token.
     *
     * @param string $tokenName The name of the cookie storing the token.
     * @param bool $throwException Whether to throw an exception if the token is invalid.
     * @return array|false The decoded payload if the token is valid, otherwise false.
     * @throws Exception If the token is invalid and $throwException is true.
     */
    public static function getPayload(string $tokenName="", bool $throwException = true): array|bool
    {
        $token = static::getToken($tokenName);
        /*print_r(Authentication::$jwtSecret);exit();*/
        if ($token !== false) {
            try {
                return json_decode(json_encode(JWT::decode($token, new Key(Config::$jwtSecret,static::$algorithm))), true);
            } catch (Throwable $e) {
                if ($throwException) {
                    throw new Exception('Invalid token', ResponseCodes::$notAuthenticated['code'],$e);
                } else {
                    return false;
                }
            }
        } else {
            if ($throwException) {
                throw new Exception('Token not found', ResponseCodes::$notAuthenticated['code']);
            } else {
                return false;
            }
        }
    }

    /**
     * get payload from token
     *
     * @param string $token
     * @return array
     * @throws Exception
     */
    public static function getPayloadFromToken(string $token): array
    {
        if(empty($token)){
            throw new Exception('Token not found', ResponseCodes::$notAuthenticated['code']);
        }
        return json_decode(JWT::decode($token, new Key(Config::$jwtSecret,static::$algorithm)), true);
    }

}

