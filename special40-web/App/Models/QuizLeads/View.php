<?php

namespace App\Models\QuizLeads;


use App\Models\QuizLeads\Config;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }


   

}