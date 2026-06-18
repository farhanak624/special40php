<?php

namespace App\Configs\API\Storage;


class Cloudinary
{
    public static function getCredentials(): array
    {
        return [
            'cloud' => [
                'cloud_name' => '',
                'api_key' => '',
                'api_secret' => '',

                'url' => [
                    'secure' => true
                ]
            ]
        ];
    }
}