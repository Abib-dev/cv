<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WorkExperience extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'date', 'title', 'organization', 'location',
        'employment_type', 'bullets', 'technologies', 'image_url',
    ];

    protected function casts(): array
    {
        return ['bullets' => 'array', 'technologies' => 'array'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function cvs(): BelongsToMany
    {
        return $this->belongsToMany(Cv::class, 'cv_work_experience')->withPivot('sort_order');
    }
}
