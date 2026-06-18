<?php

namespace Library\API\Storage;

use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Configuration\Configuration;

class Cloudinary
{
    private static array $credentials;

    public function __construct()
    {
        static::$credentials = \App\Configs\API\Storage\Cloudinary::getCredentials();
    }

    public static function upload($document, $folder): array
    {
        Configuration::instance(static::$credentials);
        $file = $document['tmp_name'];
        $data = (new UploadApi())->upload($file, [
                'folder' => $folder
            ]
        );
        return [
            'url' => $data['secure_url'],
            'public_id' => $data['public_id'],
            'id' => uniqid()
        ];
    }

    public  static  function delete(mixed $public_id): void
    {
        Configuration::instance(static::$credentials);
        (new UploadApi())->destroy($public_id);
    }


}