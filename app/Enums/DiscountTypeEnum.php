<?php

namespace App\Enums;

class DiscountTypeEnum
{
    const D_CTM = 'discounts_ctm';
    const D_SIBLINGS = 'discounts_siblings';
    const D_MARKETING = 'discounts_marketing';
    const D_ANUAL = 'discounts_annual';
    const D_OTHERS = 'discounts_others';

    public static function toArray() : array
    {
        return [
            self::D_CTM,
            self::D_SIBLINGS,
            self::D_MARKETING,
            self::D_ANUAL,
            self::D_OTHERS
        ];
    }
}