<?php

namespace App\Models\Leads;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'prospect' => 0,
        'open' => 1,
        'in_progress' => 2,
        'assessment_test'=>3,
        'not_responding' => 4,
        'converted' => 5,
        'lost'=>-1
    ];

    public static array $statusReasons = [
        "prospect" => [],
        "open" => [],
        "in_progress" => [
            "hot",
            "cold",
            "warm",
            "callback"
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
            "prefer_online",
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
        'common_leads' => [
            'open',
            'in_progress',
            'assessment_test',
            'not_responding',
            'converted',
            'lost'
        ]
    ];

    public static array $statusColorCodes = [
        'prospect' => 'purple',
        'open' => 'green',
        'in_progress' => 'blue',
        'assessment_test' => 'orange',
        'not_responding' => 'red',
        'converted' => 'lime',
        'lost' => 'black'
    ];


    public static string $defaultStatus = 'open';
    public static string $defaultViewStatus = 'lost';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'created_at' => [
            'type' => 'date'
        ],
        'handler' => [
            'type' => 'default'
        ],
        'course' => [
            'type' => 'default'
        ],
        'college' => [
            'type' => 'default'
        ],
        'origin.primary' => [
            'type' => 'default'
        ],
        'origin.secondary' => [
            'type' => 'default'
        ],
        'status_reason' => [
            'type' => 'default'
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
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'leads';
    public static string $sectionName = 'leads';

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
        "graduation_year" => "string",
        "candidate" => "string",
        "preferred_time" => "string",
        "details_wanted_to_share_before_call" => "string",
        "college" => "string",
        "sales_person" => "string",
        "status" => "string"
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
        "graduation_year" => "string",
        "candidate" => "string",
        "preferred_time" => "string",
        "details_wanted_to_share_before_call" => "string",
        "college" => "string",
        "sales_person" => "string",
        "status" => "string"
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
        "preferred_time" => "Preferred Time",
        "details_wanted_to_share_before_call" => "Details Wanted to Share Before Call" ,
        "college" => "College" ,
        "status_text" => "Status",
        "status_reason" => "Status Reason",
        "handler" => "Handler",
        "origin.primary" => "Lead Source Primary",
        "origin.secondary" => "Lead Source Secondary"
    ];

}
