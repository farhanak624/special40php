<?php

namespace App\Configs\API;

use App\Configs\Project;

class Zoom
{
    public static function getConfig(): array
    {
        /*if (Project::$production) {
            return [
                'client_id' => 'EwqXwhbsQO6hbMotJEjIcg',
                'client_secret' => '4Oawygczi0N9Lsjld0xULCpWpkvCbmZ1',
                'account_id' => 'Zp9bOJA1Qu6sQlQoNyXdew',
                'user_id' => 'NpPrl4qxRaWaN_9KL1KY9Q',
                'token_file' => 'zoom_token.json',
                'embed_sdk' => [
                    'key' => 'LrMUM6NMQAykjfzrUMMyg',
                    'secret' => 'gpmP5FzsklhgTcH60xVkIUjT0qZMTDZN'
                ]
            ];
        } else {
            return [
                'client_id' => 'EwqXwhbsQO6hbMotJEjIcg',
                'client_secret' => '4Oawygczi0N9Lsjld0xULCpWpkvCbmZ1',
                'account_id' => 'Zp9bOJA1Qu6sQlQoNyXdew',
                'user_id' => 'TP2U9jLZSPi8dtvhL8WyUw',
                'token_file' => 'zoom_token.json',
                'embed_sdk' => [
                    'key' => 'LrMUM6NMQAykjfzrUMMyg',
                    'secret' => 'gpmP5FzsklhgTcH60xVkIUjT0qZMTDZN'
                ]
            ];
        }*/

        if (Project::$production) {
            return [
                'client_id' => 'YCWNKQcPQr69ZH3Ldt59gw',
                'client_secret' => 'T3Qr1uKdcmvCO88OqYzy65XTCnsvkar0',
                'account_id' => 'FBOQ50I6QuCQh0wkDpZqMw',
                'user_id' => 'NpPrl4qxRaWaN_9KL1KY9Q',
                'token_file' => 'zoom_token_b2.json',
                'embed_sdk' => [
                    'key' => 'LrMUM6NMQAykjfzrUMMyg',
                    'secret' => 'gpmP5FzsklhgTcH60xVkIUjT0qZMTDZN'
                ]
            ];
        } else {
            return [
                'client_id' => 'EwqXwhbsQO6hbMotJEjIcg',
                'client_secret' => '4Oawygczi0N9Lsjld0xULCpWpkvCbmZ1',
                'account_id' => 'Zp9bOJA1Qu6sQlQoNyXdew',
                'user_id' => 'TP2U9jLZSPi8dtvhL8WyUw',
                'token_file' => 'zoom_token_b2.json',
                'embed_sdk' => [
                    'key' => 'LrMUM6NMQAykjfzrUMMyg',
                    'secret' => 'gpmP5FzsklhgTcH60xVkIUjT0qZMTDZN'
                ]
            ];
        }

        /* secret token : AA7Scjs8Tce-T-hYnKCTwA */
    }

}