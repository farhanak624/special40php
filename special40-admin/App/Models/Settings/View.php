<?php

namespace App\Models\Settings;

use App\Models\Common\Cache\Local;
use App\Models\Common\MongoWrapper;
use App\Models\Settings\Config as SettingsConfig;

;

class View extends \Library\Base\MongoDB\View
{

    public function __construct()
    {
        $this->config = new SettingsConfig();
    }

}