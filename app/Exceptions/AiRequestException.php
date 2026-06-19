<?php

declare(strict_types=1);

namespace App\Exceptions;

use Throwable;

final class AiRequestException extends AiException
{
    public static function fromStatus(string $provider, int $status, string $details = ''): self
    {
        $message = "Zapytanie do dostawcy [{$provider}] zakończyło się błędem (HTTP {$status}).";

        if ($details !== '') {
            $message .= " {$details}";
        }

        return new self($message);
    }

    public static function invalidResponse(string $provider, ?Throwable $previous = null): self
    {
        return new self(
            "Odpowiedź dostawcy [{$provider}] miała nieprawidłowy format.",
            0,
            $previous,
        );
    }

    public function userMessage(): string
    {
        return 'Nie udało się wygenerować e-maila. Spróbuj ponownie za chwilę.';
    }
}
