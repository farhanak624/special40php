<?php

namespace App\Models\Authentication;

class View extends \Library\Authentication\View
{
    public function __construct()
    {
        $this->config = new Config();
    }

}