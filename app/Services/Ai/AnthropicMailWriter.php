<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Exceptions\AiRequestException;
use App\Exceptions\MissingApiKeyException;
use App\Exceptions\RateLimitExceededException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Anthropic implementation using the Messages API.
 */
final class AnthropicMailWriter extends AbstractAiMailWriter
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl,
        private readonly string $model,
        private readonly string $version,
        private readonly int $maxTokens,
        private readonly int $timeout,
    ) {}

    protected function provider(): string
    {
        return 'anthropic';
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
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'anthropic-version' => $this->version,
            ])
                ->timeout($this->timeout)
                ->acceptJson()
                ->post(rtrim($this->baseUrl, '/').'/messages', [
                    'model' => $this->model,
                    'max_tokens' => $this->maxTokens,
                    'system' => $systemPrompt,
                    'messages' => [
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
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

        $content = $response->json('content.0.text');

        if (! is_string($content) || trim($content) === '') {
            throw AiRequestException::invalidResponse($this->provider());
        }

        return $content;
    }
}
