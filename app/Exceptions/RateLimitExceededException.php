<?php

declare(strict_types=1);

namespace App\Exceptions;

final class RateLimitExceededException extends AiException
{
    public static function forProvider(string $provider): self
    {
        return new self("Przekroczono limit zapytań do dostawcy [{$provider}].");
    }

    public function userMessage(): string
    {
        return 'Przekroczono limit zapytań do usługi AI. Spróbuj ponownie za chwilę.';
    }
}
