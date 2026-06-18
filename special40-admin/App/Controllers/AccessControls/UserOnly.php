<?php

namespace App\Controllers\AccessControls;

use App\Models\Authentication\Config;
use App\Models\Users\View;
use Core\Controller;
use Exception;
use Library\Tools\JWTWrapper;

trait UserOnly
{
    public function before(): void
    {

    }


    public function after(): void
    {

    }

    /**
     * @throws Exception
     */
    public function __construct()
    {
        parent::__construct();
        (new JWTWrapper())->authorizeUser(Config::getJWTTokenCookieName('user'));
        Controller::$commonDataForView = static::getCommonDataForView();
    }

    /**
     * @throws Exception
     */
    public static function getCommonDataForView(): array
    {
        return [
            'user' => (new JWTWrapper())->getPayload(Config::getJWTTokenCookieName('user')),
            'usersList' => (new View())->getCachedUserList()
        ];
    }

}
