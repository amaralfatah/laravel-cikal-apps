<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceType extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function dropdown()
    {
        return InvoiceType::select('id', 'code', 'name')->where('is_active', '1')->orderBy('code', 'asc')->pluck('name', 'id');
    }
}
