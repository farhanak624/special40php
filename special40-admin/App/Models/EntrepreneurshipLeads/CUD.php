<?php

namespace App\Models\EntrepreneurshipLeads;


class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


}