<?php

namespace Library\API\PaymentGateWays;

use Razorpay\Api\Api;

class Razorpay
{
    public function start(array $data = [
        'amount' => 0,
        'payment_id' => ''
    ]):array
    {
        /*$amount, $order, $transactionId*/
        $keys = \App\Configs\API\PaymentGateways\RazorPay::getKeys();
        $api = new Api($keys['rpKey'], $keys['rpSecret']);
        $amount = $data['amount'];
        $paymentId = $data['payment_id'];
        $options = [
            'amount' => $amount * 100,
            'currency' => 'INR',
            'receipt' => $paymentId,
            'payment_capture' => 1
        ];
        $offers = \App\Configs\API\PaymentGateways\RazorPay::getOffers();
        if (!empty($offers)) {
            $options['offers'] = $offers;
        }
        return $api->order->create($options);
    }

    public function close(): array
    {
        $data = $_POST;
        if (empty($data)) {
            $data = \json_decode(file_get_contents('php://input'), true);
        }
        /*$razorPayId = $data['payload']['payment']['entity']['id'];*/
        $status = $data['payload']['payment']['entity']['status'];
        /*$signature = json_encode($data['payload']['payment']['entity']);*/
        $paymentId = $data['payload']['order']['entity']['receipt'];
        $returnData = [];
        if ($status == "captured") {
            $returnData = [
                "status" => "success",
                'response' => $data,
                "payment_id" =>  $paymentId
            ];
        } elseif ($status == "failed") {

            if (!isset($data['payload'])) {
                /*$errorCode = $data['error_code'];*/
                $errorDescription = $data['error_description'];
            } else {
                /*$errorCode = $data['payload']['payment']['entity']['error_code'];*/
                $errorDescription = $data['payload']['payment']['entity']['error_description'];
            }
            $returnData = [
                "status" => "failed",
                "reason" => $errorDescription,
                'response' => $data,
                "payment_id" =>  $paymentId
            ];
        }
        return $returnData;
    }
}