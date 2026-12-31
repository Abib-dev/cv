<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'job_offer_id', 'job_offer_snapshot_id', 'cv_id', 'status',
        'sent_at', 'rejection_reason', 'letter_json', 'submission_url', 'submission_site',
    ];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'sent_at' => 'datetime',
            'letter_json' => 'array',
        ];
    }

    public function jobOffer(): BelongsTo
    {
        return $this->belongsTo(JobOffer::class);
    }

    public function jobOfferSnapshot(): BelongsTo
    {
        return $this->belongsTo(JobOfferSnapshot::class);
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Cv::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ApplicationEvent::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ApplicationAttachment::class);
    }

    public function submittedAnswers(): HasMany
    {
        return $this->hasMany(SubmittedAnswer::class);
    }
}
