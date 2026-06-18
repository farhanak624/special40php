<?php

namespace App\Models\OfflineStudents;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'course-completed' => 2,
        'suspended' => 0,
        'deleted'=>-1
    ];

    public static array $statusReasons = [
        "active" => [],
        "course-completed" => [],
        "suspended" => [],
        "deleted" => []
    ];


    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'active' => 'green',
        'course-completed' => 'pink',
        'suspended' => 'red',
        'deleted' => 'black'
    ];


    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'created_at' => [
            'type' => 'date'
        ],
        'batch_id' => [
            'type' => 'default'
        ],
        'course' => [
            'type' => 'default'
        ]
    ];

    public static array $searchFields = [
        'name' => [
            'type' => 'default',
            'like' => true
        ], 'email' => [
            'type' => 'default',
            'like' => true
        ], 'contact_number' => [
            'type' => 'default',
            'like' => false
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'students';
    public static string $sectionName = 'students';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "name" => "string",
        "contact_number" => "string",
        "email" => "string",
    ];

    public static array $updateFields = [
        "name" => "string",
        "contact_number" => "string",
        "email" => "string",
        "auth_id" => "string",
        "certificate_details" => "array"
    ];

    public static array $exportMap = [
    ];

}
