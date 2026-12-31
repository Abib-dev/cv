<?php

namespace App\Models;

use App\Enums\ApplicationEventType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationEvent extends Model
{
    use HasFactory;

    protected $fillable = ['application_id', 'type', 'occurred_at', 'completed', 'notes'];

    protected function casts(): array
    {
        return [
            'type' => ApplicationEventType::class,
            'occurred_at' => 'datetime',
            'completed' => 'boolean',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
