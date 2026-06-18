<?php

namespace Library\API\PaymentGateWays;


use App\ResponseCodes;
use Exception;

class PhonePe
{
    private array $selectedCredentials;

    public function __construct()
    {
        $this->selectedCredentials = \App\Configs\API\PaymentGateways\PhonePe::getKeys();
    }

    /**
     * @throws Exception
     * @return array
     * @param array $data
     * $data = [
     *  'payment_id' => '',
     *  'amount' => '',
     *  'user' => '',
     *  'phone' => ''
     * ]
     */
    public function start(array $data = [
        'payment_id' => '',
        'amount' => '',
        'user' => '',
        'phone' => ''
    ]): array
    {
        $paymentId = $data['payment_id'];
        $amount = $data['amount'];
        $user = $data['user'];
        $phone = $data['phone'];
        $payload = [
            'merchantId' => $this->selectedCredentials['merchant_id'],
            'merchantTransactionId' => $paymentId,
            'merchantUserId' => $user,
            'amount' => $amount * 100,
            'redirectUrl' => $this->selectedCredentials['redirect_url'] . $paymentId,
            'redirectMode' => 'POST',
            'callbackUrl' => $this->selectedCredentials['callback_url'],
            'mobileNumber' => $phone,
            'paymentInstrument' => [
                'type' => 'PAY_PAGE'
            ]
        ];

        $request = base64_encode(json_encode($payload));
        $verificationData = $request . '/pg/v1/pay' . $this->selectedCredentials['merchant_key'];
        $x_verify_code = hash('sha256', $verificationData) . '###' . 1;
        //throw new Exception($x_verify_code, ResponseCodes::$internalError['code']);
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->selectedCredentials['api_endpoint']['pay'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode([
                'request' => $request
            ]),
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "accept: application/json",
                "x-verify: $x_verify_code"
            ],
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        //throw new Exception($response, ResponseCodes::$internalError['code']);
        curl_close($curl);
        return json_decode($response, true);
    }

    public function verifyXVerifyCode(string $xVerifyCodeFromGateway, array $responseBody): bool
    {
        $xVerifyCode = hash('sha256', base64_encode(json_encode($responseBody)) . $this->selectedCredentials['merchant_key']) . '###' . 1;
        if ($xVerifyCodeFromGateway != $xVerifyCode && $xVerifyCodeFromGateway != "MerchantSimulatorChecksum###1") {
            return false;
        }else{
            return true;
        }
    }


    /**
     * Function to close the payment gateway, to use as webhook
     * @return array
     * @throws Exception
     *
     */
    public function close(): array
    {
        $postData = $_POST;
        if(empty($postData)){
            $postData = json_decode(file_get_contents('php://input'), true);
        }
        $xVerifyCodeFromGateway = $_SERVER['HTTP_X_VERIFY'] ?? "";
        $responseBody = base64_decode($postData['response']);
        $responseBody = json_decode($responseBody, true);
        $check = $this->verifyXVerifyCode($xVerifyCodeFromGateway, $responseBody);
        if(!$check){
            throw new Exception("Invalid webhook request", ResponseCodes::$badRequest['code']);
        }
        $transactionId = $responseBody['data']['merchantTransactionId'];
        $status = $responseBody['code'];
        return [
            'transactionId' => $transactionId,
            'status' => $status,
            'response' => $responseBody
        ];
    }

    /**
     * If the payment status is Pending, then Check Status API should be called in the following interval:
     * The first status check at 20-25 seconds post transaction start, then
     * Every 3 seconds once for the next 30 seconds,
     * Every 6 seconds once for the next 60 seconds,
     * Every 10 seconds for the next 60 seconds,
     * Every 30 seconds for the next 60 seconds, and then
     * Every 1 min until timeout (15 mins).
     * @param string $paymentId
     * @return array
     */
    public function checkStatus(string $paymentId): array
    {
        $merchantId = $this->selectedCredentials['merchant_id'];
        $x_verify_code = '/pg/v1/status/' . $merchantId. "/" . $paymentId . $this->selectedCredentials['merchant_key'];
        $x_verify_code = hash('sha256', $x_verify_code ) . '###' . 1;
        $url = $this->selectedCredentials['api_endpoint']['status'] . $this->selectedCredentials['merchant_id'] . "/" . $paymentId;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "X-MERCHANT-ID: $merchantId",
                "X-VERIFY: $x_verify_code",
                "accept: application/json"
            ],
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $responseBody = json_decode($response, true);
        //throw new Exception(json_encode($responseBody), ResponseCodes::$internalError['code']);
        //$responseBody = base64_decode($responseBody['response']);
        $status = $responseBody['code'];
        return [
            'transactionId' => $paymentId,
            'status' => $status,
            'response' => $responseBody
        ];
    }



}