<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmittedAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'prepared_answer_id', 'application_question_id',
        'question_text', 'language', 'submitted_answer',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function preparedAnswer(): BelongsTo
    {
        return $this->belongsTo(PreparedAnswer::class);
    }

    public function applicationQuestion(): BelongsTo
    {
        return $this->belongsTo(ApplicationQuestion::class);
    }
}
