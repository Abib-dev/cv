<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProfileLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'name', 'url', 'description', 'is_primary',
        'is_public', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'is_public' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function cvs(): BelongsToMany
    {
        return $this->belongsToMany(Cv::class, 'cv_profile_link')->withPivot('sort_order');
    }
}
