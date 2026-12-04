<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'city',
        'sub_region',
        'event_category',
        'area',
        'event_date',
        'date_label',
        'equipment',
        'description',
        'overview_paragraphs',
        'equipment_breakdown',
        'service_area_districts',
        'service_id',
        'image',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date:Y-m-d',
            'overview_paragraphs' => 'array',
            'equipment_breakdown' => 'array',
            'service_area_districts' => 'array',
            'active' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
