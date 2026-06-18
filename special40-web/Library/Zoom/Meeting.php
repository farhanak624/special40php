<?php

namespace Library\Zoom;

use Exception;

class Meeting
{


    /**
     * @throws Exception
     */
    public function createMeeting(string $topic = 'Virtual Class', string $meetingDate = 'today', string $startTime = 'now', int $duration = 60, bool $isScheduled = true): array
    {
        $accessToken = (new Connection())->getAccessToken();
        if ($meetingDate == 'today') {
            $meetingDate = gmdate('Y-m-d');
        }
        /* start time contains no date so we need to add date to it */
        if ($startTime != 'now') {
            $startTime = $meetingDate . 'T' . $startTime;
        } else {
            /* start now*/
            $startTime = gmdate('Y-m-d\TH:i:s');
        }
        $type = $isScheduled ? 2 : 1;
        $meetingPayload = [
            'topic' => $topic,
            'type' => $type,
            'start_time' => $startTime,
            'duration' => $duration,
            'timezone' => 'Asia/Kolkata',
            'settings' => [
                'join_before_host' => false,
                'waiting_room' => true,
                'mute_upon_entry' => true,
                'participant_video' => false,
                'host_video' => true,
                'auto_recording' => 'cloud',
                'watermark' => true,
                'approval_type' => 0,
                'audio' => 'voip',
                'meeting_authentication' => true,
                'enforce_login' => true,
                "show_share_button" => false,
                "allow_multiple_devices" => false,
                "registrants_confirmation_email" => true,
                "registration_type" => 2,
                "meeting_invitees" => [
                    [
                        "email" => "nayanamarkspot@gmail.com"
                    ]
                ],
                "close_registration"=> false,
            ]
        ];

        $userId = \App\Configs\API\Zoom::getConfig()['user_id'];

        $ch = curl_init("https://api.zoom.us/v2/users/$userId/meetings");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $accessToken",
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode($meetingPayload),
            CURLOPT_POST => true,
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);
        if (isset($result['id'])) {
            /*file_put_contents(__DIR__ . '/zoom_meeting.json', json_encode($result));*/
            \Library\Tools\Debug::log($result, 'meeting_links.json');
            return $result;
        }

        throw new Exception("Meeting creation failed: " . $response);
    }

    public function getMeetingInfo(string $meetingId): array
    {
        $accessToken = (new Connection())->getAccessToken();

        $ch = curl_init("https://api.zoom.us/v2/meetings/$meetingId");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ["Authorization: Bearer $accessToken"],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    public function getParticipants(string $meetingUUID): array
    {
        $accessToken = (new Connection())->getAccessToken();
        $uuid = urlencode($meetingUUID);

        $ch = curl_init("https://api.zoom.us/v2/past_meetings/$uuid/participants");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ["Authorization: Bearer $accessToken"],
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        return $data['participants'] ?? [];
    }

    function generateZoomSdkSignature(string $sdkKey, string $sdkSecret, string $meetingNumber, int $role = 0): string
    {
        $iat = time() - 30;
        $exp = $iat + (60 * 60 * 2); // 2 hours expiry
        $header = json_encode([
            'alg' => 'HS256',
            'typ' => 'JWT',
        ]);
        $payload = json_encode([
            'appKey'    => $sdkKey,
            'mn'        => $meetingNumber,
            'role'      => $role,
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


    public function getMeetingRegistrants(string $meetingUUID): array
    {
        $accessToken = (new Connection())->getAccessToken();
        $uuid = urlencode($meetingUUID);

        $ch = curl_init("https://api.zoom.us/v2/past_meetings/$uuid/registrants");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ["Authorization: Bearer $accessToken"],
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        return $data['registrants'] ?? [];
    }



}