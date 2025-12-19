<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documentary extends Model
{
    protected $fillable = [
        'tab',
        'description',
        'images',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public const TABS = [
        'training_development' => 'Training & Development',
        'company_event' => 'Company Event',
        'team_activities' => 'Team Activities',
    ];
}
