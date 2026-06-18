<?php

namespace App\Configs;

class Project
{
    public static bool $production = true;
    public static string $appName = 'Special40';
    public static string $appVersion = '1.0.49';

    public static string $timeZone = 'Asia/Kolkata';

    public static function getProjectURL(): string
    {
        if (static::$production) {
            return "https://special40.com";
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
