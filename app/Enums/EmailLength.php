<?php

declare(strict_types=1);

namespace App\Enums;

enum EmailLength: string
{
    case Short = 'short';
    case Medium = 'medium';
    case Long = 'long';

    /**
     * Human-readable Polish label used in the UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::Short => 'Krótki',
            self::Medium => 'Średni',
            self::Long => 'Długi',
        };
    }

    /**
     * Instruction passed to the AI model describing the desired length.
     */
    public function instruction(): string
    {
        return match ($this) {
            self::Short => 'krótki — maksymalnie 3-4 zdania',
            self::Medium => 'średniej długości — od 1 do 2 zwięzłych akapitów',
            self::Long => 'rozbudowany — od 3 do 4 akapitów ze szczegółami',
        };
    }

    /**
     * @return array<string, string> map of value => label for select inputs
     */
    public static function options(): array
    {
        return array_reduce(
            self::cases(),
            static function (array $carry, self $length): array {
                $carry[$length->value] = $length->label();

                return $carry;
            },
            [],
        );
    }
}
