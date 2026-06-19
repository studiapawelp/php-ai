<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Enums\EmailLanguage;
use App\Enums\EmailLength;
use App\Enums\EmailTone;

/**
 * Immutable input describing the e-mail the user wants to generate.
 */
final readonly class EmailGenerationRequest
{
    public function __construct(
        public string $recipient,
        public string $brief,
        public EmailTone $tone,
        public EmailLength $length,
        public EmailLanguage $language,
    ) {}
}
