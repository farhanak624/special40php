<?php

namespace Library\AI\ChatGPT\Library;

use Library\AI\ChatGPT\TextCompletion;

class ChatMessageAnalyzer
{
    public function analyzeMessageForSensitiveInformation($message): array
    {
        $prompt = "Analyze the following message for sensitive information: 
        \"$message\" 
        Check for phone numbers, email addresses, contact information in words, profanity, and political statements. Respond with categories detected.";
        $response = (new TextCompletion())->performTextCompletion($prompt);
        return $this->formatResponse($response['choices'][0]['text']);
    }

    private function formatResponse($responseText): array
    {
        $resultArray = [];
        if (strpos($responseText, 'contact information') !== false) {
            $resultArray[] = [
                "status" => "detected",
                "problem_type" => "contact_information",
                "message" => "The message contains contact information."
            ];
        }
        if (strpos($responseText, 'profanity') !== false) {
            $resultArray[] = [
                "status" => "detected",
                "problem_type" => "profanity",
                "message" => "The message contains inappropriate language."
            ];
        }
        if (strpos($responseText, 'political content') !== false) {
            $resultArray[] = [
                "status" => "detected",
                "problem_type" => "political_content",
                "message" => "The message contains political statements."
            ];
        }
        if (empty($resultArray)) {
            $resultArray[] = [
                "status" => "not_detected",
                "problem_type" => "none",
                "message" => "No contact information, profanity, or political content detected."
            ];
        }

        return $resultArray;
    }
}