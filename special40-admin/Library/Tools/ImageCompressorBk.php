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

class ImageCompressorBk
{
    /**
     * Compress an image using the GD library.
     *
     * @param array|string $source The source image path or $_FILES.
     * @param array $options The image compression options.
     * @return void
     * @throws RuntimeException If the image type is not supported.
     * @throws InvalidArgumentException If the source image path is empty or does not exist.
     */
    public function compress(array|string $source, array $options = [
        'quality' => 75,
        'cache' => true,
        'watermark' => false,
        'watermarkOptions' => [
            'path' => '',
            'position' => 'bottom-right',
            'padding' => 10,
        ],
        'resize' => true,
        'resizeOptions' => [
            'upsize' => true,
            'maxWidth' => 1920,
            'maxHeight' => 1080,
            'upscale' => true,
            'ratio' => '16:9',
            'crop' => true,
            'cropPosition' => 'center',
        ],

        'returnMode' => 'base64',
    ]): void
    {
        // Function implementation goes here
    }

}