<?php

namespace App\Models\TestResults;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'submitted'=>1,
        'checked'=>2,
        'passed'=>3,
        'failed'=>0,
        'suspended'=>-1,
        'deleted'=>-2
    ];

    public static array $statusReasons = [
        "suspended" => [],
        "deleted" => [],
        "submitted" => [],
        "checked" => [],
        "passed" => [],
        "failed" => []
    ];

 
    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'suspended' => 'red',
        'deleted' => 'black',
        'submitted' => 'blue',
        'checked' => 'green',
        'passed' => 'green',
        'failed' => 'red'
    ];


    public static string $defaultStatus = 'submitted';
    public static string $defaultViewStatus = 'submitted';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ]
    ];

    public static array $searchFields = [
        'title' => [
            'type' => 'default',
            'like' => true
        ],
        'name' => [
            'type' => 'default',
            'like' => true
        ],
        'email' => [
            'type' => 'default',
            'like' => true
        ],
        'contact_number' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'test_results';
    public static string $sectionName = 'test_results';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "title" => "string",
        "test" => "array",
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "candidate" => "string",
        "test_id" => "string",
        "result_data" => "array",
        "pass_mark" => "float",
        "total_mark_scored" => "float",

    ];

    public static array $updateFields = [
        "title" => "string",
        "test" => "array",
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "candidate" => "string",
        "test_id" => "string",
        "result_data" => "array",
        "pass_mark" => "float",
        "total_mark_scored" => "float",
    ];

    public static array $exportMap = [

    ];

}
