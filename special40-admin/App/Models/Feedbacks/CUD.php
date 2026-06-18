<?php

namespace App\Models\Feedbacks;


class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


}