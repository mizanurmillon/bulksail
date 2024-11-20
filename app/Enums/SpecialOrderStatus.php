<?php

namespace App\Enums;

use Rexlabs\Enum\Enum;
use function Laravel\Prompts\select;

class SpecialOrderStatus extends Enum
{
    const PENDING = 'pending';
    const APPROVED = 'approved';
    const CANCELED = 'cancelled';
    public static function map() : array
    {
        return [
            self::PENDING    => 'yellow',
            self::APPROVED  => 'green',
            self::CANCELED   => 'red',
        ];
    }
}
