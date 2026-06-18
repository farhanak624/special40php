<?php

namespace App\Models\QuizLeads;

use App\Models\QuizLeads\Config;
use Library\Tools\Debug;

class Export extends \Library\Base\MongoDB\Export
{
    public function __construct()
    {
        $this->config = new Config();
    }
}