<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Contracts\AiMailWriterInterface;

/**
 * Immutable result returned by an {@see AiMailWriterInterface}.
 */
final readonly class GeneratedEmail
{
    public function __construct(
        public string $subject,
        public string $body,
        public string $model,
    ) {}
}
