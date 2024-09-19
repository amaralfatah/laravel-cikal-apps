<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessLocationSite extends Model
{
    use HasFactory, SoftDeletes;

    protected $id = 'id';
    protected $table = 'business_locations_sites';
    protected $guarded = [];
}
