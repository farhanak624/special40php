<?php

namespace App\Models\Payments;


use App\Configs\Project;
use App\ResponseCodes;
use Exception;
use Library\PaymentGateWays\PhiCommerce;
use Library\PaymentGateWays\Razorpay;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


    /**
     * @throws Exception
     */
    public function start($orderId, $paymentSection, $amount)
    {
        if(JWTWrapper::checkUserLoginStatus()){
            $user = JWTWrapper::getPayload();
        }else{
            $user = [];
            $orderData = (new \App\Models\PurchasedCourses\View())->getByID($orderId);
            $user['email'] = $orderData['email'] ?? "";
            $user['name'] = $orderData['name'] ?? "";
        }

        $paymentId = $this->createPayment(orderId: $orderId, amount: $amount, paymentMethod: "online_payment", paymentSection: $paymentSection)['payment_id'];
        return $this->createPaymentLink($orderId, $amount, $paymentId, $user['name'] ?? "", $user['mobile'] ?? "", $user['email'] ?? "");

    }


    public function createPaymentLink(string $orderId, int $amount, string $paymentId, string $name = "", string $mobile = "", string $email = ""): array
    {
        try {
            $paymentGateway = new PhiCommerce();
            $paymentGatewayResponse = $paymentGateway->start([
                'payment_id' => $paymentId,
                'amount' => $amount,
                'name' => $name,
                'mobile' => $mobile,
                'email' => $email,
                'order_id' => $orderId
            ]);
        } catch (Exception $e) {
            Debug::log('Error in paymentGateway->start: ' . $e->getMessage(), 'icici-payment.log');
            throw new Exception('Error in paymentGateway->start: ' . $e->getMessage());
        }
        $this->insertPaymentLinkCreationResponse($paymentId, $paymentGatewayResponse, 'ICICI');
        /*(new \App\Models\PurchasedCourses\CUD())->updateOrderWithPaymentId($orderId, $paymentId);*/
        return $paymentGatewayResponse;
    }


    /**
     * @throws Exception
     */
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

    /**
     * @throws Exception
     */
    public function closeOnlineTransaction(array $response): array
    {
        $status = Config::$status['failed'];
        $statusText = "failed";
        $icici = new PhiCommerce();
        $iciciData = $icici->close($response);
        $responseData = $iciciData['response'];
        $paymentId = $iciciData['paymentId'];
        $orderId = $iciciData['orderID'];
        if ($iciciData['status'] == "success") {
            $status = Config::$status['completed'];
            $statusText = "completed";
        }
        if(str_contains($paymentId, 'off-')){
            (new \App\Models\PaymentLinks\CUD())->updateOnlinePaymentStatus($orderId, $statusText,$responseData);
            return $iciciData;
        }
        $this->updateOnlinePaymentGatewayResponse($paymentId, $status, $responseData);
        /*$paymentData = (new View())->getOneByCondition(["id" => $paymentId]);*/
        (new \App\Models\PurchasedCourses\CUD())->updateOnlinePaymentStatus($orderId, $statusText,$paymentId);
        $paymentData = (new View())->getOneByCondition(["id" => $paymentId]);
        $section = $paymentData['payment_section'];
        if($section == 'offline_course_first_payment' && $iciciData['status'] == "success"){
            $orderData = (new \App\Models\PurchasedCourses\View())->getByID($orderId);
            $candidate = $orderData['candidate'];
            (new \App\Models\Candidates\CUD())->changeStatus($candidate,json_encode([
                'status' => 'payment-completed'
            ]));
        }
        return $iciciData;
    }

    /**
     * @throws Exception
     */
    public function insertPaymentLinkCreationResponse(string $paymentId, array $responseData, string $gateway, string $gatewayId = ""): void
    {

        $updateData = [
            "payment_gateway_connection_request_response" => $responseData,
            "payment_gateway_id" => $gatewayId,
            "payment_gateway" => $gateway
        ];

        parent::updateByCondition(["id" => $paymentId], $updateData);
    }

    private function createPaymentId(): string
    {
        return (string) new ObjectId();
    }

    /**
     * @throws Exception
     */
    private function updateOnlinePaymentGatewayResponse(string $paymentId, int $status, array $responseData): void
    {
        $updateData = [
            '$set' => [
                "status" => $status
            ],
            '$push' => [
                "payment_gateway_payment_status_response" => $responseData
            ]
        ];
        /* Debug::dumbAndDie($updateData,false);*/
        parent::updateByCondition(["id" => $paymentId], $updateData);
    }

}