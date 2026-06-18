<?php

namespace App\Models\QuizLeads;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'open' => 1,
        'in_progress' => 2,
        'assessment_test'=>3,
        'not_responding' => 4,
        'converted' => 5,
        'lost'=>-1
    ];

    public static array $statusReasons = [
        "open" => [],
        "in_progress" => [
            "hot",
            "cold",
            "warm"
        ],
        "assessment_test" => [
            "test_scheduled",
            "qualified",
            "test_failed",
            "not_responding"
        ],
        "not_responding" => [],
        "converted" => [],
        "lost" => [
            "call_not_connected",
            "not_interested",
            "already_enrolled",
            "lost_to_competition",
            "test_not_qualified",
            "fee_issue",
            "parents_consent_issue",
            "long_distance",
            "under_education",
            "non_commerce",
            "age_over",
            "outside_kerala",
            "wrong_number",
            "currently_working",
            "next_batch",
            "not_responding",
            "duplicate"
        ]
    ];


    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'open' => 'green',
        'in_progress' => 'blue',
        'assessment_test' => 'orange',
        'not_responding' => 'red',
        'converted' => 'lime',
        'lost' => 'black'
    ];


    public static string $defaultStatus = 'open';
    public static string $defaultViewStatus = 'open';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'handled_by' => [
            'type' => 'default',
            'like' => true
        ],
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

    public static string $collectionName = 'quiz_leads';
    public static string $sectionName = 'quiz_leads';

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
        "qualification" => "string",
        "graduation_year" => "string",
        "course" => "string",
        "test_id" => "string",
        "result_data" => "array",
        "pass_mark" => "float",
        "total_mark_scored" => "float",
        "candidate" => "string"

    ];

    public static array $updateFields = [
        "title" => "string",
        "test" => "array",
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "qualification" => "string",
        "graduation_year" => "string",
        "course" => "string",
        "test_id" => "string",
        "result_data" => "array",
        "pass_mark" => "float",
        "total_mark_scored" => "float",
        "candidate" => "string",
        "handler" => "Handler"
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
        "graduation_year" => "Graduation Year",
        "status_text" => "Status",
        "status_reason" => "Status Reason",
        "handler" => "Handler"
    ];

}
