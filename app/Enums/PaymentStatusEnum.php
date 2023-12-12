<?php

namespace App\Enums;

use Illuminate\Support\Str;

class PaymentStatusEnum
{
    const DOE = 'due';
    const PARTIAL = 'partial';
    const PAID = 'paid';
    const WAITING = 'waiting';
}