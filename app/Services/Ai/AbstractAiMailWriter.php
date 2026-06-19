<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Contracts\AiMailWriterInterface;
use App\Exceptions\AiRequestException;
use JsonException;

/**
 * Shared logic for AI providers: prompt construction and response parsing.
 * Concrete providers only implement the transport-specific {@see complete()}.
 */
abstract class AbstractAiMailWriter implements AiMailWriterInterface
{
    public function generate(EmailGenerationRequest $request): GeneratedEmail
    {
        $raw = $this->complete(
            $this->systemPrompt($request),
            $this->userPrompt($request),
        );

        ['subject' => $subject, 'body' => $body] = $this->parse($raw);

        return new GeneratedEmail($subject, $body, $this->model());
    }

    /**
     * Send the prompt to the provider and return the raw textual completion.
     */
    abstract protected function complete(string $systemPrompt, string $userPrompt): string;

    /**
     * Identifier of the provider, used in error messages.
     */
    abstract protected function provider(): string;

    /**
     * Model identifier used for the request.
     */
    abstract protected function model(): string;

    protected function systemPrompt(EmailGenerationRequest $request): string
    {
        return implode(' ', [
            'Jesteś asystentem, który pisze profesjonalne e-maile.',
            "Pisz w języku {$request->language->promptName()}.",
            "Zachowaj ton: {$request->tone->instruction()}.",
            "Długość wiadomości: {$request->length->instruction()}.",
            'Zwróć wynik wyłącznie jako obiekt JSON o dokładnie dwóch kluczach:',
            '"subject" (krótki, trafny temat) oraz "body" (treść e-maila).',
            'Nie dodawaj żadnego tekstu poza obiektem JSON ani bloków kodu.',
        ]);
    }

    protected function userPrompt(EmailGenerationRequest $request): string
    {
        return implode("\n", [
            "Odbiorca: {$request->recipient}",
            "Co chcę przekazać: {$request->brief}",
        ]);
    }

    /**
     * Extract the subject and body from the raw model output.
     *
     * @return array{subject: string, body: string}
     *
     * @throws AiRequestException
     */
    protected function parse(string $raw): array
    {
        $json = $this->extractJson($raw);

        try {
            /** @var array<string, mixed> $decoded */
            $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw AiRequestException::invalidResponse($this->provider(), $exception);
        }

        $subject = $decoded['subject'] ?? null;
        $body = $decoded['body'] ?? null;

        if (! is_string($subject) || ! is_string($body) || trim($subject) === '' || trim($body) === '') {
            throw AiRequestException::invalidResponse($this->provider());
        }

        return [
            'subject' => trim($subject),
            'body' => trim($body),
        ];
    }

    /**
     * Strip optional markdown fences and isolate the JSON object.
     */
    private function extractJson(string $raw): string
    {
        $clean = trim($raw);
        $clean = (string) preg_replace('/^```(?:json)?|```$/m', '', $clean);

        $start = strpos($clean, '{');
        $end = strrpos($clean, '}');

        if ($start !== false && $end !== false && $end > $start) {
            return substr($clean, $start, $end - $start + 1);
        }

        return trim($clean);
    }
}
