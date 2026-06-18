<?php

namespace App\Models\Settings\Departments;


use App\Models\Common\MongoWrapper;
use App\Models\Settings\Departments\Config as SettingsConfig;
use Exception;


class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new SettingsConfig();
    }

    /**
     * @throws Exception
     */
    public function upload(string $id, array|string $data): bool
    {
        $data = json_decode(htmlspecialchars_decode($data),true);
        if($id == "null" || !MongoWrapper::objectIdValidator($id)){
            return parent::create($data);
        }else{
            return parent::update($id,$data);
        }
    }
}