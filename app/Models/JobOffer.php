<?php

namespace App\Models;

use App\Enums\ContractType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOffer extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'title', 'contract_type', 'source', 'url', 'city',
        'salary', 'deadline', 'rating', 'personal_notes', 'language',
    ];

    protected function casts(): array
    {
        return [
            'contract_type' => ContractType::class,
            'deadline' => 'date',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(JobOfferSnapshot::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'job_offer_skill');
    }
}
