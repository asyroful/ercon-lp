<?php

namespace App\Enums;

class ProjectEnums
{
    public static function areas(): array
    {
        return [
            'sumatra'    => 'Sumatra',
            'jawa'       => 'Jawa',
            'kalimantan' => 'Kalimantan',
            'sulawesi'   => 'Sulawesi',
            'papua'      => 'Papua',
            'bali'       => 'Bali',
            'ntb'        => 'Nusa Tenggara Barat',
            'maluku'     => 'Maluku',
            'batam'      => 'Batam',
        ];
    }

    public static function status(): array
    {
        return [
            'completed' => 'Completed',
            'ongoing'   => 'Ongoing',
        ];
    }
}
