<?php

namespace App\Models\Courses;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'suspended' => -1,
        'deleted' => -2,
    ];

    public static array $statusReasons = [
        "active" => [],
        "suspended" => [],
        "deleted" => [
            "Fee issue",
            "Not Interested",
            "Just enquired",
            "Enrolled in another course or college",
            "Number not available",
            "Other department enquiries",
            "Wrongly enquired"
        ]
    ];

    public static array $statusGroups = [

    ];


    public static array $statusColorCodes = [
        'active' => 'green',
        'suspended' => 'brown',
        'deleted' => 'black',
    ];


    public static string $defaultStatus = 'active';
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

    public static string $collectionName = 'course_data';
    public static string $sectionName = 'course_data';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "course_name" => "string",
        "duration" => "string",
        "type" => "string",
        "pricing" => "array",
        "certifications" => "string",
        "overview" => "string",
        "instructions" => "string",
        "summary" => "string",
        "introduction_video_url" => "string",
        "thumbnail_url" => "array",
        "brochure" => "array",
        "modules" => "array",
        "units" => "array",
        "precedence_number" => "string",
        'best_selling' => 'string'
    ];

    public static array $updateFields = [
        "course_name" => "string",
        "duration" => "string",
        "type" => "string",
        "pricing" => "array",
        "certifications" => "string",
        "overview" => "string",
        "instructions" => "string",
        "summary" => "string",
        "introduction_video_url" => "string",
        "thumbnail_url" => "array",
        "modules" => "array",
        "units" => "array",
        "brochure" => "array",
        "precedence_number" => "string",
        'best_selling' => 'string'
    ];

    public static array $exportMap = [

    ];
    public static array $importFields = [


    ];

}
