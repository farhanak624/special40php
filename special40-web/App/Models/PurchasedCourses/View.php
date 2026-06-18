<?php

namespace App\Models\PurchasedCourses;



class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }



}