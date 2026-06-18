<?php

namespace App\Configs\API\PaymentGateways;

use App\Views\email\Project;

class Stripe
{
    public static function getConfig(): array
    {
        if(Project::$production){
            return [
                'api_key' => '',
                'webhook_secret' => ''
            ];
        }else{
            return [
                'api_key' => '',
                'webhook_secret' => ''
            ];
        }
    }
}