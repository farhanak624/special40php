<?php

namespace App\Controllers\Payments;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Payments\CUD;
use Core\Controller;
use App\ResponseCodes;
use Core\View;
use Exception;
use Library\PaymentGateWays\PhiCommerce;
use Library\Tools\Debug;

class ICICI extends Controller
{
    use PublicAccess;

    /**
     * Handle the payment callback from PhiCommerce
     * @throws Exception
     */

    public function closeAction()
    {
        $this->postRequest = [
            'amount' => '',
            'respDescription' => '',
            'paymentMode' => '',
            'customerEmailID' => '',
            'addlParam2' => '',
            'responseCode' => '',
            'customerMobileNo' => '',
            'paymentSubInstType' => '',
            'merchantId' => '',
            'paymentID' => '',
            'merchantTxnNo' => '',
            'addlParam1' => '',
            'paymentDateTime' => '',
            'txnID' => ''
        ];
        $this->getRequest = [
            'amount' => '',
            'respDescription' => '',
            'paymentMode' => '',
            'customerEmailID' => '',
            'addlParam2' => '',
            'responseCode' => '',
            'customerMobileNo' => '',
            'paymentSubInstType' => '',
            'merchantId' => '',
            'paymentID' => '',
            'merchantTxnNo' => '',
            'addlParam1' => '',
            'paymentDateTime' => '',
            'txnID' => ''
        ];
        $this->validateRequest();
        $data = $this->post;
        if(empty($this->post['responseCode'])){
            $data = $this->get;
        }
        $result = (new CUD())->closeOnlineTransaction($data);
        /*$orderId = $result['orderID'] ?? '';
        $orderData = (new \App\Models\PurchasedCourses\View())->getByID($orderId);*/
        if ($result['status'] === 'success') {
            View::renderTemplate('pages/order/payment-success.twig', $result);
        } else {
            View::renderTemplate('pages/order/payment-failed.twig', $result);
        }
    }

    public function generatePaymentGatewayURLAction(){
        $this->postRequest = [
            'order' => 'required',
            'section' => '',
            'amount' => ''
        ];
        $this->validateRequest();
        $result = (new \App\Models\Payments\CUD())->start(orderId: $this->post['order'], paymentSection: $this->post['section'], amount: $this->post['amount']);
        /*Debug::dumpAndDie($result);*/
        $url = $result['redirectURL'] ;
        $tranCtx = $result['tranCtx'];
        $url .= '?tranCtx=' . $tranCtx;
        Debug::log('Payment URL ---: ' . $url, 'icici-payment.log');
        $result['redirectURL'] = $url;
        /* header("location: $url");*/
        echo static::generateResponseJson(ResponseCodes::$success['code'],$result);
    }

/*payment-start-link?orderId=" . $orderId."&paymentId=".$paymentId."&hash=".$hash*/

    public function paymentStartLinkAction(){
        $this->getRequest = [
            'orderId' => 'required',
            'amount' => 'required',
            'hash' => 'required'
        ];
        $this->validateRequest();
        $order = $this->get['orderId'];
        $amount = $this->get['amount'];
        /*$hash = md5($order . '|' . number_format($amount, 2, '.', '') . '|n9X7f#2L!rV5kz$QmA@T3bW1eC^U8oY6');*/
        $amountString = number_format($amount, 2, '.', '');
        $hash = hash(
            'sha256',
            $order . '|' . $amountString . '|n9X7f#2L!rV5kz$QmA@T3bW1eC^U8oY6'
        );
        if (!hash_equals($hash, $this->get['hash'])) {
            throw new Exception('Invalid hash', ResponseCodes::$badRequest['code']);
        }
        View::renderTemplate('pages/order/afm-india-offline-payment-link.twig', [
            'order' => $order,
            'amount' => $amount,
            'hash' => $hash
        ]);
    }
    public function paymentStartAction(){
        $this->getRequest = [
            'orderId' => 'required',
            'amount' => 'required',
            'hash' => 'required'
        ];
        $this->validateRequest();
        $order = $this->get['orderId'];
        $amount = $this->get['amount'];
        /*$hash = md5($order . '|' . number_format($amount, 2, '.', '') . '|n9X7f#2L!rV5kz$QmA@T3bW1eC^U8oY6');*/
        $hash = hash(
            'sha256',
            $order . '|' . number_format($amount, 2, '.', '') . '|n9X7f#2L!rV5kz$QmA@T3bW1eC^U8oY6'
        );
        if (!hash_equals($hash, $this->get['hash'])) {
            throw new Exception('Invalid hash', ResponseCodes::$badRequest['code']);
        }
        $orderData = (new \App\Models\PurchasedCourses\View())->getByID($order);
        $paymentId =(new \App\Models\Payments\CUD())->createPayment($order, $amount, 'online_payment', 'offline_course_first_payment')['payment_id'];
        /*$paymentData = (new \App\Models\Payments\View())->getOneByCondition(['id' =>$this->get['paymentId']]);*/
        $result = (new \App\Models\Payments\CUD())->createPaymentLink(orderId: $this->get['orderId'], amount: $amount, paymentId: $paymentId, name: $orderData['name'], mobile: $orderData['mobile'] ?? "", email: $orderData['email']);
        $paymentHistory = $orderData['payment_history'] ?? []; 
        $findHistory = false;
        if(!empty($paymentHistory)){
            foreach ($paymentHistory as $index =>$payment){
                if(empty($payment['installment_part'])){
                    continue;
                }
                if($payment['installment_part'] == 1){
                    $paymentHistory[$index]['payment_id'] = $paymentId;
                    $paymentHistory[$index]['status'] = 'payment-started';
                    $findHistory = true;
                    break;
                }
            }
        }
        if(!$findHistory) {
          $paymentHistory[] =  (new \App\Models\PurchasedCourses\CUD())->createPaymentHistory($amount, $paymentId,1);
        }
        (new \App\Models\PurchasedCourses\CUD())->update($order, [
            '$set' => [
                'payment_history' => $paymentHistory
            ]
        ]);
        /*Debug::dumpAndDie($result);*/
        $url = $result['redirectURL'] ;
        $tranCtx = $result['tranCtx'];
        $url .= '?tranCtx=' . $tranCtx;
        Debug::log('Payment URL ---: ' . $url, 'icici-payment.log');
        header("location: $url");
    }

    public function offlinePaymentStartPageAction(){
        $this->getRequest = [
            'data' => 'required',
            'hash' => 'required',
        ];
        $this->validateRequest();
        $data = json_decode(base64_decode(htmlspecialchars_decode($this->get['data'])), true);
        $amount = $data['amount'];
        $orderId = $data['order_id'];
        $hash = hash(
            'sha256',
            $orderId . '|' . number_format($amount, 2, '.', '') . '|n9X7f#2g4567inb678v457mf4783hL!rV5kz$QmA@T3bW1eC^U8oY6'
        );

        if (!hash_equals($hash, $this->get['hash'])) {
            throw new Exception('Invalid hash', ResponseCodes::$badRequest['code']);
        }
        View::renderTemplate('pages/icici-payment-start-temp.twig', [
            'data' => $data,
            'hash' => $hash
        ]);
    }

    public function paymentWithoutOrderAction(){
        $this->getRequest = [
            'data' => 'required',
            'hash' => 'required',
        ];
        $this->validateRequest();
        $data = json_decode(base64_decode(htmlspecialchars_decode($this->get['data'])), true);
        $amount = $data['amount'];
        $orderId = $data['order_id'];
        /*$hash = md5($orderId . '|' . number_format($amount, 2, '.', '') . '|n9X7f#2g4567inb678v457mf4783hL!rV5kz$QmA@T3bW1eC^U8oY6');*/
        $hash = hash(
            'sha256',
            $orderId . '|' . number_format($amount, 2, '.', '') . '|n9X7f#2g4567inb678v457mf4783hL!rV5kz$QmA@T3bW1eC^U8oY6'
        );

        if (!hash_equals($hash, $this->get['hash'])) {
            throw new Exception('Invalid hash', ResponseCodes::$badRequest['code']);
        }
        $paymentId = 'off-'.uniqid();
        (new \App\Models\PaymentLinks\CUD())->update($orderId, ['payment_id' => $paymentId]);
        $result = (new PhiCommerce())->start([
            'payment_id' => $paymentId,
            'name' => $data['name'],
            'amount' => $amount,
            'mobile' => $data['mobile'] ?? "",
            'email' => $data['email'],
            'order_id' => $orderId
        ]);
        $url = $result['url'] ;
        $tranCtx = $result['tranCtx'];
        $url .= '?tranCtx=' . $tranCtx;
        Debug::log('Payment URL ---: ' . $url, 'icici-payment-non-order.log');
        header("location: $url");
        exit();
    }

}
