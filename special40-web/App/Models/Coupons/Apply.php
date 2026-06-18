<?php

namespace App\Models\Coupons;

use App\Models\Coupons\Config;
use App\Models\Coupons\View;
use App\ResponseCodes;
use Exception;
use Library\Tools\Debug;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\Regex;

class Apply
{

    /**
     * @throws Exception
     */
    public function applyCoupon(string $coupon, string $amount): array
    {
        $couponData = (new View())->getOneByCondition([
            'code' => new Regex($coupon, 'i'),
        ]);
        if (!$couponData) {
            throw new Exception("Coupon not found", ResponseCodes::$notFound['code']);
        }
        if ($couponData['status'] !== Config::$status['active']) {
            throw new Exception("Coupon is not active", ResponseCodes::$badRequest['code']);
        }
        $amount = (int)$amount;
        $type = $couponData['discount_type'];
        $discount = (int)$couponData['discount'];
        /*Debug::dumpAndDie([
            'couponData' => $couponData,
            'amount' => $amount,
            'type' => $type,
            'discount' => $discount
        ]);*/
        if($type === 'percentage') {
            $discountAmount = ($amount * $discount) / 100;
        } elseif ($type === 'fixed') {
            $discountAmount = $discount;
        } else {
           throw new Exception("Invalid discount type",ResponseCodes::$badRequest['code']);
        }
        return [
            'discount_amount' => $discountAmount,
            'final_price' => $amount - $discountAmount
        ];
    }


}