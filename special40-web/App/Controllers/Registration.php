<?php

namespace App\Controllers;

use App\Controllers\AccessControls\PublicAccess;
use App\Configs\Models\Customers\CUD;
use App\ResponseCodes;
use Core\View;
use Throwable;

class Registration extends \Core\Controller
{
    use PublicAccess;

    /**
     * @throws \Exception
     */
    public function indexAction()
    {
        View::renderTemplate(template: "authentication/registration.twig");

    }

    /**
     * @throws Throwable
     */
    public function startAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required-json'
        ];
        $this->validateRequest();
        $result = (new \App\Models\Authentication\Registration())->startRegistration($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    public function completeAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required-json'
        ];
        $this->validateRequest();
        $result = (new \App\Models\Authentication\Registration())->completeRegistration($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws \Exception
     */
    public function registerFormAction()
    {
        static::$ajaxRequest = true;
        $this->postArray = [
            'data' => 'required-json'
        ];
        $this->validateRequest();
        $result = (new CUD())->upload($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);
    }



}