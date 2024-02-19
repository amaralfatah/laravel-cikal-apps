<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class FtaStatus extends Model
{
    use HasUuids;

    protected $table   = 'fta_status';
    protected $guarded = [];

    protected static function boot(): void
    {
        parent::boot();
        static::addGlobalScope('isShow', function ($query) {
            $query->where('is_show', 1);
            $query->orderBy('name', 'ASC');
        });
    }

}
