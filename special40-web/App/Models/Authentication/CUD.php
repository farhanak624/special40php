<?php

namespace App\Models\Authentication;

use App\Models\Authentication\Config;

class CUD extends \Library\Authentication\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }
}