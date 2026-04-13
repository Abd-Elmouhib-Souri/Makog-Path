<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ChatController extends AbstractController
{
    private HttpClientInterface $client;
    private string $apiKey;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
        $this->apiKey = $_ENV['OPENROUTER_API_KEY'] ?? '';
    }

   

    #[Route('/chat', name: 'app_chat')]
    public function index(Request $request): Response
    {
        $message = null;
        $responseMessage = null;

        if ($request->isMethod('POST')) {
            $message = trim($request->request->get('message', ''));

            if (!empty($message)) {
                try {
                    $apiResponse = $this->client->request('POST', 'https://openrouter.ai/api/v1/chat/completions', [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $this->apiKey,
                            'Content-Type' => 'application/json',
                            'HTTP-Referer' => 'https://votresite.com', // Facultatif
                            'X-Title' => 'MonChatBotSymfony',
                        ],
                        'json' => [
                            'model' => 'deepseek/deepseek-r1:free',
                            'messages' => [
                                ['role' => 'user', 'content' => $message],
                            ],
                        ],
                    ]);

                    $data = $apiResponse->toArray();
                    $responseMessage = $data['choices'][0]['message']['content'] ?? 'Réponse vide reçue.';
                } catch (\Throwable $e) {
                    $responseMessage = 'Erreur lors de la communication avec OpenRouter : ' . $e->getMessage();
                }
            } else {
                $responseMessage = 'Veuillez entrer un message.';
            }
        }

        return $this->render('chat/chat.html.twig', [
            'response' => $responseMessage,
            'message' => $message,
]);
}
}
