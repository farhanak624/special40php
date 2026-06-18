<?php

namespace App\Configs\API\PaymentGateways;

use App\Views\email\Project;

class RazorPay
{

    public static function getKeys(): array
    {
        if (Project::$production) {
            return [
                'rpKey' => 'rzp_live_x3nqoC16YmQET3',
                'rpSecret' => 'D9Ko2rujqT6bwHaJ5kaJ7Gze'
            ];
        } else {
            return [
                'rpKey' => 'rzp_test_0dVvPNBgbUvB36',
                'rpSecret' => 'lkd7fPSvXW8EsnXfv4uxzZUE'
            ];

        }
    }

    public static function getOffers(): array
    {
        /*return ['offer_OamZXucCwz8flR', 'offer_OambIPphUhx1zE'];*/
        return [];
    }

}