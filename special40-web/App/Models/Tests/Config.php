<?php

namespace App\Models\Tests;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active'=>1,
        'suspended'=>0,
        'deleted'=>-1
    ];

    public static array $statusReasons = [
        "active" => [],
        "suspended" => [],
        "deleted" => []
    ];

 
    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'active' => 'green',
        'suspended' => 'red',
        'deleted' => 'black'
    ];


    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ]
    ];

    public static array $searchFields = [
        'title' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'tests';
    public static string $sectionName = 'tests';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "title" => "string",
        "test" => "array",
        "total_mark" => "string",
        "pass_mark" => "string",

    ];

    public static array $updateFields = [
        "title" => "string",
        "test" => "array", 
        "total_mark" => "string",
        "pass_mark" => "string",
    ];

    public static array $exportMap = [

    ];

}
