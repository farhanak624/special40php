<?php

namespace App\Models\PlacementFeedbacks;

use App\Models\PlacementFeedbacks\Config;
use App\ResponseCodes;
use Exception;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }



}