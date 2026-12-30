<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'category', 'scope', 'key_result', 'role', 'methods', 'output',
        'title_ar', 'category_ar', 'scope_ar', 'key_result_ar', 'role_ar', 'methods_ar', 'output_ar',
        'icon', 'visual', 'report_url', 'order', 'active',
    ];

    protected $casts = [
        'order' => 'integer',
        'active' => 'boolean',
    ];
}
