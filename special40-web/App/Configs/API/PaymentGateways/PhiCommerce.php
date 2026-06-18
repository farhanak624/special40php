<?php

namespace App\Configs\API\PaymentGateways;

use App\Configs\Project;

class PhiCommerce
{
    public static function getConfig(): array
    {
        if(Project::$production){
            return [
                'payType' => 0,
                'transactionType' => 'SALE',
                'merchantID' => 'P_51389',
                'secretKey' => '238ad8609e86491fb33c746fa5103871',
                'redirectURL' => 'https://special40.com/payments/icici/close',
                'paymentLink' => 'https://secure-ptg.payphi.com/pg/api/v2/initiateSale'
            ];
        }else{
            return [
                'payType' => 0,
                'transactionType' => 'SALE',
                'merchantID' => 'T_03338',
                'aggregatorID'=>'J_03345',
                'secretKey' => 'abc',
                /*'redirectURL' => 'https://qa.phicommerce.com/pg/api/merchant',*/
                'redirectURL' => 'https://staging.special40.markspot.net/payments/icici/close',
                'paymentLink' => 'https://qa.phicommerce.com/pg/api/v2/initiateSale'
            ];
        }
    }
}
