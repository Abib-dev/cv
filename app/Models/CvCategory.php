<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CvCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function cvs(): HasMany
    {
        return $this->hasMany(Cv::class);
    }
}
