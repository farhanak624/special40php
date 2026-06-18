<?php

namespace App\Models\MediaLibrary;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'suspended' => 0,
        'deleted' => -1,
        'active' => 1,
    ];
    public static string $defaultStatus = 'active';
    public static string $defaultViewStatus = 'active';
    public static array $statusReasons = [];
    public static array $statusGroups = [];
    public static array $statusColorCodes = [
        'suspended' => 'yellow',
        'deleted' => 'red',
        'active' => 'green',
    ];
    public static array $createFields = [
        'caption' => 'string',
        'image' => 'string',
        'tags' => 'array',
        'thumbnail' => 'string',
    ];
    public static array $updateFields = [
        'caption' => 'string',
        'image' => 'string',
        'tags' => 'array',
        'thumbnail' => 'string',
    ];
    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ]
    ];

    public static array $searchFields = [
        'caption' => [
            'type' => 'default',
            'like' => true
        ], 'tags' => [
            'type' => 'array',
            'like' => false
        ]
    ];
    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = 'created_at';
    public static string $collectionName = 'media-library';
    public static string $logSection = 'media_library';
    public static string $sectionName = 'media_library';

}