<?php

namespace Library\PaymentGateWays;

use App\Configs\Project;
use App\ResponseCodes;
use Exception;
use Library\Tools\Debug;

class PhiCommerce
{
    /**
     * @throws Exception
     */
    private static function calculateSecureHash(array $params): string
    {
        ksort($params);
        $concatenatedValues = '';
        foreach ($params as $key => $value) {
            if ($value !== null && $value !== '' && $key !== 'secureHash') {
                $concatenatedValues .= $value;
            }
        }
        $secretKey = \App\Configs\API\PaymentGateways\PhiCommerce::getConfig()['secretKey'];
        if (empty($secretKey)) {
            throw new Exception("Secret key is not configured", ResponseCodes::$internalError['code']);
        }
        return hash_hmac('sha256', $concatenatedValues, $secretKey);
    }

    /**
     * @throws Exception
     */
    public function start(array $data = [
        'payment_id' => '',
        'amount' => 0,
        'mobile' => '',
        'email' => '',
        'order_id' => ''
    ])
    {
        $config = \App\Configs\API\PaymentGateways\PhiCommerce::getConfig();

        $post = [
            "merchantId" => $config['merchantID'],
            "merchantTxnNo" => $data['payment_id'],
            "amount" => (string)$data['amount'].".00",
            "currencyCode" => "356",
            "payType" => (string)$config['payType'],
            "customerEmailID" => $data['email'],
            "transactionType" => $config['transactionType'],
            "txnDate" => (string)((int)date('YmdHis')),
            "returnURL" => $config['redirectURL'],
            "customerMobileNo" => $data['mobile'],
            "addlParam1" => $data['order_id']
        ];
        $post['secureHash'] = self::calculateSecureHash($post);
        $jsonPayload = json_encode($post);
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $config['paymentLink'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => $jsonPayload,
        ]);
        $response = curl_exec($ch);
        Debug::log($response, 'icici-payment.log');
        $error = curl_error($ch);
        curl_close($ch);
        if ($error) {
            return [
                'status' => 'failed',
                'error' => $error,
                'message' => 'Error connecting to payment gateway'
            ];
        }
        $responseData = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'status' => 'failed',
                'error' => 'Invalid JSON response from payment gateway',
                'message' => json_last_error_msg()
            ];
        }
        if (isset($responseData['responseCode']) && $responseData['responseCode'] === 'R1000') {
            $url = $responseData['redirectURI'] ?? '';
            return [
                'paymentId' => $responseData['merchantTxnNo'] ?? '',
                'orderID' => $data['order_id'],
                'redirectURL' => $url,
                'status' => 'pending',
                'response' => $responseData,
                'url' => $url,
                'secureHash' => $responseData['secureHash'] ?? '',
                'tranCtx' => $responseData['tranCtx']
            ];
        } else {
            $errorMessage = $responseData['responseMessage'] ?? 'Unknown error';
            return [
                'status' => 'failed',
                'error' => $errorMessage,
                'message' => 'Payment gateway error: ' . $errorMessage
            ];
        }
    }


    /**
     * @throws Exception
     */
    public function close(array $response): array
    {
        $responseForHash = $response;
        $receivedSecureHash = $responseForHash['secureHash'] ?? '';
        unset($responseForHash['secureHash']);

        /* $secureHash = $this->calculateSecureHash($responseForHash);
        if ($secureHash !== $receivedSecureHash) {
            throw new Exception("Invalid secure hash in response", ResponseCodes::$badRequest['code']);
        }
        */

        $responseCode = $response['responseCode'] ?? '';
        if (empty($responseCode)) {
            throw new Exception("Invalid data", ResponseCodes::$badRequest['code']);
        }

        $status = 'failed';
        if ($responseCode === '0000' || $responseCode === '000') {
            $status = 'success';
        }

        return [
            'paymentId' => $response['merchantTxnNo'] ?? '',
            'orderID' => $response['addlParam1'] ?? '',
            'response' => $response,
            'status' => $status
        ];
    }
}
