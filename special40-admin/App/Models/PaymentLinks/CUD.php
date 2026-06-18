<?php

namespace App\Models\PaymentLinks;


use Library\Email\Mailer;
use MongoDB\BSON\ObjectId;
use PHPMailer\PHPMailer\Exception;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws Exception
     * @throws SyntaxError
     * @throws Throwable
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function create(array|string $data): string
    {
        if(is_string($data)){
            $data = json_decode(html_entity_decode($data), true);
        }
        $orderId = parent::create($data);
        $email = $data['email'];
        $name = $data['name'];
        $amount = $data['amount'];
        $paymentLink = $this->generateLink($email, $name, $data['mobile'] ?? "", $amount, $orderId);
        parent::update($orderId, ['payment_link' => $paymentLink]);
        $this->sendPaymentLink(data:[
            'name' => $data['name'],
            'amount' => $data['amount'],
            'due_date' => $data['due_date'] ?? "",
            'payment_link' => $paymentLink,
            'purpose' => $data['purpose'],
            'email' => $email
        ]);
        return $orderId;
    }

    /**
     * @param mixed $email
     * @param string $orderId
     * @param mixed $data
     * @return void
     * @throws Exception
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws Throwable
     */
    public function sendPaymentLink(string $orderId ="",array $data= [] ): void
    {
        if(empty($data)){
            $data = (new View())->getByID($orderId);
        }
        $bodyContent = \Core\View::getHTML('email/payment-request-email.twig', $data);
        Mailer::sendEmail($data['email'], "Payment Request", $bodyContent);
    }

    /**
     * @param mixed $email
     * @param mixed $name
     * @param string $mobile
     * @param mixed $amount
     * @param string $orderId
     * @return string
     */
    private function generateLink(string $email, string $name,string $mobile, int $amount, string $orderId): string
    {
        $paymentLink = "https://www.special40.com/payments/icici/offline-payment-start-page";
        $payload = [
            "email" => $email,
            "name" => $name,
            "mobile" => $mobile,
            "amount" => $amount,
            "order_id" => $orderId
        ];
        $payload = base64_encode(json_encode($payload));
        /*$hash = md5($orderId . '|' . number_format($amount, 2, '.', '') . '|n9X7f#2g4567inb678v457mf4783hL!rV5kz$QmA@T3bW1eC^U8oY6');*/
        $hash = hash(
            'sha256',
            $orderId . '|' . number_format($amount, 2, '.', '') . '|n9X7f#2g4567inb678v457mf4783hL!rV5kz$QmA@T3bW1eC^U8oY6'
        );
        $paymentLink .= "?data=" . $payload . "&hash=" . $hash;
        return $paymentLink;
    }

}