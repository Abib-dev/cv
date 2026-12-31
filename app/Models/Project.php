<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'role', 'technologies', 'bullets', 'repository_url',
        'demo_url', 'link_label', 'image_path', 'image_url', 'start_date',
        'end_date', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'bullets' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function cvs(): BelongsToMany
    {
        return $this->belongsToMany(Cv::class, 'cv_project')->withPivot('sort_order');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'project_skill')->withPivot('sort_order');
    }
}
