<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Base class for all errors raised by the AI mail writing layer.
 */
abstract class AiException extends RuntimeException
{
    /**
     * Message safe to display to the end user (in Polish).
     */
    abstract public function userMessage(): string;
}
