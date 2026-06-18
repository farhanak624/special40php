<?php

namespace Library\Zoom;
use Exception;

class Connection
{
    private string $accountId;
    private string $clientId;
    private string $clientSecret;


    public function __construct()
    {
        $config = \App\Configs\API\Zoom::getConfig();
        $this->accountId = $config['account_id'];
        $this->clientId = $config['client_id'];
        $this->clientSecret = $config['client_secret'];

    }

    public function getAccessToken(): string
    {
        $config = \App\Configs\API\Zoom::getConfig();
        $tokenDirectory = realpath(dirname($_SERVER['DOCUMENT_ROOT']) . '/Tokens/');
        if (!is_dir($tokenDirectory)) {
            mkdir($tokenDirectory, 0755, true);
        }
        $file = $tokenDirectory .$config['token_file'] . '.json';

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            if (time() < $data['expires_at']) {
                return $data['access_token'];
            }
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://zoom.us/oauth/token?grant_type=account_credentials&account_id=' . $this->accountId,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $this->clientId . ':' . $this->clientSecret,
            CURLOPT_POST => true,
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        if (!$response) throw new Exception('Failed to get access token');

        $data = json_decode($response, true);
        if (!isset($data['access_token'])) throw new Exception('Invalid token response');

        $data['expires_at'] = time() + $data['expires_in'] - 60; // buffer

        file_put_contents($file, json_encode($data));
        return $data['access_token'];
    }


}
