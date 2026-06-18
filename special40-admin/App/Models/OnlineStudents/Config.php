<?php

namespace App\Models\OnlineStudents;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'suspended' => 0,
        'deleted' => -1,
        'non-registered' => 1,
        'active' => 2,
    ];
    public static array $statusColorCodes = [
        'active' => 'darkgreen',
        'non-registered' => 'blue',
        'suspended' => 'red',
        'deleted' => 'black'
    ];


    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'batch' => [
            'type' => 'default'
        ],
        "certificate_details.course"=> [
            'type' => 'default'
        ],
        'auth_id' => [
            'type' => 'array'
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
        ],
        'certificate.name' => [
            'type' => 'default',
            'like' => true
        ],
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'special40_students';
    public static string $sectionName = 'special40_students';


    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "email" => "string",
        "name" => "string",
        "contact_number" => "string",
        "auth_id" => "string",
    ];

    public static array $updateFields = [

    ];

    public static array $exportMap = [
        "certificate_details.name" => "Name",
        "certificate_details.dob" => "Date of Birth",
        "certificate_details.fathers_name" => "Father's Name",
        "certificate_details.mothers_name" => "Mother's Name",
        "certificate_details.contact_number" => "Contact Number",
        "certificate_details.email" => "Email",
        "certificate_details.postal_address" => "Postal Address",
        "certificate_details.course" => "Course",
        "certificate_details.photo" => "Photo",
        "certificate_details.aadhaar" => "Aadhaar",
        "certificate_details.sslc" => "SSLC",
        "certificate_details.plus_two" => "Higher Secondary",
        "certificate_details.graduation" => "Graduation"
    ];

}
