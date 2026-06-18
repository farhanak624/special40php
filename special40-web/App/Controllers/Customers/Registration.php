<?php

namespace App\Controllers\Customers;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Customers\CUD;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Random\RandomException;
use Throwable;


class Registration extends Controller {

    use PublicAccess;

    /**
     * @throws Throwable
     * @throws RandomException
     */
    public function  startAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required-json'
        ];
        $this->validateRequest();
        $result = (new CUD())->startRegistration($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$result);
    }

    /**
     * @throws Throwable
     * @throws RandomException
     */
    public function  completeAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required-json'
        ];
        $this->validateRequest();
        $result = (new CUD())->completeRegsitration($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$result);
    }

}
