<?php

namespace App\Models\Settings;

use App\Config;
use App\Models\Common\Base\Notification;
use App\Models\Common\Cache\Local;
use App\Models\Common\DateTimeWrapper;
use App\Models\Common\FileUploader\LocalFileUploader;
use App\Models\Common\JWTWrapper;
use App\Models\Common\MongoWrapper;
use App\Models\Settings\Config as SettingsConfig;
use Cloudinary\Api\Exception\ApiError;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Configuration\Configuration;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new SettingsConfig();
    }


}