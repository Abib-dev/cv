<?php

namespace App\Models;

use App\Enums\SkillCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'category', 'image_url'];

    protected function casts(): array
    {
        return ['category' => SkillCategory::class];
    }

    public function cvs(): BelongsToMany
    {
        return $this->belongsToMany(Cv::class, 'cv_skill')->withPivot(['detail', 'sort_order']);
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_skill')->withPivot('sort_order');
    }

    public function jobOffers(): BelongsToMany
    {
        return $this->belongsToMany(JobOffer::class, 'job_offer_skill');
    }
}
