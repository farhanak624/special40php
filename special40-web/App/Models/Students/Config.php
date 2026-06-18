<?php

namespace App\Models\Students;

class Config extends \Library\Base\MongoDB\Config
{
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


    public static string $defaultStatus = 'non-registered';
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

    public static string $collectionName = 'special40_students';
    public static string $sectionName = 'special40_students';


    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "email" => "string",
        "name" => "string",
        "contact_number" => "string",
        "auth_id" => "string",
    ];

    public static array $updateFields = [
        "name" => "string",
        "contact_number" => "string",
        "auth_id" => "string",
        "certificate_details" => "array"
    ];

    public static array $exportMap = [

    ];

}
