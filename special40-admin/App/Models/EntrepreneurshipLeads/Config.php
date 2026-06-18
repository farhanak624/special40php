<?php

namespace App\Models\EntrepreneurshipLeads;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'registered'   => 1,
        'contacted'    => 2,
        'unresponsive' => 3,
        'finalist'     => 4,
        'winner'       => 5,
        'deleted'      => 0
    ];

    public static array $statusReasons = [
        "registered" => [],
        "contacted" => [],
        "unresponsive" => [],
        "finalist" => [],
        "winner" => [],
        "deleted" => []
    ];


    public static array $statusGroups = [

    ];

    public static array $statusColorCodes = [
        'registered' => 'green',
        'contacted' => 'blue',
        'finalist' => 'orange',
        'unresponsive' => 'red',
        'winner' => 'lime',
        'deleted' => 'black'
    ];


    public static string $defaultStatus = 'registered';
    public static string $defaultViewStatus = 'registered';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'created_at' => [
            'type' => 'date'
        ]
    ];

    public static array $searchFields = [
        'college_name' => [
            'type' => 'default',
            'like' => true
        ], 'participants.participant_1.name' => [
            'type' => 'default',
            'like' => true
        ]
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
        "college_name" => "string",
        "college_location" => "string",
        "participants" => "array",
        "participants_documents" => "array",
        "customer" => "string",
        "transaction_id" => "string"
    ];

    public static array $exportMap = [

    ];

}
