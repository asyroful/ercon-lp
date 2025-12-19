<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

class Career extends Model
{
    protected $fillable = [
        'position',
        'category',
        'job_description',
        'qualification',
        'level',
        'minimal_requirement',
        'work_type',
        'location',
        'salary_min',
        'salary_max',
        'deadline',
        'company_id',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class)
            ->orderBy('companies.id', 'asc');
    }

    protected static function booted()
    {
        static::created(function ($career) {
            $career->slug = Str::slug($career->position) . '-' . Hashids::encode($career->id);
            $career->saveQuietly();
        });

        static::updating(function ($career) {
            if ($career->isDirty('position')) {
                $career->slug = Str::slug($career->position) . '-' . Hashids::encode($career->id);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where(function ($query) {
            $query->whereDate('deadline', '>=', now())
                ->orWhereNull('deadline');
        });
    }
}
