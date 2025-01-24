<?php

namespace App\Enums;
class PaymentTermEnum
{
    const MONTHLY = 'monthly';
    const TERM = 'term';
    const ANNUAL = 'annual';

    public static function toArray(): array
    {
        return [
            self::MONTHLY,
            self::TERM,
            self::ANNUAL
        ];
    }
}