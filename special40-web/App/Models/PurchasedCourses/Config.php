<?php

namespace App\Models\PurchasedCourses;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'payment-started' => 1,
        'payment-completed' => 2,
        'active' => 3,
        'completed' => 4,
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
    ];

    public static array $statusGroups = [
        'active-course' => [
            'active',
            'blocked-due-to-non-payment'
        ],
    ];


    public static array $statusColorCodes = [
        'active' => 'green',
        'suspended' => 'brown',
        'deleted' => 'black',
        'payment-started' => 'purple',
        'payment-completed' => 'blue',
        'payment-failed' => 'red',
        "blocked-due-to-non-payment" => 'red',
    ];


    public static string $defaultStatus = 'payment-started';
    public static string $defaultViewStatus = 'active';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'created_at' => [
            'type' => 'date'
        ]
    ];

    public static array $searchFields = [
        'course_name' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'purchased_courses';
    public static string $sectionName = 'purchased_courses';

    public static array $createFields = [
    ];

    public static array $updateFields = [
    ];

    public static array $exportMap = [
    ];
    public static array $importFields = [
    ];

}
