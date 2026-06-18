<?php

namespace App\Models\Candidates;



use App\Models\Candidates\Config;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


}