<?php

namespace App\Models\Batch;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
       'active'=>1,
        'completed'=>2,
        'filled'=>3,
        'suspended'=>0,
        'deleted'=>-1
    ];

    public static array $statusReasons = [
        "active" => [],
        "completed" => [],
        "filled" => [],
        "suspended" => [],
        "deleted" => []
    ];


    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'active' => 'green',
        'completed' => 'blue',
        'filled' => 'orange',
        'suspended' => 'red',
        'deleted' => 'black'
    ];


    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'start_date' => [
            'type' => 'date'
        ],
        'end_date' => [
            'type' => 'date'
        ]
    ];

    public static array $searchFields = [
        'batch_name' => [
            'type' => 'default',
            'like' => true
        ], 'id' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'batch';
    public static string $sectionName = 'batch';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "batch_name" => "string",
        "id" => "string",
        "start_date" => "string",
        "end_date" => "string",
        "payment_schedule" => "array",
        "course" => "string",
        "zoom_link" => "string",
        "start_time" => "string",
        "end_time" => "string",
        "course_schedule" => "array",
        "course_id" => "string",
        "installment_option_available" => "string",
        "course_template" => "string"
     ];

    public static array $updateFields = [
        "batch_name" => "string",
        "id" => "string",
        "start_date" => "string",
        "end_date" => "string",
        "payment_schedule" => "array",
        "course" => "string",
        "zoom_link" => "string",
        "start_time" => "string",
        "end_time" => "string",
        "course_schedule" => "array",
        "course_id" => "string",
        "installment_option_available" => "string"
    ];

    public static array $exportMap = [

    ];

}
