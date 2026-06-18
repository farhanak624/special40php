<?php

namespace App\Controllers\Users;

use App\Controllers\AccessControls;
use App\Models\Students\CUD;
use App\ResponseCodes;
use Core\View;
use DateTime;
use Exception;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;


class Index extends \Core\Controller
{

    use AccessControls\UserOnly;



    public function profileAction()
    {
        $user = (new \App\Models\Students\View())->getByID((new JWTWrapper())->getPayload()['id']);
        View::renderTemplate('pages/user/profile.twig',[
            'user' => $user
        ]);
    }
    public function uploadAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => 'required',
            'data' => 'required-json'
        ];
        $this->filesRequest = [
            'aadhaar' => 'required',
            'sslc' => 'required',
            'plus_two' => 'required',
            'graduation' => 'required',
            'photo' => 'required',
        ];
        $this->validateRequest();
        $data = (new CUD())->uploadCertificateData($this->post['id'], $this->post['data'], $this->files);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }



    public function reUploadAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id'   => 'required',
            'data'  => 'required-json'
        ];

        $this->filesRequest = [
            'aadhaar' => '',
            'sslc' => '',
            'plus_two' => '',
            'graduation' => '',
            'photo' => '',
        ];
        $this->validateRequest();
        $data = (new CUD())->reUploadCertificateData($this->post['id'], $this->post['data'], $this->files);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }



}

