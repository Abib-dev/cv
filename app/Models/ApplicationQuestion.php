<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApplicationQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['category', 'title'];

    public function preparedAnswers(): HasMany
    {
        return $this->hasMany(PreparedAnswer::class);
    }

    public function submittedAnswers(): HasMany
    {
        return $this->hasMany(SubmittedAnswer::class);
    }
}
