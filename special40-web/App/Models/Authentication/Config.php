<?php

namespace App\Models\Authentication;

use App\Models\Customers\View as CustomerView;

class Config extends \Library\Authentication\Config
{
    public static array $availableLoginFields = [
        'email'
    ];
    public static string $jwtSecret = "MIICITANBgkqhg45gt4w5tgwbvATT7098njdm2NLL9734dsnf0pwe9fRCTEeoYM93e33NVgjjtX0xoJtX1M1WsJVIuS95Debm8";
    public static bool $logAuthentication = false;
    public static int $userTokenExpiryInDays = 2;
    public static string $passWordLength = '8';
    public static array $availableUserTypes = [
        'student'
    ];
    public static array $jwtTokenCookieNames = [
        'student' => 'f346nbrgsdergsdv34fg'
    ];

    public static function getUserDetailsModel($userType = 'student'): \Library\Base\MongoDB\View
    {
        $modelArray = [
            'student' => (new \App\Models\Students\View())
        ];
        return $modelArray[$userType];
    }

    public static function getJWTTokenCookieName($userType = 'student'): string
    {
        return Config::$jwtTokenCookieNames[$userType];
    }
    public static array $status = [
        'suspended' => 0,
        'deleted' => -1,
        'non-registered' => 1,
        'active' => 2,
    ];
    public static array $statusColorCodes = [
        'active' => '#24b163',
        'non-registered' => '#ee660d',
        'suspended' => '#ff660d',
        'deleted' => '#e63535',
    ];


    public static array $passwordStrength = [
        'lowercase' => true,
        'uppercase' => true,
        'number' => true,
        'special' => true,
    ];



    public static string $defaultStatus = 'non-registered';
    public static string $defaultViewStatus = 'non-registered';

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
        "password" => "string",
        "user_type" => "string",
        "status" => "string",
        'otp' => 'string',
        'name' => 'string',
        'contact_number' => 'string',
    ];

    public static array $updateFields = [
        "mobile" => "string",
        "email" => "string",
        "password" => "string",
        "user_type" => "string",
        "status" => "string",
        'otp' => 'string',
        'name' => 'string',
        'contact_number' => 'string',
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



}
