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
        'course-completed' => 7,
        'suspended' => 0,
        'not-interested' => -1,
        'deleted' => -2
    ];

    public static array $statusReasons = [
        "active" => [],
        "welcome-email-sent" => [],
        "application-submitted" => [],
        "payment-completed" => [],
        "confirmation-email-sent" => [],
        "joined" => [],
        "course-completed" => [],
        "suspended" => [],
        "not-interested" => [],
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
        'joined' => 'yellow',
        'course-completed' => 'pink',
        'suspended' => 'red',
        'not-interested' => 'brown',
        'deleted' => 'black'
    ];


    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';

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
    ];

    public static array $exportMap = [

    ];

}
