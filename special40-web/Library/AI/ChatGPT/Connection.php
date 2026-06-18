<?php

namespace Library\AI\ChatGPT;

use App\Configs\API\AI\ChatGPT;
use OpenAI\Client;
class Connection
{

    private Client $client;
    public function __construct()
    {
        $this->client = new Client(ChatGPT::getConfig()['api_key']);
    }


    public function getClient(): Client
    {
        return $this->client;
    }
}