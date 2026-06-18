<?php

namespace App\Models\EntrepreneurshipLeads;


use Library\Tools\Debug;

class Export extends \Library\Base\MongoDB\Export
{
    public function __construct()
    {
        $this->config = new Config();
    }
}