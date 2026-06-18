<?php

namespace App\Controllers\Base;

use App\Controllers\AccessControls\UserOnly;
use App\ResponseCodes;
use Core\Controller;
use Exception;
use Library\Base\MongoDB\Notes as NotesClass;

class Notes extends Controller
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
        $result = (new NotesClass())->insert($this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }
    
}