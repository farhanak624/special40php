<?php

namespace App\Models\Feedbacks;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'suspended' => 0,
        'deleted' => -1,
        'active' => 1,
    ];
    public static array $statusColorCodes = [
        'active' => 'green',
        'suspended' => 'brown',
        'deleted' => 'black',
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

    public static string $collectionName = 'feedbacks';
    public static string $sectionName = 'feedbacks';


    public static function getStatusText($statusName): string
    {
        return array_flip(static::$status)[$statusName];
    }

    public static array $createFields = [
        "special40_faculty" => "string",
        "special40_syllabus" => "string",
        "special40_classroom_facilities" => "string",
        "special40_trainings" => "string",
        "special40_fintax_camp" => "string",
        "batch_id" => "string"
    ];

    public static array $updateFields = [

    ];

    public static array $exportMap = [

    ];

}
