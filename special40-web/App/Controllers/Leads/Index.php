<?php

namespace App\Controllers\Leads;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Leads\CUD;
use App\ResponseCodes;
use Exception;
use Library\Tools\Debug;


class Index extends \Core\Controller
{

    use PublicAccess;

    /**
     * @throws Exception
     */
    public function createAction()
    {
        /*$_POST = json_decode(file_get_contents('php://input'),true);*/
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->insert($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    public function landingPageCreateAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->landingPageInsert($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    public function afmGulfLandingPageCreateAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->afmGulfLandingPageInsert($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


    public function metaAction()
    {
        /*Debug::log(json_encode([
            'post' => $_POST,
            'get' => $_GET,
            'server' => $_SERVER,
            'request' => $_REQUEST
        ]),'meta.log');*/
        self::$ajaxRequest = true;
        $this->postRequest = [
            'full_name' => 'required',
            'phone_number' => '',
            'email' => '',
            'city' => '',
            'qualification' => '',
            'platform' => '',
            'preferred_time' => '',
            'details_wanted_to_share_before_call' => ''
        ];
        $this->validateRequest();
        (new CUD())->insertMetaLeads($this->post);
        echo static::generateResponseJson(ResponseCodes::$success['code'], true);
    }


}