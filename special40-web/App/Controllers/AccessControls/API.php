<?php

namespace App\Controllers\AccessControls;

use App\Config;
use App\Models\Common\Cache\Local;
use App\Models\Common\JWTWrapper;
use App\Models\Properties\View;
use App\ResponseCodes;
use Exception;
use JetBrains\PhpStorm\ArrayShape;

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
        $applicationStage = Config::$production ? "prod" : "dev";
        if ($apiKey != Config::$apiToken[$applicationStage]) {
            throw new \Exception("Invalid Request", ResponseCodes::$badRequest['code']);
        }
        $_POST = json_decode(file_get_contents('php://input'), true);
    }

}
