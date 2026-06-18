<?php

namespace App\Controllers;

use App\Controllers\AccessControls\PublicAccess;
use App\ResponseCodes;
use Core\Controller;
use Exception;
use Library\Tools\JWTWrapper;

class Authentication extends Controller
{

    use PublicAccess;


    /**
     * @throws Exception
     */
    public function logOutAction()
    {
        (new \App\Models\Authentication\Authentication())->logOut('student');
        header('Location:/');
    }

    public function checkLoginStatusAction()
    {
       $result =  JWTWrapper::checkUserLoginStatus();
       echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }



    /**
     * @throws Exception
     */
    public function loginWithOTPAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            "email" => "required-email",
            "otp" => "required"
        ];
        $this->validateRequest();
        $result = (new \App\Models\Authentication\Authentication())->loginWithOTP('email',$this->post['email'], $this->post['otp']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function sendLoginOTPAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            "email" => "required-email"
        ];
        $this->validateRequest();
        $result = (new \App\Models\Authentication\Authentication())->sendEmailOTPForLogin($this->post['email']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }



}
