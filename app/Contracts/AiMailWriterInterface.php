<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Exceptions\AiException;
use App\Services\Ai\EmailGenerationRequest;
use App\Services\Ai\GeneratedEmail;

interface AiMailWriterInterface
{
    /**
     * Generate an e-mail (subject + body) for the given request.
     *
     * @throws AiException When the provider cannot fulfil the request.
     */
    public function generate(EmailGenerationRequest $request): GeneratedEmail;
}
