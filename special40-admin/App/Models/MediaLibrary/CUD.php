<?php

namespace App\Models\MediaLibrary;

use App\Configs\Project;
use Exception;
use Imagick;
use ImagickException;
use Library\Storage\LocalFileUploader;

//use Imagick;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws Exception
     */
    public function uploadImageToCDN(string $createData, $file): string
    {
        $createData = json_decode(htmlspecialchars_decode($createData), true);
        $id = parent::create($createData);
        $storage = new \Library\Storage\LinodeObjectStorage('customer-documents');
        $imagePath = $storage->uploadDocument('special40/media-library/' . $id . uniqid() . '.jpg', $file['tmp_name'])['ObjectURL'];
//        $imagePath = new \Library\Storage\LinodeObjectStorage('customer-documents')->uploadDocument('special40/media-library/'.$id.uniqid().'.jpg',$file['tmp_name'])['ObjectURL'];
        $thumbnail = $this->createThumbnail($file);
        $tmpFile = tempnam(sys_get_temp_dir(), 'thumb_');
        file_put_contents($tmpFile, $thumbnail);
        $thumbnailStorage = new \Library\Storage\LinodeObjectStorage('customer-documents');
        $thumbnailPath = $thumbnailStorage->uploadDocument('special40/media-library/thumbnails/' . $id . uniqid() . '.jpg', $tmpFile)['ObjectURL'];
//        $thumbnailPath = new \Library\Storage\LinodeObjectStorage('customer-documents')->uploadDocument('special40/media-library/thumbnails/'.$id.uniqid().'.jpg',$tmpFile)['ObjectURL'];
        unlink($tmpFile);
        parent::update($id,[
            'image' => $imagePath,
            'thumbnail' => $thumbnailPath
        ]);
        return $imagePath;
    }

    /**
     * @throws ImagickException
     */
    private function createThumbnail($imageFile)
    {
        $imagick = new Imagick($imageFile['tmp_name']);
        $imagick->cropThumbnailImage(200, 200);
        return $imagick->getImageBlob();
    }

}
