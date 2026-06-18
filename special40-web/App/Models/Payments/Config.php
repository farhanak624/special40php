<?php

namespace App\Models\Payments;

class Config extends \Library\Base\MongoDB\Config
{
    public static array $status = [
        'started' => 1,
        'completed' => 2,
        'pending' => -1,
        'failed' => -2,
        'cancelled' => -3
    ];
    public static array $statusColorCodes = [
        'started' => 'purple',
        'completed' => 'green',
        'pending' => 'blue',
        'failed' => 'brown',
        'cancelled' => 'grey'
    ];


    public static string $defaultStatus = 'started';
    public static string $defaultViewStatus = 'started';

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
        'id' => [
            'type' => 'default',
            'like' => true
        ], 'order_id' => [
            'type' => 'default',
            'like' => true
        ]
    ];

    public static array $sortFields = [
        'created_at',
    ];
    public static string $defaultSortOrder = 'desc';
    public static string $defaultSortField = '_id';

    public static string $collectionName = 'payments';
    public static string $sectionName = 'payments';


    public static array $createFields = [
        "id" => "string",
        "order_id" => "string",
        "amount" => "string",
        "payment_method" => "string",
        "payment_section" => "string",
        "details" => "string",
        "payment_date" => "string",
        "status" => "string",
        "payment_gateway_connection_request_response" => "array",
        "payment_gateway_payment_status_response" => "array",
        "payment_gateway_id" => "string",
        "payment_gateway" => "string",
        "mobile" => "string",
        "email" => "string",
        "name" => "string"
    ];

    public static array $updateFields = [
        "id" => "string",
        "order_id" => "string",
        "amount" => "string",
        "payment_method" => "string",
        "payment_section" => "string",
        "details" => "string",
        "payment_date" => "string",
        "status" => "string",
        "payment_gateway_connection_request_response" => "array",
        "payment_gateway_payment_status_response" => "array",
        "payment_gateway_id" => "string",
        "payment_gateway" => "string",
        "mobile" => "string",
        "email" => "string",
        "name" => "string"
    ];

    public static array $exportMap = [
        "id" => "Transaction ID",
        "order_id" => "Order ID",
        "amount" => "Amount",
        "payment_method" => "Payment Method",
        "payment_section" => "Gateway"
    ];

}
