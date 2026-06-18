<?php

namespace App\Configs\API\Storage;

class LinodeObjectStorage
{
    public static function getCredentials(): array
    {
        return [
            'version' => 'latest',
            'region'  => "in-maa-1",
            'endpoint' => 'https://in-maa-1.linodeobjects.com',
            'credentials' => [
                'key'    => "1I1Z6TUHJOUI1POLXKL8",
                'secret' => "gqpHH1bIVva35JgOHR3fHf8f0uFFClWgdfhfcYHW",
            ],
        ];
    }
}