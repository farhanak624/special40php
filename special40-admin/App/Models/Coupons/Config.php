<?php

namespace App\Models\Coupons;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'expired' => 0,
        'suspended' => -1,
        'deleted' => -2
    ];

    public static array $statusReasons = [
        "active" => [],
        "expired" => [],
        "suspended" => ["overused", "invalid"],
        "deleted" => ["expired", "invalid", "overused", "not-allowed"]
    ];


    public static array $statusGroups = [


    ];

    public static array $statusColorCodes = [
        'active' => 'green',
        'suspended' => 'red',
        'expired' => 'brown',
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
        'start_date' => [
            'type' => 'date'
        ],
        'expiry_date' => [
            'type' => 'date'
        ]
    ];

    public static array $searchFields = [
        'code' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'coupons';
    public static string $sectionName = 'coupons';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "code" => "string",
        "discount_type" => "string",
        "discount" => "string",
        "minimum_purchase_amount" => "string",
        "expiry_date" => "string",
        "start_date" => "string"
    ];

    public static array $updateFields = [
        "code" => "string",
        "discount_type" => "string",
        "discount" => "string",
        "minimum_purchase_amount" => "string",
        "expiry_date" => "string",
        "start_date" => "string"
    ];

    public static array $exportMap = [

    ];

}
