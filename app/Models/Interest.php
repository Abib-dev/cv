<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Interest extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'image_url'];

    public function cvs(): BelongsToMany
    {
        return $this->belongsToMany(Cv::class, 'cv_interest')->withPivot('sort_order');
    }
}
