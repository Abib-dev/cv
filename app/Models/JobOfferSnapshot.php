<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobOfferSnapshot extends Model
{
    use HasFactory;

    protected $fillable = ['job_offer_id', 'saved_at', 'content', 'pdf_path', 'original_path'];

    protected function casts(): array
    {
        return ['saved_at' => 'datetime'];
    }

    public function jobOffer(): BelongsTo
    {
        return $this->belongsTo(JobOffer::class);
    }
}
