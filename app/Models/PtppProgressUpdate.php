<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PtppProgressUpdate extends Model
{
    protected $fillable = [
        'ptpp_request_id',
        'user_id',
        'progress_percent',
        'notes',
        'photo_path',
        'additional_photo_paths',
        'photo_names',
        'recorded_at',
    ];

    protected $casts = [
        'progress_percent' => 'integer',
        'additional_photo_paths' => 'array',
        'photo_names' => 'array',
        'recorded_at' => 'datetime',
    ];

    /** @return list<string> */
    public function photoPaths(): array
    {
        return $this->photo_path === null
            ? []
            : [$this->photo_path, ...($this->additional_photo_paths ?? [])];
    }

    public function ptppRequest(): BelongsTo
    {
        return $this->belongsTo(PtppRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
