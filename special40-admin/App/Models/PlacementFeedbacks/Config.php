<?php

namespace App\Models\PlacementFeedbacks;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'suspended' => 0,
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
        'suspended' => 'brown',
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
        ]
    ];

    public static array $searchFields = [
        'batch_id' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'placement-feedbacks';
    public static string $sectionName = 'placement-feedbacks';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "name" => "string",
        "contact_number" => "string",
        "batch_id" => "string",
        "special40_hr_interaction" => "string",
        "special40_suggestions" => "string",
        "special40_placement_assistance" => "string"
    ];

    public static array $updateFields = [
        "name" => "string",
        "contact_number" => "string",
        "batch_id" => "string",
        "special40_hr_interaction" => "string",
        "special40_suggestions" => "string",
        "special40_placement_assistance" => "string"
    ];

    public static array $exportMap = [

     ];

}
