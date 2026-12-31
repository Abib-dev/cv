<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CandidateProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name', 'role', 'location', 'email', 'phone', 'website',
        'mobility', 'driving_license', 'work_schedule', 'qr_code', 'avatar_url',
    ];

    public function cvs(): HasMany
    {
        return $this->hasMany(Cv::class);
    }
}
