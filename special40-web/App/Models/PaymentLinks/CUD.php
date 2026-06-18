<?php

namespace App\Models\PaymentLinks;


use App\ResponseCodes;
use Exception;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    public function updateOnlinePaymentStatus(mixed $orderId, string $statusText, array $pgResponse): void
    {
       /* $data = (new View())->getByID($orderId);
        if (empty($data)) {
            throw new Exception('Invalid order id - ' . $orderId, ResponseCodes::$badRequest['code']);
        }*/

        parent::update($orderId, [
                '$set' => [
                    'payment_gateway_payment_status_response' => $pgResponse,
                ]
            ]
        );
        parent::changeStatus($orderId, json_encode([
            'status' => $statusText
        ]));

    }
}
