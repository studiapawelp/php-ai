<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\EmailLanguage;
use App\Enums\EmailLength;
use App\Enums\EmailTone;
use App\Services\Ai\EmailGenerationRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GenerateEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'recipient' => ['required', 'string', 'max:255'],
            'brief' => ['required', 'string', 'min:5', 'max:2000'],
            'tone' => ['required', Rule::enum(EmailTone::class)],
            'length' => ['required', Rule::enum(EmailLength::class)],
            'language' => ['required', Rule::enum(EmailLanguage::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'recipient' => 'odbiorca',
            'brief' => 'treść',
            'tone' => 'ton',
            'length' => 'długość',
            'language' => 'język',
        ];
    }

    /**
     * Build the immutable AI request DTO from validated input.
     */
    public function toDto(): EmailGenerationRequest
    {
        return new EmailGenerationRequest(
            recipient: (string) $this->validated('recipient'),
            brief: (string) $this->validated('brief'),
            tone: EmailTone::from((string) $this->validated('tone')),
            length: EmailLength::from((string) $this->validated('length')),
            language: EmailLanguage::from((string) $this->validated('language')),
        );
    }
}
