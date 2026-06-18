<?php

namespace App\Models\Authentication;

class CUD extends \Library\Authentication\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }
}