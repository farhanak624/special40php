<?php

namespace Library\SMS;
class MSG91 extends \Library\SMS\Base
{
    public function send($mobile, $message): bool
    {
        $authKey = "YourAuth";
        $senderId = "YourSenderID";
        $message = urlencode($message);
        $mobile = urlencode($mobile);
        $url = "https://api.msg91.com/api/sendhttp.php?authkey=$authKey&mobiles=$mobile&message=$message&sender=$senderId&route=4&country=91";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }

}