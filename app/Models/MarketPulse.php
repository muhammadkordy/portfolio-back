<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MarketPulse extends Model
{
    protected $fillable = [
        'episode_no', 'week_start', 'week_end', 'total_value_bn', 'prev_value_bn',
        'transactions_m', 'prev_transactions_m', 'sectors', 'movers', 'cities',
        'script_ar', 'script_en', 'source_url', 'published', 'audio_path',
    ];

    protected $casts = [
        'episode_no' => 'integer',
        'week_start' => 'date:Y-m-d',
        'week_end' => 'date:Y-m-d',
        'total_value_bn' => 'float',
        'prev_value_bn' => 'float',
        'transactions_m' => 'float',
        'prev_transactions_m' => 'float',
        'sectors' => 'array',
        'movers' => 'array',
        'cities' => 'array',
        'published' => 'boolean',
    ];

    protected $appends = ['audio_url'];

    protected $hidden = ['audio_path'];

    public function getAudioUrlAttribute(): ?string
    {
        return $this->audio_path ? Storage::disk('public')->url($this->audio_path) : null;
    }
}
