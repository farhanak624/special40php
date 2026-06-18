<?php

namespace App\Configs\API\PaymentGateways;


use App\Configs\Project;

class PhonePe
{
    public static function getConfig(): array
    {
        if (Project::$production) {
            return [
                'client_id' => '',
                'client_secret' => '',
                'redirect_url' => 'https://cassidinae.in/payment/status?tid=',
                'merchant_id' => '',
                'merchant_key' => '',
                'merchant_salt' => '',
                'callback_url' => 'https://cassidinae.in/payment/closePhonePe',
                'api_endpoint' => [
                    'pay' => 'https://api.phonepe.com/apis/hermes/pg/v1/pay',
                    'status' => 'https://api.phonepe.com/apis/hermes/pg/v1/status/',
                    'refund' => 'https://api.phonepe.com/apis/hermes/refund',
                    'cancel' => 'https://api.phonepe.com/apis/hermes/cancel',
                ]
            ];
        } else {
            return [
                'client_id' => '',
                'client_secret' => '',
                'redirect_url' => 'https://dev.cassidinae.in/payment/status?tid=',
                'merchant_id' => 'PGTESTPAYUAT72',
                'merchant_key' => '3072bda3-8069-4a2f-a566-221a46bfc7b8',
                'callback_url' => 'https://dev.cassidinae.in/payment/close',
                'api_endpoint' => [
                    'pay' => 'https://api-preprod.phonepe.com/apis/merchant-simulator/pg/v1/pay',
                    'status' => 'https://api-preprod.phonepe.com/apis/merchant-simulator/pg/v1/status/',
                    'refund' => 'https://api.phonepe.com/apis/merchant-simulator/pg/v1/refund',
                    'cancel' => 'https://api.phonepe.com/apis/merchant-simulator/pg/v1/cancel',
                ]
            ];
        }
    }
}