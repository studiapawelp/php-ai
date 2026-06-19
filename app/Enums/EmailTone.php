<?php

declare(strict_types=1);

namespace App\Enums;

enum EmailTone: string
{
    case Professional = 'professional';
    case Friendly = 'friendly';
    case Formal = 'formal';
    case Persuasive = 'persuasive';
    case Apologetic = 'apologetic';
    case Assertive = 'assertive';

    /**
     * Human-readable Polish label used in the UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::Professional => 'Profesjonalny',
            self::Friendly => 'Przyjazny',
            self::Formal => 'Formalny',
            self::Persuasive => 'Perswazyjny',
            self::Apologetic => 'Przepraszający',
            self::Assertive => 'Asertywny',
        };
    }

    /**
     * Instruction passed to the AI model describing the desired tone.
     */
    public function instruction(): string
    {
        return match ($this) {
            self::Professional => 'profesjonalny, rzeczowy i uprzejmy',
            self::Friendly => 'przyjazny, ciepły i swobodny, ale wciąż konkretny',
            self::Formal => 'bardzo formalny i oficjalny, z zachowaniem etykiety',
            self::Persuasive => 'perswazyjny i przekonujący, podkreślający korzyści',
            self::Apologetic => 'przepraszający, empatyczny i pełen zrozumienia',
            self::Assertive => 'asertywny, stanowczy, ale uprzejmy i konkretny',
        };
    }

    /**
     * @return array<string, string> map of value => label for select inputs
     */
    public static function options(): array
    {
        return array_reduce(
            self::cases(),
            static function (array $carry, self $tone): array {
                $carry[$tone->value] = $tone->label();

                return $carry;
            },
            [],
        );
    }
}
