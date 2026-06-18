<?php

namespace App\Controllers\Payments;

use App\Controllers\AccessControls\UserOnly;
use App\Models\PaymentLinks\Config;
use App\Models\PaymentLinks\CUD;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Base\MongoDB\Followups;
use Library\Base\MongoDB\Logger;
use Library\Base\MongoDB\Notes;
use Library\Tools\Debug;
use Throwable;

class OfflinePaymentLink extends Controller
{
    use UserOnly;

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function indexAction(): void
    {
        $this->privileges = [
            'payments' => 'view-all'
        ];

      $this->getRequest = [
            'filter' => "",
            'page' => "",
            'search' => "",
            'limit' => ''
        ];
        $this->validateRequest();
        $data = (new \App\Models\PaymentLinks\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/payments/offline/index.twig', $data);
    }
    public function addAction(): void
    {
        $this->privileges = [
            'payments' => 'add'
        ];
        View::renderTemplate('pages/payments/offline/create.twig');
    }

    /**
     * @throws Exception
     */
    public function createAction(): void
    {

        $this->privileges = [
            'payments' => 'add'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new CUD())->create($this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


    public function sendEmailAction(): void
    {
        $this->privileges = [
            'payments' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        (new CUD())->sendPaymentLink($this->get['id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], true);
    }


}