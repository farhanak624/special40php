<?php

namespace App\Configs;

use App\Configs\Project;

class Email
{
    public static function getEmailCredentials(): array
    {
        if (Project::$production) {
            return [
                'email' => 'no-reply@special40.com',
                'password' => 'PHtE6r0IQ+7ii2ct8xAD5va4EZWlY9sq/75iLFYW44ZDX/9VTk1Qo4sqmmSwqBcsB/UWEv7OytlpuL2d57qEJm7kZjofWWqyqK3sx/VYSPOZsbq6x00atVkbcUzbXYHocNZi3CLQstvdNA==',
                'from' => Project::$appName,
                'server' => 'smtp.zeptomail.in',
                'port' => '587',
                'protocol' => 'tls'
            ];
        } else {
            return [
                'email' => 'no-reply@special40.com',
                'password' => 'PHtE6r0IQ+7ii2ct8xAD5va4EZWlY9sq/75iLFYW44ZDX/9VTk1Qo4sqmmSwqBcsB/UWEv7OytlpuL2d57qEJm7kZjofWWqyqK3sx/VYSPOZsbq6x00atVkbcUzbXYHocNZi3CLQstvdNA==',
                'from' => Project::$appName,
                'server' => 'smtp.zeptomail.in',
                'port' => '587',
                'protocol' => 'tls'
            ];

        }
    }
}
