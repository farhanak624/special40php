<?php

namespace App\Models\Leads;

use App\Models\Leads\Config;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }



}