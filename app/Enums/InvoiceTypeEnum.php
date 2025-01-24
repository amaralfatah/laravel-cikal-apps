<?php

namespace App\Enums;

class InvoiceTypeEnum
{
    const ANNUAL_FEE = 'annual_fee';
    const DAYCARE = 'daycare_and_pop_up';
    const EVENTS = 'events';
    const FIELDTRIPS = 'fieldtrips';
    const LATE_CHARGES = 'late_charges';
    const OTHERS = 'others';
    const PSIKOTES = 'psikotes';
    const SALES_MERCH = 'sales_of_merchandise_and_uniform';
    const STUDENT_DEV = 'student_development';
    const TUITION_FEE = 'tuition_fee';

    public static function toArray(): array
    {
        return [
            self::ANNUAL_FEE,
            self::DAYCARE,
            self::EVENTS,
            self::FIELDTRIPS,
            self::LATE_CHARGES,
            self::OTHERS,
            self::PSIKOTES,
            self::SALES_MERCH,
            self::STUDENT_DEV,
            self::TUITION_FEE
        ];
    }
}