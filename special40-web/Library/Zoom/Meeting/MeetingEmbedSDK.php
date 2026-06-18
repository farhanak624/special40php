<?php

namespace Library\Zoom\Meeting;

use App\Configs\API\Zoom;

class MeetingEmbedSDK
{

    function generateZoomSdkSignature(string $meetingNumber): string
    {
        $config = (new Zoom())->getConfig();
        $sdkKey = $config['embed_sdk']['key'];
        $sdkSecret = $config['embed_sdk']['secret'];

        $iat = time() - 30;
        $exp = $iat + (60 * 60 * 2); // 2 hours expiry
        $header = json_encode([
            'alg' => 'HS256',
            'typ' => 'JWT',
        ]);
        $payload = json_encode([
            'appKey'    => $sdkKey,
            'mn'        => $meetingNumber,
            'role'      => 0,
            'iat'       => $iat,
            'exp'       => $exp,
            'tokenExp'  => $exp,
        ]);
        $base64UrlEncode = function ($data) {
            return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
        };
        $encodedHeader = $base64UrlEncode($header);
        $encodedPayload = $base64UrlEncode($payload);

        $signature = hash_hmac('sha256', "$encodedHeader.$encodedPayload", $sdkSecret, true);
        $encodedSignature = $base64UrlEncode($signature);

        return "$encodedHeader.$encodedPayload.$encodedSignature";
    }
}