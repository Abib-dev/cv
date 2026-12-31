<?php

namespace App\Models;

use App\Enums\CompanyContactChannelType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyContactChannel extends Model
{
    use HasFactory;

    protected $fillable = ['company_contact_id', 'type', 'label', 'value', 'sort_order'];

    protected function casts(): array
    {
        return ['type' => CompanyContactChannelType::class];
    }

    public function companyContact(): BelongsTo
    {
        return $this->belongsTo(CompanyContact::class);
    }
}
