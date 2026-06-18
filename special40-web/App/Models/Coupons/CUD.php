<?php

namespace App\Models\Coupons;

use App\Models\Coupons\Config;


class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


}