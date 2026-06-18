<?php

namespace App\Models\Feedbacks;


class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }




}