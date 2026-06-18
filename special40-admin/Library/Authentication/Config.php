<?php

namespace Library\Authentication;

class Config extends \Library\Base\MongoDB\Config
{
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
    public static string $passWordLength = '8';

    public static array $passwordStrength = [
        'lowercase' => true,
        'uppercase' => true,
        'number' => true,
        'special' => true,
    ];
    public static int $userTokenExpiryInDays = 1;
    public static array $availableUserTypes = [];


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

}
