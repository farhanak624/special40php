<?php

namespace App\Controllers\Leads;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Leads\Config;
use App\Models\Leads\CUD;
use App\Models\Leads\Export;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Base\MongoDB\Followups;
use Library\Base\MongoDB\Logger;
use Library\Base\MongoDB\Notes;
use Throwable;

class Workshop extends Controller
{
    use PublicAccess;

    /**
     * @throws Exception
     * @throws Throwable
     */

    public function workshopRegistrationsAction(): void
    {

        header("Access-Control-Allow-Origin: https://gst.special40.com");
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");
        header("Access-Control-Allow-Credentials: true");
        header("Content-Type: application/json; charset=UTF-8");
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        static::$ajaxRequest = true;

        $this->postRequest = [
            'data' => 'required'
        ];

        $this->validateRequest();

        $result = (new CUD())->workshopLeadsInsert($this->post['data']);

        echo static::generateResponseJson(
            ResponseCodes::$success['code'],
            $result
        );
    }

}