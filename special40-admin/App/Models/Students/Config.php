<?php

namespace App\Models\Students;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'active' => 1,
        'course-completed' => 2,
        'suspended' => 0,
        'deleted'=>-1
    ];

    public static array $statusReasons = [
        "active" => [],
        "course-completed" => [],
        "suspended" => [],
        "deleted" => []
    ];


    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'active' => 'green',
        'course-completed' => 'pink',
        'suspended' => 'red',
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
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'students';
    public static string $sectionName = 'students';

    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "origin" => "array",
        "test_title" => "string",
        "test_id" => "string",
        "test_mark" => "float",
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
        "batch_id" => "string",
        "documents" => "array",
        "candidate_id" => "string",
        "handler" => "string",
        "payments" => "array",
        "course" => "string"

    ];

    public static array $updateFields = [
        "name" => "string",
        "email" => "string",
        "contact_number" => "string",
        "origin" => "array",
        "test_title" => "string",
        "test_id" => "string",
        "test_mark" => "float",
        "application" => "array",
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
        "followup_details" => "array",
        "experience" => "array",
        "relocate" => "string",
        "know_about_special40" => "string",
        "specify" => "string",
        "references" => "array",
        "batch_id" => "string",
        "documents" => "array",
        "candidate_id" => "string",
        "payments" => "array",
        "course" => "string",
        "certificate_details" => "array",
        "profile_form_link_send" => "string"
    ];

    public static array $exportMap = [
        "created_at" => "Date",
        "name" => "Name",
        "email" => "Email",
        "contact_number" => "Contact Number",
        "test_title" => "Test Title",
        "test_mark" => "Test Mark",
        "batch_id" => "Batch ID",
        "candidate_id" => "Candidate ID",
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
        "status_text" => "Status"
    ];
    public static array $certificateDetailsExportMap = [
        "name" => "Name",
        "email" => "Email",
        "contact_number" => "Contact Number",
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
