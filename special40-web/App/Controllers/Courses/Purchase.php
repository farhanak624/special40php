<?php

namespace App\Controllers\Courses;

use App\Controllers\AccessControls\UserOnly;
use App\Models\PurchasedCourses\CUD;
use Core\Controller;
use Core\View;
use Library\Tools\Debug;

class Purchase  extends Controller
{

   use UserOnly;

    public function startAction()
    {
        $this->getRequest = [
            'course' => 'required',
            'coupon' => '',
            'pay_type' => ''
        ];
        $this->validateRequest();

        $result = (new CUD())->startPurchasing($this->get['course'],$this->get['coupon'],$this->get['pay_type']
        );
        /*Debug::dumpAndDie($result);*/
        $url = $result['redirectURL'] ;
        $tranCtx = $result['tranCtx'];
        $url .= '?tranCtx=' . $tranCtx;
        Debug::log('Payment URL: ' . $url, 'icici-payment.log');
        header("location: $url");
    }


    public function paySecondInstallmentAction()
    {
        $this->getRequest = [
            'order' => 'required',
        ];
        $this->validateRequest();

        $result = (new CUD())->startInstallmentPartPayment($this->get['order'],'two');
        /*Debug::dumpAndDie($result);*/
        $url = $result['redirectURL'] ;
        $tranCtx = $result['tranCtx'];
        $url .= '?tranCtx=' . $tranCtx;
        Debug::log('Payment URL: ' . $url, 'icici-payment.log');
        header("location: $url");
    }


}
