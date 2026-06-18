<?php

namespace App\Models\EntrepreneurshipChallenge;

use App\Models\EntrepreneurshipChallenge\Config;
use App\ResponseCodes;
use Exception;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }



}