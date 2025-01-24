<?php

namespace App\Enums;

class BillingTypeEnum
{
    const CREDIT = 'credit';
    const DEBIT = 'debit';

    public static function toArray(): array
    {
        return [
            self::CREDIT,
            self::DEBIT
        ];
    }
}