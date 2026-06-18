<?php

namespace App\Controllers\ContentManager\Course;

use App\Controllers\AccessControls\UserOnly;
use App\Models\ContentManager\Courses\CUD;
use App\ResponseCodes;

class Modules extends \Core\Controller
{

    use UserOnly;

    /**
     * @throws \Exception
     */
    public function createAction(){
        static::$ajaxRequest= true;
        $this->postRequest = [
            'data' => "required-json",
            'course' => 'required',
        ];
        $this->validateRequest();
        $data = (new CUD())->addModule(id: $this->post['course'], data: $this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

    /**
     * @throws \Exception
     */
    public function updateAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
            'course' => 'required',
            'module' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->updateModule(id: $this->post['course'], moduleId: $this->post['module'], data: $this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

    /**
     * @throws \Exception
     */
    public function deleteAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'module' => 'required',
            'course' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->deleteModule(id: $this->post['course'], moduleId: $this->post['module']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

}