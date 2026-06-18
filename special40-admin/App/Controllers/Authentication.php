<?php

namespace App\Controllers;

use App\Controllers\AccessControls\PublicAccess;
use App\ResponseCodes;
use Core\View;
use Exception;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class Authentication extends \Core\Controller
{

    use PublicAccess;


    /**
     * @throws Exception
     */
    public function logOutAction(): void
    {
        (new \App\Models\Authentication\Authentication())->logOut('user');
        header('Location:/');
    }

    /**
     * @throws Exception
     */
    public function loginFormSubmitAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            "email" => "required-email",
            "password" => "required",
        ];
        $this->validateRequest();
        $result = (new \App\Models\Authentication\Authentication())->login($this->post['email'], $this->post['password']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Throwable
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function loginAction(): void
    {
        View::renderTemplate('authentication/login.twig');
    }


    public function forgotPasswordAction(): void
    {
        View::renderTemplate('authentication/forgot-password.twig');
    }


    /**
     * @throws Exception
     */
    public function sendOTPForForgotPasswordAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            "email" => "required-email"
        ];
        $this->validateRequest();
        $result = (new \App\Models\Authentication\Authentication())->sendOTPForForgotPassword($this->post['email']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


    /**
     * @throws Exception
     */
    public function resetForgotPasswordAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            "email" => "required-email",
            "otp" => "required",
            "password" => "required",
        ];
        $this->validateRequest();
        $result = (new \App\Models\Authentication\Authentication())->forgotPasswordResetPassword($this->post['email'], $this->post['otp'], $this->post['password']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }



}
