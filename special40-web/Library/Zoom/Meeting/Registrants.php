<?php

namespace Library\Zoom\Meeting;

use Exception;
use Library\Tools\Debug;
use Library\Zoom\Connection;

class Registrants
{
    public function getMeetingRegistrants(string $meetingUUID): array
    {
        $accessToken = (new Connection())->getAccessToken();
        $uuid = urlencode($meetingUUID);

        $ch = curl_init("https://api.zoom.us/v2/webinars/$uuid/registrants");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ["Authorization: Bearer $accessToken"],
        ]);

        $response = curl_exec($ch);
        curl_close($ch);
        Debug::dumpAndDie($response);
        $data = json_decode($response, true);
        return $data['registrants'] ?? [];
    }

    /**
     * @throws Exception
     */
    public function createRegistrants(string $meetingId, array $registrants = []): array {
        $accessToken = (new Connection())->getAccessToken();
        $path = realpath(dirname($_SERVER['DOCUMENT_ROOT'])) . '/Data/JSON/registrants_b4.json';
        $existingRegistrants = json_decode(file_get_contents($path), true);
        foreach ($existingRegistrants as $key => $value) {
            if(isset($value['meeting_id']) && $value['meeting_id'] == $meetingId) {
                continue;
            }
            if($value['zoho'] == "false"){
                continue;
            }
            $ch = curl_init("https://api.zoom.us/v2/webinars/$meetingId/registrants");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    "Authorization: Bearer $accessToken"
                ],
                CURLOPT_POSTFIELDS => json_encode($value),
            ]);

            $response = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($status >= 400) {
                Debug::log("Zoom API error ($status) for {$value['email']}: $response","add-registrant_b2.log");
                continue;
            }
            Debug::log("Reg data" . $response,"data-on-registrant-create_b4.log");
            /*Debug::dumpAndDie($response);*/
            $data = json_decode($response, true);
            if (!isset($data['join_url'])) {
                Debug::log("No join_url for registrant {$value['email']}","add-registrant_b4.log");
                continue;
            }

            $value['registrant_id'] = $data['registrant_id'] ?? null;
            $value['join_url'] = $data['join_url'];
            $value['tk'] = $this->extractTk($data['join_url']);
            $value['pwd'] = $this->extractPwd($data['join_url']);
            $value['meeting_id'] = $meetingId;
            $existingRegistrants[$key] = $value;
        }

        file_put_contents($path, json_encode($existingRegistrants, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return $existingRegistrants;
    }

    private function extractTk($joinUrl) {
        $parts = parse_url($joinUrl);
        parse_str($parts['query'] ?? '', $query);
        return $query['tk'] ?? null;
    }

    private function extractPwd($joinUrl) {
        $parts = parse_url($joinUrl);
        parse_str($parts['query'] ?? '', $query);
        return $query['pwd'] ?? null;
    }


}