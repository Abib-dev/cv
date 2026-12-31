<?php

namespace App\Models;

use App\Enums\InterviewMode;
use App\Enums\InterviewOutcome;
use App\Enums\InterviewType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'company_contact_id', 'position', 'type', 'scheduled_at',
        'mode', 'interviewer', 'outcome', 'questions', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => InterviewType::class,
            'mode' => InterviewMode::class,
            'outcome' => InterviewOutcome::class,
            'scheduled_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function companyContact(): BelongsTo
    {
        return $this->belongsTo(CompanyContact::class);
    }
}
