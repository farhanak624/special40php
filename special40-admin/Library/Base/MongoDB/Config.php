<?php

namespace Library\Base\MongoDB;

/**
 * Config class provides configuration settings for MongoDB operations.
 */
class Config
{
    /**
     * Status codes used within the system.
     * Example:
     * [
     *     'created' => 1,
     *     'in-progress' => 2,
     *     'finished' => 3,
     *     'deleted' => -1,
     * ]
     *
     * @var array
     */
    public static array $status = [];

    /**
     * Reasons for different status changes.
     * Example:
     * [
     *     'deleted' => ['expired', 'manual'],
     * ]
     *
     * @var array
     */
    public static array $statusReasons = [];

    /**
     * Groups of statuses for different categories.
     * Example:
     * [
     *     'active' => ['created', 'in-progress'],
     *     'completed' => ['finished'],
     *     'archived' => ['deleted']
     * ]
     *
     * @var array
     */
    public static array $statusGroups = [];

    /**
     * Color codes associated with each status.
     * Example:
     * [
     *     'created' => 'gray',
     *     'in-progress' => 'orange',
     *     'finished' => 'blue',
     *     'deleted' => 'red',
     * ]
     *
     * @var array
     */
    public static array $statusColorCodes = [];

    /**
     * Default status for new records.
     * Example: 'created'
     *
     * @var string
     */
    public static string $defaultStatus = 'created';

    /**
     * Default status for view purposes.
     * Example: 'active'
     *
     * @var string
     */
    public static string $defaultViewStatus = 'active';

    /**
     * Default limit for pagination or data retrieval.
     * Example: 25
     *
     * @var int
     */
    public static int $defaultLimit = 25;

    /**
     * Fields available for filtering.
     * Example:
     * [
     *     'status' => [
     *         'type' => 'status',
     *     ],
     *     '_id' => [
     *        'type' => 'object_id',
     *      ],
     *     'created_at' => [
     *         'type' => 'date',
     *         'utc' => true
     *     ],
     *     'team' => [
     *          'type' => 'array',
     *      ],
     *     'age' => [
     *         'type' => 'number',
     *      ],
     *     'price_range' => [
     *        'type' => 'range',
     *      ],
     *      'name' => [
     *          'type' => 'array',
     *         'fields' => ['first_name', 'last_name'],
     *     ],
     * ]
     *
     * @var array
     */
    public static array $filterFields = [];

    /**
     * Fields available for searching.
     * Example:
     * [
     *     'name' => [
     *         'type' => 'default',
     *         'like' => true
     *     ],
     *     '_id' => [
     *         'type' => 'object_id',
     *     ],
     *     'email' => [
     *         'type' => 'default',
     *         'like' => false
     *     ],
     *     'team' => [
     *         'type' => 'array',
     *     ],
     *    'age' => [
     *        'type' => 'number',
     *     ],
     *    'price_range' => [
     *       'type' => 'range',
     *     ],
     *     'name' => [
     *         'type' => 'array',
     *        'fields' => ['first_name', 'last_name'],
     *    ],
     * ]
     *
     * @var array
     */
    public static array $searchFields = [];

    /**
     * Fields available for sorting.
     * Example: ['created_at', 'updated_at']
     *
     * @var array
     */
    public static array $sortFields = [];

    /**
     * Default sort order for data retrieval.
     * Example: 'desc' (descending)
     *
     * @var string
     */
    public static string $defaultSortOrder = 'desc';

    /**
     * Default sort field for data retrieval.
     * Example: 'created_at'
     *
     * @var string
     */
    public static string $defaultSortField = 'created_at';

    /**
     * Name of the MongoDB collection used.
     * Example: 'example_collection'
     *
     * @var string
     */
    public static string $collectionName = 'example_collection';

    /**
     * Name of the section for logging or other purposes.
     * Example: 'example_section'
     *
     * @var string
     */
    public static string $sectionName = 'example_section';

    /**
     * Fields required for creating new records.
     * Example:
     * [
     *     'name' => 'string',
     *      'price' => 'float',
     *      'age' => 'int'
     * ]
     *
     * @var array
     */
    public static array $createFields = [];

    /**
     * Fields available for updating existing records.
     * Example:
     * [
     *     'name' => 'string',
     *     'price' => 'float',
     *     'age' => 'int'
     * ]
     *
     * @var array
     */
    public static array $updateFields = [];

    /**
     * Mapping of fields for exporting data.
     * Example:
     * [
     *     'name' => 'Name',
     *     'email' => 'Email Address',
     *     'created_at' => 'Creation Date'
     * ]
     *
     * @var array
     */
    public static array $exportMap = [];

    /**
     * Fields that can be imported into the system.
     * Example: ['name', 'email']
     *
     * @var array
     */
    public static array $importFields = [];
}
