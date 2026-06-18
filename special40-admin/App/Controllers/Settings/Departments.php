<?php

namespace App\Controllers\Settings;

use App\Controllers\AccessControls\UserOnly;
use App\Models\Settings\Departments\CUD;
use App\Models\Settings\Departments\View;
use App\ResponseCodes;
use Core\Controller;

class Departments extends Controller
{
    use UserOnly;

    /**
     * @throws \Exception
     */
    public function uploadAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'data' => "required",
        ];
        $this->validateRequest();
        $data = (new CUD())->upload($this->post['id'], $this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }


    /**
     * @throws \Exception
     */
    public function getPrivilegesAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'department' => "required",
            'designation' => "required",
        ];
        $this->validateRequest();
        $data = (new View())->getPrivileges($this->post['department'], $this->post['designation']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

    /**
     * @throws \Exception
     */
    public function getDesignationsAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'department' => "required",
        ];
        $this->validateRequest();
        $data = (new View())->getDesignations($this->post['department']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

}