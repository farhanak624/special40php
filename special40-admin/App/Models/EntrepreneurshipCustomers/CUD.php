<?php

namespace App\Models\EntrepreneurshipCustomers;


class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


}