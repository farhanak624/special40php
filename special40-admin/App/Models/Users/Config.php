<?php

namespace App\Models\Users;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'suspended' => 0,
        'deleted' => -1,

    ];
    public static array $statusColorCodes = [
        'active' => 'green',
        'suspended' => 'orange',
        'deleted' => 'red'
    ];
    public static array $createFields = [
        'name' => 'string',
        'email' => 'string-email',
        'address' => 'string',
        'manager' => 'string',
        'contact_number' => 'string',
        'whatsapp' => 'string',
        'department' => 'string',
        'privileges' => 'array',
        'admin' => 'bool',
        'avatar' => 'string',
        'city' => 'string',
        'state' => 'string',
        'country' => 'string',
        'designation' => 'string',
    ];
    public static array $updateFields = [
        'name' => 'string',
        'contact_number' => 'string',
        'whatsapp' => 'string',
        'department' => 'string',
        'privileges' => 'array',
        'admin' => 'bool',
        'address' => 'string',
        'manager' => 'string',
        'id' => 'string',
        'avatar' => 'string',
        'city' => 'string',
        'state' => 'string',
        'country' => 'string',
        'designation' => 'string',
    ];
    public static string $collectionName = 'staff';

    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';
    public static string $sectionName = 'user';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'created_at' => [
            'type' => 'date'
        ],
        'manager' => [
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



    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }



    public static array $exportMap = [

    ];


}