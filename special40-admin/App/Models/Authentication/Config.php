<?php

namespace App\Models\Authentication;

use App\Models\Users\View as UserView;

class Config extends \Library\Authentication\Config
{
    public static array $availableLoginFields = [
        'email'
    ];
    public static string $jwtSecret = "MIICITANBgkqhg45gt4w5tgwbvA@MIICCQKCAgB0XKsn@iRCTEeoYM93e33NVgjjtX0xoJtX1M1WsJVIuS95Debm8";
    public static bool $logAuthentication = false;
    public static int $userTokenExpiryInDays = 2;
    public static string $passWordLength = '8';
    public static array $availableUserTypes = [
        'user'
    ];
    public static array $jwtTokenCookieNames = [
        'user' => 'dfgsdgsdfg'
    ];
    public static array $status = [
        'suspended' => 0,
        'deleted' => -1,
        'active' => 1,
    ];
    public static array $statusColorCodes = [
        'active' => '#24b163',
        'suspended' => '#ff660d',
        'deleted' => '#e63535',
    ];


    public static array $passwordStrength = [
        'lowercase' => true,
        'uppercase' => true,
        'number' => true,
        'special' => true,
    ];



    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';

    public static array $filterFields = [
    ];

    public static array $searchFields = [
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'authentication';
    public static string $sectionName = 'authentication';

    public static string $authLogCollectionName = 'auth_log';


    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "mobile" => "string",
        "email" => "string",
        "social_media_id" => "string",
        "social_media_platform" => "string",
        "password" => "string",
        "user_type" => "string",
        "status" => "string",
        "user_id" => "string",
        'otp' => 'string',
    ];

    public static array $updateFields = [
        "mobile" => "string",
        "email" => "string",
        "social_media_id" => "string",
        "social_media_platform" => "string",
        "password" => "string",
        "user_type" => "string",
        "status" => "string",
        "user_id" => "string",
        'otp' => 'string',
    ];

    public static array $exportMap = [

    ];

    public static function getSMSData(): array
    {
        return [
            /* 'class' => new Base(),
             'login_otp_message' => 'Your OTP is {otp}.',
             'register_otp_message' => 'Your OTP is {otp}.',
             'reset_password_otp_message' => 'Your OTP is {otp}.',*/
        ];
    }

    public static function getUserDetailsModel($user = 'user'): UserView
    {
        $modelArray = [
            'user' => (new UserView())
        ];
        return $modelArray[$user];
    }

    public static function getJWTTokenCookieName($user = 'user'): string
    {
        return Config::$jwtTokenCookieNames[$user];
    }

}
