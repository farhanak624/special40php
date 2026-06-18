<?php

namespace App\Models\MediaLibrary\Leads;

use App\Models\Common\Base\Notification;
use App\Models\Common\JWTWrapper;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


}