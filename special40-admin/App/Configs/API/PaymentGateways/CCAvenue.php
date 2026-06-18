<?php

namespace App\Configs\API\PaymentGateways;


use App\Views\email\Project;

class CCAvenue
{

    public static function getConfig(): array
    {
       if(Project::$production){
            return [
                'workingKey' => '',
                'accessCode' => '',
                'merchantID' => '',
                'redirectURL' => '/payment/close',
                'cancelURL' => '/payment/cancel',
                'captureURL' => 'https://api.ccavenue.com/apis/servlet/DoWebTrans',
                'paymentLink' => 'https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction'
            ];
       }else{
            return [
                'workingKey' => '',
                'accessCode' => '',
                'merchantID' => '',
                'redirectURL' => '/payment/close',
                'cancelURL' => '/payment/cancel',
                'captureURL' => 'https://test.ccavenue.com/transaction/transaction.do?command=initiateTransaction',
                'paymentLink' => 'https://test.ccavenue.com/transaction/transaction.do?command=initiateTransaction'
            ];
       }
    }
}