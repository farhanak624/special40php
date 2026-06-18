<?php

namespace App\Controllers\AccessControls;


use App\Configs\Authentication;
use App\Models\Authentication\Config;
use Exception;
use Library\Tools\JWTWrapper;

trait PublicAccess
{

    function before()
    {

    }

    function after()
    {

    }

    /**
     * @throws Exception
     */
    public function __construct()
    {
        parent::__construct();
        static::$commonDataForView = static::getCommonDataForView();
    }

    /**
     * @throws Exception
     */
    public static function getCommonDataForView(): array
    {
        $returnData = [];
        if ((new JWTWrapper())->checkUserLoginStatus()) {
            $returnData['user'] = (new JWTWrapper())->getPayload(Config::getJWTTokenCookieName('user'));
        }
        return $returnData;
    }

}
