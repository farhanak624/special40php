<?php

namespace App\Models\PaymentLinks;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'created' => 1,
        'started' => 2,
        'completed' => 3,
        'pending' => -1,
        'failed' => -2,
        'cancelled' => -3
    ];
    public static array $statusColorCodes = [
        'created' => 'red',
        'started' => 'purple',
        'completed' => 'green',
        'pending' => 'blue',
        'failed' => 'brown',
        'cancelled' => 'grey'
    ];


    public static string $defaultStatus = 'created';
    public static string $defaultViewStatus = 'created';

    public static array $filterFields = [
        'status' => [
            'type' => 'status'
        ],
        'payment_method' => [
            'type' => 'default'
        ],
        'created_at' => [
            'type' => 'date'
        ]
    ];

    public static array $searchFields = [
        'name' => [
            'type' => 'default',
            'like' => true
        ], 'email' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'payment_links';
    public static string $sectionName = 'payment_links';


    public static array $createFields = [
        "id" => "string",
        "payment_id" => "string",
        "amount" => "string",
        "email" => "string",
        "name" => "string",
        "contact_number" => "string",
        "comments" => "string",
        "purpose" => "string",
        "due_date" => "string",
        "payment_date" => "string",
        "payment_link" => "string",
        "status" => "string",
        "payment_gateway_connection_request_response" => "array",
        "payment_gateway_payment_status_response" => "array",
        "payment_gateway_id" => "string",
        "payment_gateway" => "string"
    ];

    public static array $updateFields = [
        "id" => "string",
        "payment_id" => "string",
        "amount" => "string",
        "email" => "string",
        "name" => "string",
        "contact_number" => "string",
        "comments" => "string",
        "purpose" => "string",
        "due_date" => "string",
        "payment_date" => "string",
        "status" => "string",
        "payment_link" => "string",
        "payment_gateway_connection_request_response" => "array",
        "payment_gateway_payment_status_response" => "array",
        "payment_gateway_id" => "string",
        "payment_gateway" => "string"
    ];

    public static array $exportMap = [
        "id" => "Transaction ID",
        "order_id" => "Order ID",
        "amount" => "Amount",
        "payment_method" => "Payment Method",
        "payment_section" => "Gateway",
    ];

}
