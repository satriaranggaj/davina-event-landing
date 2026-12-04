<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $appends = ['slug'];

    protected $fillable = [
        'title',
        'description',
        'icon',
        'sort_order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function getSlugAttribute(): string
    {
        return Str::slug($this->title);
    }
}
