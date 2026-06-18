<?php

namespace App\Models\Payments;


use MongoDB\BSON\ObjectId;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    public function createPayment($orderId, $amount, $paymentMethod, $paymentSection = "", $paymentDate = "", $details = ""): array
    {
        $paymentId = $this->createPaymentId();
        if ($paymentDate == "") {
            $paymentDate = date("Y-m-d");
        }
        $createData = [
            "payment_date" => $paymentDate,
            "id" => $paymentId,
            "order_id" => $orderId,
            "amount" => $amount,
            "payment_method" => $paymentMethod,
            "payment_section" => $paymentSection,
            "details" => $details
        ];
        if ($paymentMethod == "online_payment") {
            $createData["status"] = Config::$status['started'];
        } else {
            $createData["status"] = Config::$status['completed'];
        }
        parent::create($createData);
        return [
            "payment_id" => $paymentId
        ];
    }
    private function createPaymentId(): string
    {
        return (string) new ObjectId();
    }

}