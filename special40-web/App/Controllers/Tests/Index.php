<?php

namespace App\Controllers\Tests;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Tests\CUD;
use App\ResponseCodes;
use Core\View;
use Exception;
use Library\Tools\Debug;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;


class Index extends \Core\Controller {

    use PublicAccess;

    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function testAction()
    {
        $this->getRequest = [
            'test' => 'required'
        ];
        $this->validateRequest();
        $data = (new \App\Models\Tests\View())->getByID($this->get['test']);

        View::renderTemplate('pages/tests/test.twig',$data);
    }

    /**
     * @throws Exception
     */
    public function testSubmitAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();

        $data = (new \App\Models\TestResults\CUD())->create($this->post['data']);
       echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }



}    