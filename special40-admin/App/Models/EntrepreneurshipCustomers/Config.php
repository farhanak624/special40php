<?php

namespace App\Models\EntrepreneurshipCustomers;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'suspended' => 0,
        'deleted' => -1,
        'non-registered' => 1,
        'active' => 2,
    ];

    public static array $statusReasons = [
        "suspended" => [],
        "deleted" => [],
        "non-registered" => [],
        "active" => [],
    ];


    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'active' => 'green',
        'non-registered' => 'blue',
        'suspended' => 'red',
        'deleted' => 'black'
    ];


    public static string $defaultStatus = 'non-registered';
    public static string $defaultViewStatus = 'non-registered';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'created_at' => [
            'type' => 'date'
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
        ], 'college_name' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'customers';
    public static string $sectionName = 'customers';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "origin" => "array",
        "dob" => "string",
        "gender" => "string",
        "qualification" => "string",
        "location" => "string",
        "city" => "string",
        "course" => "string",
        "message" => "string",
    ];

    public static array $updateFields = [
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "origin" => "array",
        "dob" => "string",
        "gender" => "string",
        "qualification" => "string",
        "location" => "string",
        "city" => "string",
        "course" => "string",
        "message" => "string",
    ];

    public static array $exportMap = [
        "created_at" => "Date",
        "name" => "Name",
        "email" => "Email",
        "contact_number" => "Contact Number",
        "dob" => "Date of Birth",
        "gender" => "Gender",
        "qualification" => "Qualification",
        "location" => "Location",
        "city" => "City",
        "course" => "Course",
        "message" => "Message",
        "status_text" => "Status",
    ];

}
