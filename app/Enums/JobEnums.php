<?php

namespace App\Enums;

class JobEnums
{
    public static function categories(): array
    {
        return [
            'fulltime' => 'Full-Time',
            'contract' => 'Contract',
            'parttime' => 'Part-Time',
            'internship' => 'Internship',
            'freelance' => 'Freelance',
        ];
    }

    public static function levels(): array
    {
        return [
            'freshgrad' => 'Freshgrad',
            'junior' => 'Junior (1-3 YoE)',
            'mid' => 'Mid (4-5 YoE)',
            'senior' => 'Senior (>5 YoE)',
        ];
    }

    public static function workTypes(): array
    {
        return [
            'onsite' => 'Onsite',
            'remote' => 'Remote',
            'hybrid' => 'Hybrid',
        ];
    }
}
