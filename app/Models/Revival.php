<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revival extends Model
{
    protected $fillable = [
        'full_name',
        'group_church',
        'age',
        'minister',
        'emergency_number',
        'confirmed',
        'event_id',
    ];

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'confirmed' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
