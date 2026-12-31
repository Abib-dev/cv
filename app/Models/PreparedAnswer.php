<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PreparedAnswer extends Model
{
    use HasFactory;

    protected $fillable = ['application_question_id', 'language', 'content'];

    public function applicationQuestion(): BelongsTo
    {
        return $this->belongsTo(ApplicationQuestion::class);
    }

    public function submittedAnswers(): HasMany
    {
        return $this->hasMany(SubmittedAnswer::class);
    }
}
