<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Exceptions\AiRequestException;
use App\Exceptions\MissingApiKeyException;
use App\Exceptions\RateLimitExceededException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * OpenRouter implementation using the OpenAI-compatible chat completions API.
 */
final class OpenRouterMailWriter extends AbstractAiMailWriter
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl,
        private readonly string $model,
        private readonly int $timeout,
    ) {}

    protected function provider(): string
    {
        return 'openrouter';
    }

    protected function model(): string
    {
        return $this->model;
    }

    protected function complete(string $systemPrompt, string $userPrompt): string
    {
        if (trim($this->apiKey) === '') {
            throw MissingApiKeyException::forProvider($this->provider());
        }

        try {
            $response = Http::withToken($this->apiKey)
                ->timeout($this->timeout)
                ->acceptJson()
                ->withHeaders(['X-Title' => 'AI Mail Assistant'])
                ->post(rtrim($this->baseUrl, '/').'/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.7,
                ]);
        } catch (ConnectionException $exception) {
            throw AiRequestException::invalidResponse($this->provider(), $exception);
        }

        if ($response->status() === 429) {
            throw RateLimitExceededException::forProvider($this->provider());
        }

        if ($response->failed()) {
            throw AiRequestException::fromStatus(
                $this->provider(),
                $response->status(),
                (string) $response->json('error.message', ''),
            );
        }

        $content = $response->json('choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            throw AiRequestException::invalidResponse($this->provider());
        }

        return $content;
    }
}
