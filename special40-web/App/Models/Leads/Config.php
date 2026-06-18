<?php

namespace App\Models\Leads;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'suspended' => 0,
        'deleted' => -1,
        'active' => 1,
    ];
    public static array $statusColorCodes = [
        'active' => '#24b163',
        'suspended' => '#ff660d',
        'deleted' => '#e63535',
    ];


    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';

    public static array $filterFields = [
    ];

    public static array $searchFields = [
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
        "source" => "string",
        "course" => "string",
        "message" => "string",
        "graduation_year" => "string",
        "preferred_time" => "string",
        "details_wanted_to_share_before_call" => "string"

    ];

    public static array $updateFields = [

    ];

    public static array $exportMap = [

    ];

}
