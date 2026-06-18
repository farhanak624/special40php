<?php

namespace App\Models\MediaLibrary;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }




}