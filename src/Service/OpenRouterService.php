<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class OpenRouterService
{
    private HttpClientInterface $client;
    private string $apiKey;
    private string $baseUrl;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
        $this->apiKey = $_ENV['OPENROUTER_API_KEY'];
        $this->baseUrl = 'https://openrouter.ai/api/v1';
    }

    public function ask(string $message): ?string
    {
        $response = $this->client->request('POST', $this->baseUrl . '/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'HTTP-Referer' => 'https://your-site.com', // Facultatif
                'X-Title' => 'MyChatbot', // Facultatif
            ],
            'json' => [
                'model' => 'deepseek/deepseek-r1:free',
                'messages' => [
                    ['role' => 'user', 'content' => $message],
                ],
            ],
        ]);

        $data = $response->toArray(false);

        return $data['choices'][0]['message']['content'] ?? null;
}
}
