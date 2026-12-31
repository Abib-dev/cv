<?php

namespace App\Models;

use App\Enums\AttachmentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'type', 'path', 'original_name', 'mime_type', 'size',
    ];

    protected function casts(): array
    {
        return [
            'type' => AttachmentType::class,
            'size' => 'integer',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
