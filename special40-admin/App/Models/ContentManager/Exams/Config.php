<?php

namespace App\Models\ContentManager\Exams;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'suspended' => 0,
        'deleted' => -1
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
        ],
        'created_at' => [
            'type' => 'date'
        ],
        'course' => [
            'type' => 'default'
        ]
    ];

    public static array $searchFields = [
        'course' => [
            'type' => 'default',
            'like' => true
        ], 'module' => [
            'type' => 'default',
            'like' => true
        ], 'unit' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'course_exams';
    public static string $sectionName = 'course_exams';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "course" => "string",
        "module" => "string",
        "unit" => "string",
        "exam" => "array"
    ];

    public static array $updateFields = [
        "course" => "string",
        "module" => "string",
        "unit" => "string",
        "exam" => "array"
    ];

    public static array $exportMap = [

    ];

}
