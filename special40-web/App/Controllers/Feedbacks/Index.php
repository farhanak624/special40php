<?php

namespace App\Controllers\Feedbacks;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Feedbacks\CUD;
use App\ResponseCodes;
use Core\View;
use Exception;


class Index extends \Core\Controller {

    use PublicAccess;

    /**
     * @throws Exception
     * @throws \Throwable
     */

    public function indexAction()
    {
       View::renderTemplate('pages/feedback-form.twig');
    }

    /**
     * @throws Exception
     */
    public function createAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->insert($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$result);
    }
    
}    