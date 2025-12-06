<?php

namespace App\Services;

use OpenAI;
use Exception;

class OpenAIService
{
    protected $client;
    protected $model;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY'));
        $this->model  = env('OPENAI_MODEL', 'gpt-4.1');
    }

public function generarJSON($prompt)
{
    try {

        $client = \OpenAI::factory()
            ->withApiKey(env('OPENAI_API_KEY'))
            ->withHttpClient(new \GuzzleHttp\Client([
                'verify' => false
            ]))
            ->make();

        $response = $client->chat()->create([
            'model' => env('OPENAI_MODEL'),
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.2,
        ]);

        return $response->choices[0]->message->content ?? null;

    } catch (\Exception $e) {
        return "ERROR_OPENAI: " . $e->getMessage();
    }
}

}
