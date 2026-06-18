<?php

namespace App\Models\Quiz;


use App\Models\Quiz\Config;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }


}