<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image',
        'author',
        'published_at',
        'calculator_type',
        'checklist_heading',
        'checklist_items',
        'faqs',
        'cta_heading',
        'cta_text',
        'cta_button',
        'whatsapp_message',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'checklist_items' => 'array',
            'faqs' => 'array',
            'active' => 'boolean',
        ];
    }
}
