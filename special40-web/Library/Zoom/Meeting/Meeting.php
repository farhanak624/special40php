<?php

namespace Library\Zoom\Meeting;

use DateTime;
use DateTimeZone;
use Exception;
use Library\Zoom\Connection;

class Meeting
{


    /**
     * @throws Exception
     */
    public function createMeeting(string $topic = 'Special40 - AFM Gulf Online Class', string $meetingDate = 'today', string $startTime = 'now', int $duration = 60, bool $isScheduled = true): array {
        $accessToken = (new Connection())->getAccessToken();

        $date = new DateTime('2025-07-29 17:30:00', new DateTimeZone('Asia/Kolkata'));
        $date->setTimezone(new DateTimeZone('UTC'));
        $meetingDate = $date->format('Y-m-d\TH:i:s\Z');
        $startTime = $meetingDate . 'T' . $startTime;

        $date = new DateTime('2025-09-26 20:30:00', new DateTimeZone('Asia/Kolkata'));
        $date->setTimezone(new DateTimeZone('UTC'));
        $endDate = $date->format('Y-m-d\TH:i:s\Z');
        $endDate = $endDate . 'T' . $startTime;

        /*$dateTimeZone = new DateTimeZone('Asia/Kolkata');
        if ($meetingDate == 'today') {
            $meetingDate = (new DateTime('now', $dateTimeZone))->format('Y-m-d');
        }
        if ($startTime == 'now') {
            $dateTime = new DateTime('now + 3 minutes', $dateTimeZone);
            $startTime = $dateTime->format('Y-m-d\TH:i:s');
        } else {
            $startTime = $meetingDate . 'T' . $startTime;
        }*/

        /*$type = $isScheduled ? 2 : 1;*/
        $meetingPayload = [
            'topic' => $topic,
            'type' => 5,
            'start_time' => $startTime,
            'duration' => $duration,
            'password' => 'TuUZ58^F#8',
            'timezone' => 'Asia/Kolkata',
            'recurrence' => [
                'repeat_interval' => '1',
                'type' => 1,
                'end_date_time' => $endDate
            ],
            'settings' => [
               /* 'alternative_hosts' => 'classes@special40.com',*/
               /* 'private_meeting' => true,*/
               /* 'join_before_host' => false,*/
                /*'mute_upon_entry' => true,*/
                /*'participant_video' => true,*/
                'host_video' => true,
                'auto_recording' => 'cloud',
                'add_watermark' => true,
                'approval_type' => 0, // Auto-approve registrants
                'audio' => 'voip',
                'meeting_authentication' => true,
                'enforce_login' => true,
                'use_pmi' => false,
                'waiting_room' => true,
                'show_share_button' => false,
                'allow_multiple_devices' => false,
                'registrants_confirmation_email' => false,
                'close_registration' => false,
                "private_chat" => false
            ]
        ];

        $userId = \App\Configs\API\Zoom::getConfig()['user_id'];
        $ch = curl_init("https://api.zoom.us/v2/users/$userId/webinars");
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
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status >= 400) {
            throw new Exception("Meeting creation failed ($status): $response");
        }

        $result = json_decode($response, true);
        if (isset($result['id'])) {
            \Library\Tools\Debug::log($result, 'meeting_links.json');
            return $result;
        }

        throw new Exception("Meeting creation failed: $response");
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


}