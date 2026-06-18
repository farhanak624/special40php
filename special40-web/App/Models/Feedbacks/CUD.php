<?php

namespace App\Models\Feedbacks;

use App\Models\Feedbacks\Config;
use Exception;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws Exception
     */
    public function insert(string $data):string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        return parent::create($data);
    }

}