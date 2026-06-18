<?php

namespace App\Models\Settings\Departments;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'suspended' => 0,
        'deleted' => -1,

    ];
    public static array $statusColorCodes = [
        'active' => 'green',
        'suspended' => 'brown',
        'deleted' => 'red'
    ];
    public static array $createFields = [
        'department' => 'string',
        'privileges' => 'array',
        'designation' => 'string',
    ];
    public static array $updateFields = [
        'department' => 'string',
        'privileges' => 'array',
        'id' => 'string',
        'designation' => 'string',
    ];
    public static string $collectionName = 'departments';

    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';
    public static string $sectionName = 'categories';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'created_at' => [
            'type' => 'date'
        ],
        'manager' => [
            'type' => 'default'
        ],
        'type' => [
            'type' => 'default'
        ],
    ];

    public static array $searchFields = [
        'name' => [
            'type' => 'default',
            'like' => true
        ], 'email' => [
            'type' => 'default',
            'like' => true
        ], 'mobile' => [
            'type' => 'default',
            'like' => false
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';



    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }



    public static array $exportMap = [

    ];


}