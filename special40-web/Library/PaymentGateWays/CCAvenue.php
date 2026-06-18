<?php

namespace Library\PaymentGateWays;



use Library\API\PaymentGateWays\ArrayShape;

class CCAvenue  {

    public function encrypt(string $plainText, string $key): string
    {
        $key = $this->hexToBin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        return bin2hex($openMode);
    }

    public function decrypt(string $encryptedText, string $key): bool|string
    {
        $key = $this->hexToBin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $encryptedText = $this->hexToBin($encryptedText);
        return openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
    }


    public function pkcs5_pad(string $plainText, string $blockSize): string
    {
        $pad = $blockSize - (strlen($plainText) % $blockSize);
        return $plainText . str_repeat(chr($pad), $pad);
    }


    private function hexToBin(string $hexString): string
    {
        $length = strlen($hexString);
        $binString = "";
        $count = 0;
        while ($count < $length) {
            $subString = substr($hexString, $count, 2);
            $packedString = pack("H*", $subString);
            if ($count == 0) {
                $binString = $packedString;
            } else {
                $binString .= $packedString;
            }

            $count += 2;
        }
        return $binString;
    }


    /**
     * @param array $data
     * @return array
     * [
     * 'order_id' => $transactionId,
     * 'merchant_param1' => $orderId,
     * //'tid' => ltrim($paymentID, 'LT'),
     * 'amount' => $amount,
     * 'currency' => 'INR',
     * 'language' => 'EN',
     * 'customer_identifier' => $mobile,
     * 'integration_type' => 'iframe_normal',
     * 'billing_name' => $name,
     * 'billing_address' => $data['shipping_address']['address'],
     * 'billing_city' => $data['shipping_address']['city'],
     * 'billing_state' => $data['shipping_address']['state'] ?? '',
     * 'billing_zip' => $data['shipping_address']['pincode'],
     * 'billing_country' => $data['shipping_address']['country'] ?? 'India',
     * 'billing_tel' => $data['shipping_address']['mobile'] ??  "",
     * 'billing_email' => $data['shipping_address']['email'] ??  ""
     * ]
     */

    public function start(array $data = [
        'order_id' => '',
        'merchant_param1' => '',
        'amount' => '',
        'currency' => 'INR',
        'language' => 'EN',
        'customer_identifier' => '',
        'integration_type' => 'iframe_normal',
        'billing_name' => '',
        'billing_address' => '',
        'billing_city' => '',
        'billing_state' => '',
        'billing_zip' => '',
        'billing_country' => 'India',
        'billing_tel' => '',
        'billing_email' => ''
    ]): array
    {
        $credentials = \App\Configs\API\PaymentGateways\CCAvenue::getConfig();
        $data['merchant_id'] = $credentials['merchantID'];
        $data['redirect_url'] = $credentials['redirectURL'];
        $data['cancel_url'] = $credentials['cancelURL'];
        $merchantData = "";
        foreach ($data as $key => $value) {
            $merchantData .= $key . '=' . $value . '&';
        }
        $encrypted_data = $this->encrypt($merchantData, $credentials['workingKey']);
        return [
            'link' => $credentials['paymentLink'],
            'encrypted_data' =>$encrypted_data,
            'access_code' => $credentials['accessCode'],
            'data' => $merchantData,
            'merchant_id' => $credentials['merchantID']
        ];
    }

    #[ArrayShape(['transactionId' => "string", 'orderID' => "string", 'response' => "array", 'status' => "string"])]
    public function close(): array
    {
        $postData = $_POST;
        if (empty($postData)) {
            $postData = json_decode(file_get_contents('php://input'), true);
        }
        $encResp = json_encode($postData);
        $encResponse = json_decode(htmlspecialchars_decode($encResp),true)['encResp'];
        $credentials = \App\Configs\API\PaymentGateways\CCAvenue::getConfig();
        //$encResponse = \htmlspecialchars_decode($encResp);
        $receivedString = $this->decrypt($encResponse, $credentials['workingKey']);
        $decryptValues = explode('&', $receivedString);
        $orderStatus = $this->getStatusFromResponse($decryptValues);
        $formattedResponse = [];
        $dataSize = sizeof($decryptValues);
        for ($i = 0; $i < $dataSize; $i++) {
            $information = explode('=', $decryptValues[$i]);
            $formattedResponse[$information[0]] = $information[1];
        }
        $orderStatus = strtolower($orderStatus);

        if ($orderStatus == "success" || $orderStatus == "aborted" || $orderStatus == "failure") {
            if($orderStatus == "success") {
                $orderStatus = "PAYMENT_SUCCESS";
            }
            if($orderStatus == "aborted") {
                $orderStatus = "PAYMENT_ABORTED";
            }
            if($orderStatus == "failure") {
                $orderStatus = "PAYMENT_FAILED";
            }
            return [
                'transactionId' =>  $formattedResponse['order_id'],
                'orderID' => $formattedResponse['merchant_param1'] ?? "",
                'response' => $formattedResponse,
                'status' => $orderStatus
            ];
        } else {
            return [
                'transactionId' =>  $formattedResponse['order_id'],
                'orderID' => $formattedResponse['merchant_param1'] ?? "",
                'response' => $formattedResponse,
                'status' => 'failed'
            ];
            //throw new \exception("Illegal transaction Response Data" . \json_encode($decryptValues), 110);
        }
    }

    private function getStatusFromResponse(array $decryptValues): string
    {
        $status = "";
        $dataSize = sizeof($decryptValues);
        for ($i = 0; $i < $dataSize; $i++) {
            $information = explode('=', $decryptValues[$i]);
            if ($i == 3)
                $status = $information[1];
        }
        return $status;
    }

    public function capturePayment(string $paymentID,string $referenceNumber,int $amount): array|string
    {
        $credentials = \App\Configs\API\PaymentGateways\CCAvenue::getConfig();
        //$merchantData = json_encode(['order_List' => [['reference_no' =>$referenceNumber,'amount' => $amount,'order_id'=>$paymentID]]]);
        $merchantData = json_encode(['order_no'=>$paymentID]);
        $encryptedData = $this->encrypt($merchantData, $credentials['workingKey']);
        $postData = 'enc_request='.$encryptedData.'&access_code='.$credentials['accessCode'].'&request_type=JSON&response_type=JSON&command=orderStatusTracker&version=1.2';
        //$postData = 'amount='.$amount.'&reference_no='.$referenceNumber.'&access_code='.$this->accessCode.'&command=confirmOrder&request_type=JSON&response_type=JSON&enc_request='.$encryptedData;
        //return $postData;
        $ch = \curl_init();
        curl_setopt($ch, CURLOPT_URL, $credentials['captureURL']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER,['Content-Type: application/x-www-form-urlencoded']) ;
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        $result = curl_exec($ch);
        curl_close($ch);
        $responseJSON = '';
        $information = \explode('&', $result);
        $dataSize = sizeof($information);
        for ($i = 0; $i < $dataSize; $i++) {
            $info_value = \explode('=', $information[$i]);
            if ($info_value[0] == 'enc_response') {
                $responseJSON = $this->decrypt(trim($info_value[1]), $credentials['workingKey']);
            }
        }
        $response = json_decode($responseJSON,true);
        if(isset($response['order_status']) && $response['order_status'] == 'Shipped'){
            return [
                'status' => true,
                'payload' => $response
            ];
        }else{
            return [
                'status' => false,
                'payload' => $response
            ];
        }
    }

}