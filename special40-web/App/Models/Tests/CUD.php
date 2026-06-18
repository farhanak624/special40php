<?php

namespace App\Models\Tests;


use App\Models\Tests\Config;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }




}