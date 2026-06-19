<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EmailLength;
use App\Enums\EmailTone;
use Database\Factories\EmailGenerationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class EmailGeneration extends Model
{
    /** @use HasFactory<EmailGenerationFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'recipient',
        'brief',
        'tone',
        'length',
        'generated_subject',
        'generated_body',
        'model',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tone' => EmailTone::class,
            'length' => EmailLength::class,
        ];
    }
}
