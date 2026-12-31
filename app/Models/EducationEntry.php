<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EducationEntry extends Model
{
    use HasFactory;

    protected $fillable = ['year', 'title', 'school', 'start_date', 'end_date', 'image_url'];

    public function cvs(): BelongsToMany
    {
        return $this->belongsToMany(Cv::class, 'cv_education_entry')->withPivot('sort_order');
    }
}
