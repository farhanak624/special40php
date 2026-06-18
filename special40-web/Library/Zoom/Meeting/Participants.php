<?php

namespace Library\Zoom\Meeting;

use Library\Zoom\Connection;

class Participants
{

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
}