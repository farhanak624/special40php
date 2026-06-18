<?php

namespace App\Controllers\Students;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Students\CUD;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Tools\Debug;


class Index extends Controller {

    use PublicAccess;

    /**
     * @throws Exception
     */

    public function startRegistrationAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required-json'
        ];
        $this->validateRequest();
        $result = (new CUD())->startRegistration($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    public function createAction()
    {
        /*$_POST = json_decode(file_get_contents('php://input'),true);*/
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->insert($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$result);
    }
}