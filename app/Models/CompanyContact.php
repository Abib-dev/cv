<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompanyContact extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'name', 'role', 'notes'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function channels(): HasMany
    {
        return $this->hasMany(CompanyContactChannel::class)->orderBy('sort_order');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }
}
