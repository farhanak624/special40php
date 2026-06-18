<?php

namespace App\Configs\API\AI;

class ChatGPT
{
    public static function getConfig(): array
    {
        return [
            'api_key' => '',
            'api_url' => 'https://api.openai.com/v1/engines/davinci-codex/completions'
        ];
    }
}