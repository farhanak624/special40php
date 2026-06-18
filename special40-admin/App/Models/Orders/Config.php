<?php

namespace App\Models\Orders;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'payment-started' => 1,
        'payment-completed' => 2,
        'active' => 3,
        'completed' => 4,
        'backout-refunded' => -4,
        'blocked-due-to-non-payment' => 0,
        'suspended' => -1,
        'deleted' => -2,
        'payment-failed' => -3,
    ];

    public static array $statusReasons = [
        "active" => [],
        "suspended" => [],
        "deleted" => [],
        "payment-started" => [],
        "payment-completed" => [],
        "payment-failed" => [],
        "blocked-due-to-non-payment" => [],
        "backout-refunded" => []
    ];



    public static array $statusColorCodes = [
        'active' => 'green',
        'completed' => 'lime',
        'suspended' => 'brown',
        'deleted' => 'black',
        'payment-started' => 'purple',
        'payment-completed' => 'blue',
        'payment-failed' => 'red',
        "blocked-due-to-non-payment" => 'red',
        "backout-refunded" => 'brown'
    ];


    public static array $statusGroups = [
        'started' => [
            'started',
            'payment-started',
            'payment-completed'
        ],
        'active' => [
            'active'
        ],
        'finished' => [
            'finished'
        ],
        'suspended' => [
            'suspended'
        ],
        'deleted' => [
            'deleted'
        ]
    ];






    public static string $defaultStatus = 'payment-started';
    public static string $defaultViewStatus = 'blocked-due-to-non-payment';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'created_at' => [
            'type' => 'date'
        ],
        'batch' => [
            'type' => 'default'
        ],
        'course' => [
            'type' => 'default'
        ]
    ];

    public static array $searchFields = [
        'id' => [
            'type' => 'default',
            'like' => false
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'purchased_courses';
    public static string $sectionName = 'purchased_courses';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [

    ];

    public static array $updateFields = [

    ];

    public static array $exportMap = [

    ];

}
