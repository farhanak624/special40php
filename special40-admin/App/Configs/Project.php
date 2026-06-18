<?php

namespace App\Configs;

class Project
{
    public static bool $production = true;
    public static string $appName = 'Special40';
    public static string $appVersion = '1.0.17';

    public static string $timeZone = 'Asia/Kolkata';

    public static function getProjectURL(): string
    {
        if (static::$production) {
            return "https://admin.special40.com";
        } else {
            return "https://dev.admin.special40.markspot.net";
        }
    }
    public static function getWebsiteURL(): string
    { 
        if (static::$production) {
            return "https://www.special40.com";
        } else {
            return "https://dev.special40.markspot.net";
        }
    }
    /**
     * @var array $localization Localization settings for the controller.
     */
    public static array $localization = [
        'language' => 'en',
        'direction' => 'ltr'
    ];


}
