<?php

namespace App\Models\Feedbacks;

use App\Models\Feedbacks\Config;
use App\ResponseCodes;
use Exception;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }



}