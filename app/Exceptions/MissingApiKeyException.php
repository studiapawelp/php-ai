<?php

declare(strict_types=1);

namespace App\Exceptions;

final class MissingApiKeyException extends AiException
{
    public static function forProvider(string $provider): self
    {
        return new self("Brak skonfigurowanego klucza API dla dostawcy [{$provider}].");
    }

    public function userMessage(): string
    {
        return 'Usługa AI nie jest skonfigurowana. Skontaktuj się z administratorem (brak klucza API).';
    }
}
