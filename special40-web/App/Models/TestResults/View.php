<?php

namespace App\Models\TestResults;


use App\Models\TestResults\Config;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }


   

}