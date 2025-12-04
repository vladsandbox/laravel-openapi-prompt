<?php

namespace App\Services;

use OpenAI;

class OpenAIService
{
    private OpenAI\Client $client;

    public function __construct()
    {
        $this->client = OpenAI::client(config('openai.api_key'));
    }

    public function extractActorData(string $description): array
    {
        $response = $this->client->chat()->create([
            'model' => config('openai.model'),
            'messages' => [
                [
                    'role' => 'system',
                    'content' => config('openai.prompts.actor_prompt')
                ],
                [
                    'role' => 'user',
                    'content' => $description
                ]
            ],
            'response_format' => ['type' => 'json_object'],
        ]);

        return json_decode($response->choices[0]->message->content, true);
    }

    public function getActorExtractionPrompt(): string
    {
        return config('openai.prompts.actor_prompt');
    }
}
