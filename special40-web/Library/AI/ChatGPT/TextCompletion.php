<?php

namespace Library\AI\ChatGPT;
use OpenAI\Client;
class TextCompletion
{

    private Client $client;

    public function __construct()
    {
        $this->client = (new Client())->getClient();
    }
    public function performTextCompletion($prompt, $model = "text-davinci-003", $maxTokens = 50, $temperature = 0)
    {
        return $this->client->completions()->create([
            'model' => $model,
            'prompt' => $prompt,
            'max_tokens' => $maxTokens,
            'temperature' => $temperature,
        ]);
    }
}