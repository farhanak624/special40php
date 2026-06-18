<?php

namespace App\Controllers\AccessControls;

use App\Config;
use App\Configs\Project;
use App\Models\Common\Cache\Local;
use App\Models\Common\JWTWrapper;
use App\Models\Properties\View;
use App\ResponseCodes;

trait API
{

    function before()
    {

    }

    function after()
    {

    }

    /**
     * @throws \Exception
     */
    public function __construct()
    {
        parent::__construct();
        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? "";
        $applicationStage = Project::$production ? "prod" : "dev";
        if ($apiKey != Project::$apiToken[$applicationStage]) {
            throw new \Exception("Invalid Request", ResponseCodes::$badRequest['code']);
        }
        $_POST = json_decode(file_get_contents('php://input'), true);
    }

}
