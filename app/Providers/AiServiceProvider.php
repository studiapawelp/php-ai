<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\AiMailWriterInterface;
use App\Services\Ai\AnthropicMailWriter;
use App\Services\Ai\OpenRouterMailWriter;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

final class AiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AiMailWriterInterface::class, function (Application $app): AiMailWriterInterface {
            /** @var array<string, mixed> $config */
            $config = $app['config']->get('ai');
            $provider = (string) ($config['provider'] ?? 'openrouter');
            $model = (string) ($config['model'] ?? '');
            $timeout = (int) ($config['timeout'] ?? 60);

            return match ($provider) {
                'openrouter' => new OpenRouterMailWriter(
                    apiKey: (string) $config['openrouter']['api_key'],
                    baseUrl: (string) $config['openrouter']['base_url'],
                    model: $model,
                    timeout: $timeout,
                ),
                'anthropic' => new AnthropicMailWriter(
                    apiKey: (string) $config['anthropic']['api_key'],
                    baseUrl: (string) $config['anthropic']['base_url'],
                    model: $model,
                    version: (string) $config['anthropic']['version'],
                    maxTokens: (int) $config['anthropic']['max_tokens'],
                    timeout: $timeout,
                ),
                default => throw new InvalidArgumentException(
                    "Nieobsługiwany dostawca AI: [{$provider}]. Dozwolone wartości: openrouter, anthropic.",
                ),
            };
        });
    }
}
