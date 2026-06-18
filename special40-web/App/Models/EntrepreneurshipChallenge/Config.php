<?php

namespace App\Models\EntrepreneurshipChallenge;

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

    public static string $collectionName = 'entrepreneurship-challenge';
    public static string $sectionName = 'entrepreneurship-challenge';


    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "college_name" => "string",
        "college_location" => "string",
        "participants" => "array",
        "participants_documents" => "array",
        "customer" => "string",
        "transaction_id" => "string"
    ];

    public static array $updateFields = [

    ];

    public static array $exportMap = [

    ];

}
