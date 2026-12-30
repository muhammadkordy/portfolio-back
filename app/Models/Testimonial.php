<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'role', 'company', 'quote_ar', 'quote_en', 'photo_path', 'consent', 'order', 'active'];

    protected $casts = [
        'order' => 'integer',
        'active' => 'boolean',
        'consent' => 'boolean',
    ];

    protected $appends = ['photo_url'];

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }
}
