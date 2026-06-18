<?php
namespace App\Controllers\Base;

use App\Controllers\AccessControls\UserOnly;
use App\ResponseCodes;
use Core\Controller;
use Exception;
use Library\Base\MongoDB\Followups as FollowupClass;

class Followups extends Controller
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
        $result = (new FollowupClass())->insert($this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function rescheduleAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new FollowupClass())->reschedule($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function doneAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new FollowupClass())->meetingDone($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function cancelAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new FollowupClass())->cancelled($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


}