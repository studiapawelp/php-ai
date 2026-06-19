<?php

declare(strict_types=1);

namespace App\Enums;

enum EmailLanguage: string
{
    case Polish = 'pl';
    case English = 'en';

    /**
     * Human-readable Polish label used in the UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::Polish => 'Polski',
            self::English => 'Angielski',
        };
    }

    /**
     * Name of the language used inside the AI prompt.
     */
    public function promptName(): string
    {
        return match ($this) {
            self::Polish => 'polskim',
            self::English => 'angielskim',
        };
    }

    /**
     * @return array<string, string> map of value => label for select inputs
     */
    public static function options(): array
    {
        return array_reduce(
            self::cases(),
            static function (array $carry, self $language): array {
                $carry[$language->value] = $language->label();

                return $carry;
            },
            [],
        );
    }
}
