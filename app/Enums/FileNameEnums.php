<?php

namespace App\Enums;

class FileNameEnums
{
    public static function name(): array
    {
        return [
            'Datasheet' => 'Datasheet',
            'Instruction Manual' => 'Instruction Manual',
            'Firmware' => 'Firmware',
            'Other' => 'Other',
        ];
    }
}
