<?php

namespace App\Models\Candidates;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'welcome-email-sent' => 2,
        'application-submitted' => 3,
        'payment-completed' => 4,
        'confirmation-email-sent' => 5,
        'joined' => 6,
        'suspended' => 0,
        'not-interested' => -1,
        'deleted'=>-2
    ];

    public static array $statusReasons = [
        "active" => [],
        "welcome-email-sent" => [],
        "application-submitted" => [],
        "payment-completed" => [],
        "confirmation-email-sent" => [],
        "joined" => [],
        "suspended" => [],
        "not-interested" => [
            'high fees',
            'not interested in course',
            'not interested in location',
            'not interested in timing',
            'not interested in course content',
            'not interested in course duration',
            'already enrolled in another course',
            'looking for job',
            'higher education',
        ],
        "deleted" => []
    ];


    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'active' => 'green',
        'welcome-email-sent' => 'blue',
        'application-submitted' => 'purple',
        'payment-completed' => 'violet',
        'confirmation-email-sent' => 'orange',
        'joined' => 'lime',
        'suspended' => 'red',
        'not-interested' => 'brown',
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
        'handler' => [
            'type' => 'default'
        ],
        'course' => [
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
        ],
        'batch_id' => [
            'type' => 'default',
            'like' => false
        ],
        'test_title' => [
            'type' => 'default',
            'like' => false
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'candidates';
    public static string $sectionName = 'candidates';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "gender" => "string",
        "dob" => "string",
        "permanent_address" => "string",
        "current_address" => "string",
        "additional_contact_no" => "string",
        "aadhaar_number" => "string",
        "parent_name" => "string",
        "occupation" => "string",
        "aadhaar" => "string",
        "graduation_certificate" => "string",
        "address_proof" => "string",
        "education_details" => "array",
        "experience" => "array",
        "relocate" => "string",
        "know_about_special40" => "string",
        "specify" => "string",
        "references" => "array",
        "declaration" => "string",
        "signature" => "string",
        "date" => "string",
        "test_id" => "string",
        "test_mark" => "string",
        "test_title" => "string",
        "documents" => "array",
        "batch_id" => "string",
        "lead" => "string",
        "graduation_year" => "string",
        "course" => "string"
    ];

    public static array $updateFields = [
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "gender" => "string",
        "dob" => "string",
        "permanent_address" => "string",
        "current_address" => "string",
        "additional_contact_no" => "string",
        "aadhaar_number" => "string",
        "parent_name" => "string",
        "occupation" => "string",
        "aadhaar" => "string",
        "graduation_certificate" => "string",
        "address_proof" => "string",
        "education_details" => "array",
        "experience" => "array",
        "relocate" => "string",
        "know_about_special40" => "string",
        "specify" => "string",
        "references" => "array",
        "declaration" => "string",
        "signature" => "string",
        "date" => "string",
        "test_id" => "string",
        "test_mark" => "string",
        "test_title" => "string",
        "documents" => "array",
        "batch_id" => "string",
        "handler" => "string",
        "payments" => "array",
        "lead" => "string",
        "graduation_year" => "string",
        "course" => "string"

    ];

    public static array $exportMap = [
        "created_at" => "Date",
        "name" => "Name",
        "batch_id" => "Batch ID",
        "test_title" => "Test Title",
        "test_mark" => "Test Mark",
        "email" => "Email",
        "contact_number" => "Contact Number",
        "course" => "Course",
        "gender" => "Gender",
        "dob" => "Date of Birth",
        "permanent_address" => "Permanent Address",
        "current_address" => "Current Address",
        "additional_contact_no" => "Additional Contact Number",
        "aadhaar_number" => "Aadhaar Number",
        "parent_name" => "Parent Name",
        "occupation" => "Occupation",
        "relocate" => "Relocate",
        "know_about_special40" => "Know About Special40",
        "specify" => "Specify",
        "references.teacher1.name" => "Teacher 1 Name",
        "references.teacher1.institution" => "Teacher 1 Institution",
        "references.teacher1.contact_number" => "Teacher 1 Contact Number",
        "references.teacher2.name" => "Teacher 2 Name",
        "references.teacher2.institution" => "Teacher 2 Institution",
        "references.teacher2.contact_number" => "Teacher 2 Contact Number",
        "handler" => "Handler",
        "status_text" => "Status"
    ];

}
