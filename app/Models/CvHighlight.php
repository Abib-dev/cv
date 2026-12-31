<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvHighlight extends Model
{
    use HasFactory;

    protected $fillable = ['cv_id', 'value', 'label', 'sort_order'];

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Cv::class);
    }
}
