<?php

namespace App\Controllers\Base;
use App\Controllers\AccessControls\UserOnly;
use App\ResponseCodes;
use Core\Controller;
use Exception;
use Library\Base\MongoDB\Reminder as ReminderClass;

class Reminder extends Controller
{

    use UserOnly;
    /**
     * @throws Exception
     */
    public function createAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
        ];
        $this->validateRequest();
        $data = json_decode(json: html_entity_decode($this->post['data']), associative: true);
        //$data['section'] =  $data['section'];
        //$data['section_id'] = $data['section_id'];
        $data['type'] = 'call_back';
        //unset($data['id']);
        $result = (new ReminderClass())->insert($data);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function getAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'section_id' => "required",
        ];
        $this->validateRequest();
        $result = (new ReminderClass())->get(Config::$sectionName,$this->post['section_id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function changeStatusAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'status' => "required"
        ];
        $this->validateRequest();
        $result = (new ReminderClass())->changeStatus($this->post['id'],$this->post['status']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

}