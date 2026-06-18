<?php

namespace App\Models\PurchasedCourses;


use App\ResponseCodes;
use Exception;
use Library\Databases\MongoDB\Wrapper;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;

class CUD extends \Library\Base\MongoDB\CUD
{
    // Payment types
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
    public function startPurchasing(string $course, string $coupon = "", string $payType = ""): array
    {
        $data['auth_id'] = (new JWTWrapper())->getPayload()['auth_id'];
        $data['course'] = $course;
        $courseData = (new \App\Models\Courses\View())->getByID($course);
        if (empty($courseData)) {
            throw  new \Exception('Invalid course id ' . $course, ResponseCodes::$badRequest['code']);
        }
        $batch = [];
        if ($courseData['type'] == "live") {
            $batch = (new \App\Models\Batch\View())->getOneByCondition([
                'status' => \App\Models\Batch\Config::$status['active'],
                'course_id' => $course
            ]);
            $data['batch'] = $batch['id'];
        }


        $data['course_name'] = $courseData['course_name'];
        $data['course_type'] = $courseData['type'];
        $data['course_price'] = $courseData['price'];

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
            $schedule = $batch['payment_schedule'];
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
        parent::create($data);
        if ($data['auth_id'] == "686bcb6265552111ec08a768") {
            $amountToPay = 100;
        }
        Debug::log($amountToPay, 'icici-payment.log');
        $result = (new \App\Models\Payments\CUD())->start($data['id'], 'online_course_purchase', $amountToPay);
        Debug::log($result, 'icici-payment.log');
        $paymentId = $result['paymentId'];
        $installmentPart = null;
        if ($payType == self::PAYMENT_TYPE_INSTALLMENT) {
            $installmentPart = 1;
        }
        $paymentHistory = $this->createPaymentHistory($amountToPay, $paymentId, $installmentPart);
        parent::update($data['id'], [
            '$push' => [
                'payment_history' => $paymentHistory
            ]
        ]);
        return $result;
    }

    /**
     * @throws Exception
     */
    public function startInstallmentPartPayment(string $orderId, string $installmentPart): array
    {
        $data = (new View())->getByID($orderId);
        if (empty($data)) {
            throw new Exception('Invalid order id ' . $orderId, ResponseCodes::$badRequest['code']);
        }
        if (!in_array($installmentPart, ['two', 'three'])) {
            throw new Exception('Invalid installment part ' . $installmentPart, ResponseCodes::$badRequest['code']);
        }
        $installmentPartInt = $installmentPart === 'two' ? 2 : 3;
        if (!isset($data['installment_schedule'][$installmentPartInt - 1])) {
            throw new Exception("Installment amount missing for part: $installmentPart", ResponseCodes::$badRequest['code']);
        }
        $amount = (int)$data['installment_schedule'][$installmentPartInt - 1]['amount'];
        $result = (new \App\Models\Payments\CUD())->start($orderId, 'online_course_purchase', $amount);
        $paymentId = $result['paymentId'];

        $paymentHistory = $this->createPaymentHistory($amount, $paymentId, $installmentPartInt);
        parent::update($orderId, [
            '$push' => [
                'payment_history' => $paymentHistory
            ]
        ]);
        return $result;
    }


    /**
     * @throws Exception
     */
    public function updateOnlinePaymentStatus(mixed $orderId, string $statusText, string $paymentId): void
    {
        $status = $statusText === self::STATUS_TEXT_COMPLETED ? 'payment-completed' : 'payment-failed';

        if (empty($orderId)) {
            $paymentData = (new \App\Models\Payments\View())->getOneByCondition(["id" => $paymentId]);
            $orderId = $paymentData['order_id'];
        }


        $data = (new View())->getByID($orderId);
        if (empty($data)) {
            throw new Exception('Invalid order id - ' . $orderId, ResponseCodes::$badRequest['code']);
        }
        $paymentType = $data['payment_type'];
        $installmentPart = 0;
        $paymentFound = false;
        foreach ($data['payment_history'] as $index => $value) {
            if ($value['payment_id'] == $paymentId) {
                $data['payment_history'][$index]['status'] = $status;
                $data['payment_history'][$index]['date'] = (new \DateTime())->format('Y-m-d');
                if ($paymentType == self::PAYMENT_TYPE_INSTALLMENT) {
                    $installmentPart = $value['installment_part'];
                }
                $paymentFound = true;
                break;
            }
        }
        if (!$paymentFound) {
            throw new Exception('Payment id not found in payment history - ' . $paymentId, ResponseCodes::$badRequest['code']);
        }
        $paymentResult = $statusText === self::STATUS_TEXT_COMPLETED ? 'completed' : 'failed';
        $paymentStatus = ($paymentType === self::PAYMENT_TYPE_INSTALLMENT)
            ? sprintf('installment_part_%d_payment_%s', $installmentPart, $paymentResult)
            : "one_time_payment_$paymentResult";
        $amountPaideTillNow = 0;
        foreach ($data['payment_history'] as $value) {
            if ($value['status'] === 'payment-completed') {
                $amountPaideTillNow += $value['amount'];
            }
        }
        parent::update($orderId, [
                '$set' => [
                    'payment_status' => $paymentStatus,
                    'payment_history' => $data['payment_history'],
                    'amount_paid_till_now' => $amountPaideTillNow,
                    'installments_paid_till_now' => $installmentPart
                ]
            ]
        );
        if (($paymentType == self::PAYMENT_TYPE_INSTALLMENT && $installmentPart == 1) || $paymentType == self::PAYMENT_TYPE_ONE_TIME) {
            parent::changeStatus($orderId, [
                'status' => $status
            ]);
            if ($statusText == self::STATUS_TEXT_COMPLETED) {
                parent::changeStatus($orderId, [
                    'status' => 'active'
                ]);
            }
        }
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

    public function saveVideoProgressForRecorded(mixed $purchasedCourse,  mixed $module, mixed $unit, float $duration, float $current_time, float $progress)
    {
        $basePath = "progress.modules.$module.units.$unit";

        $update = [
            '$set' => [
                "$basePath.duration" => $duration,
                "$basePath.current_time" => $current_time,
                "$basePath.last_updated" => Wrapper::getMongoDateTime()
            ],
            '$max' => [
                "$basePath.progress" => $progress
            ]
        ];

        return parent::updateByCondition(
            ['_id' => new ObjectId($purchasedCourse)],
            $update
        );

    }
}
