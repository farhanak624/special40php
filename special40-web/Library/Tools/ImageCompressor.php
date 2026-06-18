<?php

namespace Library\Tools;

use InvalidArgumentException;
use RuntimeException;
use function imagecopyresampled;
use function imagecreatefromgif;
use function imagecreatefromjpeg;
use function imagecreatefrompng;
use function imagecreatetruecolor;
use function imagegif;
use function imagejpeg;
use function imagepng;

class ImageCompressor
{

    public function compress(array|string $source, array $imageOptions = [
        'quality' => 75,
        'maxWidth' => 1920,
        'maxHeight' => 1080,
        'ratio' => '16:9',
        'convertToJpg' => false
    ]): void
    {
        $defaults = [
            'quality' => 75,
            'convertToJpg' => false
        ];

        foreach ($defaults as $key => $value) {
            if (!isset($imageOptions[$key])) {
                $imageOptions[$key] = $value;
            }
        }

        if (is_string($source)) {
            $source = ['tmp_name' => $source];
        }

        $sourcePath = $source['tmp_name'];
        if (empty($sourcePath)) {
            throw new InvalidArgumentException('The source image path must not be empty.');
        }

        if (!file_exists($sourcePath)) {
            throw new InvalidArgumentException("The source image path '$sourcePath' does not exist.");
        }


        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $sourcePath);
        finfo_close($finfo);
        if ($mimeType === 'image/svg+xml') {
            /*$imagick = new Imagick();
            $imagick->readImage($sourcePath);
            $imagick->setImageFormat('jpeg');
            $imagick->writeImage($sourcePath);*/
            throw new \Exception('SVG not supported', ResponseCodes::$validationError['code']);
        }

        $imageInfo = getimagesize($sourcePath);
        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $type = $imageInfo[2];
        if (!in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF])) {
            throw new RuntimeException("Unsupported image type: $type");
        }

        if ($imageOptions['convertToJpg'] && $type != IMAGETYPE_JPEG) {
            //$newSourcePath = $sourcePath . ".jpg";
            $image = match ($type) {
                IMAGETYPE_PNG => imagecreatefrompng($sourcePath),
                IMAGETYPE_GIF => imagecreatefromgif($sourcePath),
                IMAGETYPE_WEBP => imagecreatefromwebp($sourcePath),
                default => throw new RuntimeException("Unsupported image type: $type"),
            };
            $jpegImage = imagecreatetruecolor(imagesx($image), imagesy($image));
            imagecopy($jpegImage, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
            imagejpeg($jpegImage, $sourcePath);
            //$sourcePath = $newSourcePath;
            $type = IMAGETYPE_JPEG;
            $image = $jpegImage;
        } else {
            $image = match ($type) {
                IMAGETYPE_JPEG => imagecreatefromjpeg($sourcePath),
                IMAGETYPE_PNG => imagecreatefrompng($sourcePath),
                IMAGETYPE_GIF => imagecreatefromgif($sourcePath),
                IMAGETYPE_WEBP => imagecreatefromwebp($sourcePath),
                default => throw new RuntimeException("Unsupported image type: $type"),
            };
        }

        /*$image = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => imagecreatefrompng($sourcePath),
            IMAGETYPE_GIF => imagecreatefromgif($sourcePath),
        };*/

        /*$ratio = explode(':', $imageOptions['ratio']);
        $ratio = (float) $ratio[0] / $ratio[1];*/

        if($imageOptions['ratio'] == 'auto'){
            $ratio = $width / $height;
        }else{
            $ratio = explode(':', $imageOptions['ratio']);
            $ratio = (float) $ratio[0] / $ratio[1];
        }

        $maxWidth = $imageOptions['maxWidth'];
        $maxHeight = $imageOptions['maxHeight'];

        $newWidth = $width;
        $newHeight = $height;

        if ($width > $maxWidth || $height > $maxHeight) {
            if ($width > $height) {
                $newWidth = $maxWidth;
                $newHeight = (int) ($newWidth / $ratio);
            } else {
                $newHeight = $maxHeight;
                $newWidth = (int) ($newHeight * $ratio);
            }
        }

        /*Debug::dumpAndDie([
            'width' => $width,
            'height' => $height,
            'newWidth' => $newWidth,
            'newHeight' => $newHeight,
            'maxWidth' => $maxWidth,
            'maxHeight' => $maxHeight,
            'ratio' => $ratio
        ]);*/

        $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $quality = $imageOptions['quality'];
        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($resizedImage, $sourcePath, $quality);
                break;
            case IMAGETYPE_PNG:
                imagepng($resizedImage, $sourcePath, $quality / 10); // PNG quality is 0-9
                break;
            case IMAGETYPE_GIF:
                imagegif($resizedImage, $sourcePath);
                break;
        }
        imagedestroy($image);
        imagedestroy($resizedImage);
    }
}
