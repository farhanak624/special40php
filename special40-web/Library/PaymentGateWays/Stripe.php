<?php

namespace Library\PaymentGateWays;

use App\Config;
use App\Configs\Project;
use Exception;
use Stripe\Checkout\Session;
use Stripe\Event;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

class Stripe
{

    private string $successURL = "/payment/success";
    private string $cancelURL = "/payment/cancel";
    private string $currency;
    private string $country;

    public function __construct($country = "other", $currency = "aed")
    {
        $website = Project::getProjectURL();
        $this->successURL = $website . $this->successURL;
        $this->cancelURL = $website . $this->cancelURL;
        $this->currency = $currency;
        $this->country = $country;
        \Stripe\Stripe::setApiKey(\App\Configs\API\PaymentGateways\Stripe::getConfig()['api_key']);
    }

    /**
     * @throws ApiErrorException
     */
    public function start(array $data = [
        'amount' => 0,
        'order' => '',
        'transactionId' => ''
    ]): array
    {
        $amount = $data['amount'];
        $order = $data['order'];
        $transactionId = $data['transactionId'];
        // header("Location:" . $session['url']);
        $amount = $amount * 100;
        $session = Session::create(['payment_method_types' => ['card'],
            'mode' => 'payment' /*'live*/,
            'line_items' => [['price_data' => ['unit_amount' => $amount,
                'currency' => $this->currency,
                'product_data' => ['name' => $order],],
                'quantity' => 1,]],
            'success_url' => $this->successURL . "?id=" . $transactionId,
            'cancel_url' => $this->cancelURL . "?id=" . $transactionId,
            'client_reference_id' => $transactionId]);
        return $session->toArray();
    }

    /**
     * @throws Exception
     */
    public function close()
    {
        $endpoint_secret = \App\Configs\API\PaymentGateways\Stripe::getConfig()['webhook_secret'];
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
        try {
            $event = Webhook::constructEvent(
                $payload, $sig_header, $endpoint_secret
            );
            //throw new Exception($event->type, 500);
            switch ($event->type) {
                case 'checkout.session.async_payment_failed':
                    $session = $event->data->object;
                    $returnData = [
                        "status" => "failed",
                        "reason" => $session->payment_intent->last_payment_error->message,
                        'event_type' => $event->type,
                        "transaction_id" => $session->client_reference_id,
                        'response' => $session
                    ];
                    break;
                case 'checkout.session.completed':
                case 'checkout.session.async_payment_succeeded':
                    $session = $event->data->object;
                    $returnData = [
                        "status" => "success",
                        'event_type' => $event->type,
                        "transaction_id" => $session->client_reference_id,
                        'response' => $session
                    ];
                    break;
                case 'checkout.session.expired':
                    $session = $event->data->object;
                    $returnData = [
                        "status" => "failed",
                        "reason" => "Session Expired",
                        'event_type' => $event->type,
                        "transaction_id" => $session->client_reference_id,
                        'response' => $session
                    ];
                    break;
                default:
                    $returnData = [
                        "status" => "failed",
                        "reason" => "Received unknown event type",
                        'event_type' => $event->type,
                        'response' => $event,
                        "transaction_id" => $event->data->object->client_reference_id,
                    ];
                    break;
            }
            return $returnData;
        } catch (\UnexpectedValueException|SignatureVerificationException $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    public
    function checkStatus($checkoutSessionId)
    {
        $session = \Stripe\Checkout\Session::retrieve($checkoutSessionId);
        return $session->status;
    }
}


