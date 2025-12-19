<?php

namespace App\Http\Resources;

use App\Enums\JobEnums;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class CareerDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $categories = JobEnums::categories();
        $workTypes = JobEnums::workTypes();
        $levels = JobEnums::levels();

        return [
            'id' => $this->id,
            'company' => $this->company?->name,
            'position' => $this->position,
            'category' => $categories[$this->category] ?? $this->category,
            'level' => $levels[$this->level] ?? $this->level,
            'minimal_requirement' => $this->minimal_requirement,
            'work_type' => $workTypes[$this->work_type] ?? $this->work_type,
            'location' => $this->location,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'deadline' => $this->deadline
                ? 'Ends in ' . \Carbon\Carbon::parse($this->deadline)
                    ->diffForHumans([
                        'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE,
                    ])
                : null,
            'job_description' => $this->job_description,
            'qualification' => $this->qualification,
        ];
    }
}
