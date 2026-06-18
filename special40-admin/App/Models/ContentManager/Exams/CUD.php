<?php

namespace App\Models\ContentManager\Exams;

use App\Configs\Project;
use App\ResponseCodes;
use Library\Email\Mailer;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


}