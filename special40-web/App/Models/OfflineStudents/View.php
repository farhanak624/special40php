<?php

namespace App\Models\OfflineStudents;


use Library\Base\MongoDB\Filter;
use Library\Databases\MongoDB\Wrapper;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }


    public function getUserDetailsByEmail(string $email): object|array|null
    {
        return parent::getOneByField('email', $email);
    }


}