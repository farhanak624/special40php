<?php

namespace App\Models\ContentManager\Courses;



use App\Models\ContentManager\Courses\Config;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }

    public function getActiveCourses(){

    }

}