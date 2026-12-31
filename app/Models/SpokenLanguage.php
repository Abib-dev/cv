<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SpokenLanguage extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function cvs(): BelongsToMany
    {
        return $this->belongsToMany(Cv::class, 'cv_spoken_language')->withPivot(['level', 'sort_order']);
    }
}
