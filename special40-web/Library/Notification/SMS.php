<?php

namespace Library\Notification;

use App\Models\Authentication\Config as AuthConfig;

class SMS
{
    /**
     * Sends an SMS with the OTP.
     *
     * @param string $mobile
     * @param string $messageTemplate
     * @param int $otp
     */
    public static function notify(string $mobile, string $messageTemplate, int $otp): void
    {
        $message = str_ireplace('{otp}', $otp, $messageTemplate);
        $smsAPI = AuthConfig::getSMSData()['class'];
        $smsAPI->send($mobile, $message);
    }
}