<?php

namespace App\Models\Quiz;


use App\Models\Quiz\Config;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }




}