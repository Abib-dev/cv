<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = ['year', 'title', 'issuer', 'image_url'];

    public function cvs(): BelongsToMany
    {
        return $this->belongsToMany(Cv::class, 'certification_cv')->withPivot('sort_order');
    }
}
