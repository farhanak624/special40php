<?php

namespace App\Controllers\ApplicationForms;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Authentication;
use App\Models\Candidates\Application;
use App\Models\Tests\CUD;
use App\ResponseCodes;
use Core\View;
use Exception;
use Library\Tools\Debug;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;


class Index extends \Core\Controller {

    use PublicAccess;

    /**
     * @throws SyntaxError
     * @throws Throwable
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function specialFortyAction(): void
    {
        $this->getRequest = [
            'id' => ''
        ];
        $this->validateRequest();
        View::renderTemplate('pages/application-forms/sf-application.twig',['candidate_id' => $this->get['id']]);
    }


    /**
     * @throws Exception
     */
    public function uploadAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => 'required',
            'data' => 'required-json'
        ];
        $this->filesRequest = [
            'aadhaar' => 'required',
            'address_proof' => 'required',
            'graduation_certificate' => 'required',
            'photo' => 'required',
        ];
        $this->validateRequest();
        $data = (new Application())->uploadApplication($this->post['id'], $this->post['data'], $this->files);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }
}    