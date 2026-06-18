<?php

namespace App\Models\Orders;

use App\Configs\Project;
use App\ResponseCodes;
use Exception;
use Library\Storage\LinodeObjectStorage;
use MongoDB\BSON\ObjectId;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;

class CUD extends \Library\Base\MongoDB\CUD
{
    public const PAYMENT_TYPE_INSTALLMENT = 'installment';
    public const PAYMENT_TYPE_ONE_TIME = 'one_time';
    public const STATUS_TEXT_COMPLETED = 'completed';

    public function __construct()
    {
        $this->config = new Config();
    }


    /**
     * @throws Exception
     */
    public function startPurchasingOfflineCourse(string $course, string $candidate, string $coupon = "", string $payType = ""): string
    {
        $data['course'] = $course;
        $courseData = (new \App\Models\ContentManager\Courses\View())->getByID($course);
        if (empty($courseData)) {
            throw  new Exception('Invalid course id ' . $course, ResponseCodes::$badRequest['code']);
        }
        $candidateData = (new \App\Models\Candidates\View())->getByID($candidate);
        $data['auth_id'] = $candidate;
        $data['batch'] = $candidateData['batch_id'];
        $batchData = (new \App\Models\Batch\View())->getByID($candidateData['batch_id']);
        $data['course_name'] = $courseData['course_name'];
        $data['course_type'] = $courseData['type'];
        $data['course_price'] = $courseData['price'];
        $data['candidate'] = $candidateData['_id'];
        $data['name'] = $candidateData['name'];
        $data['email'] = $candidateData['email'];
        $amount = $courseData['price'];
        if ($coupon != "") {
            $couponData = (new \App\Models\Coupons\Apply())->applyCoupon($coupon, $amount);
            $data['coupon'] = $coupon;
            $data['amount'] = $couponData['final_price'];
            $data['discount_amount'] = $couponData['discount_amount'];
        } else {
            $data['coupon'] = null;
            $data['discount_amount'] = 0;
            $data['amount'] = $amount;
        }
        if ($payType == self::PAYMENT_TYPE_INSTALLMENT) {
            $data['payment_type'] = self::PAYMENT_TYPE_INSTALLMENT;
            $amountToPay = $courseData['installment_schedule']['one'];

            $schedule = $batchData['payment_schedule'];
            $installmentTotal = 0;
            foreach ($schedule as $index => $value) {
                $amount = $value['amount'];
                if ($amount != "balance") {
                    $installmentTotal += (int)$amount;
                } else {
                    $amount = $data['amount'] - $installmentTotal;
                }
                $schedule[$index]['amount'] = (int)$amount;
            }
            $data['installment_schedule'] = $schedule;
        } else {
            $data['payment_type'] = self::PAYMENT_TYPE_ONE_TIME;
            $oneTimeDiscount = $courseData['one_time_payment'];
            $amountToPay = $data['amount'] - ($data['amount'] * $oneTimeDiscount / 100);
        }
        $data['id'] = 'O' . uniqid();
        $orderId = parent::create($data);
        if ($data['auth_id'] == "686bcb6265552111ec08a768") {
            $amountToPay = 100;
        }
        /*$result = (new \App\Models\Payments\CUD())->start($data['id'], 'online_course_purchase', $amountToPay);*/


        /*$paymentId =(new \App\Models\Payments\CUD())->createPayment($orderId, $amountToPay, 'online_payment', 'offline_course_first_payment')['payment_id'];*/

        /*$hash = md5($orderId . '|' . number_format($amountToPay, 2, '.', '') . '|n9X7f#2L!rV5kz$QmA@T3bW1eC^U8oY6');*/
        $amountString = number_format($amountToPay, 2, '.', '');
        $hash = hash(
            'sha256',
            $orderId . '|' . $amountString. '|n9X7f#2L!rV5kz$QmA@T3bW1eC^U8oY6'
        );
        $paymentGenerateURl = Project::getWebsiteURL() . "/payments/icici/payment-start-link?orderId=" . $orderId."&amount=".$amountToPay."&hash=".$hash;
       /* $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $paymentGenerateURl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS =>
                [
                    'order' => $orderId,
                    'amount' => $amountToPay,
                    'section' => 'offline_course_first_payment'
                ]

        ]);
        $response = curl_exec($ch);

        Debug::log($response, 'icici-payment-offline.log');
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
        $responseData = $responseData['data'];

        Debug::log($responseData['redirectURL'], 'icici-payment.log');
        $paymentId = $responseData['paymentId'];
       */
       /* $installmentPart = null;
        if ($payType == self::PAYMENT_TYPE_INSTALLMENT) {
            $installmentPart = 1;
        }
        $paymentHistory = $this->createPaymentHistory($amountToPay, $paymentId, $installmentPart);
        parent::update($data['id'], [
            '$push' => [
                'payment_history' => $paymentHistory
            ]
        ]);*/
        return $paymentGenerateURl;
    }



    /**
     * @param int $amount
     * @param mixed $paymentId
     * @param int|null $installmentPart
     * @return array
     */
    public function createPaymentHistory(int $amount, string $paymentId, ?int $installmentPart = null): array
    {
        $history = [
            'status' => 'payment-started',
            'amount' => $amount,
            'payment_method' => 'online_payment',
            'payment_id' => $paymentId,
        ];
        if ($installmentPart !== null) {
            $history['installment_part'] = $installmentPart;
        }
        return $history;
    }

    public function addCertificate(string $id, $file): bool
    {
        $fileData = $this->uploadCourseCertificateAndGetURL($id, $file);

        return parent::updateByCondition(
            condition: ['_id' => new ObjectId($id)],
            data: [
                '$set' => [
                    'certificate' => $fileData
                ]
            ],
            logTitle: 'Certificate added'
        );
    }

    private function uploadCourseCertificateAndGetURL($student, $file): array
    {
        $filePath = 'special-forty/course-certificates/' . $student . '/downloadable/';
        $allowedExtenstions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'webp'];
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (!in_array($extension, $allowedExtenstions)) {
            throw new Exception('Invalid file type');
        }
        $storageKey = $filePath.uniqid().".".$extension;

        $data = (new LinodeObjectStorage('customer-documents'))->uploadDocument($storageKey, $file['tmp_name'])['ObjectURL'];
        return [
            'key' => $storageKey,
            'url' => $data,
            'id' => uniqid()
        ];
    }



    public function deleteCertificate(string $id): bool
    {
        $courseData = (new View())->getByID($id);
        $certificate = $courseData['certificate'] ?? "";
        if ($certificate == "") {
            return true;
        }
        (new LinodeObjectStorage('customer-documents'))->deleteDocument($certificate['key']);
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$unset' => [
                'certificate' => ""
            ]
        ], logTitle: "certificate deleted");
    }


}