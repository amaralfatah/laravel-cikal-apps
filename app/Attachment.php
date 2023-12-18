<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    protected $guarded = [];
    protected $appends = [ 'document_url' ];
    use HasFactory, SoftDeletes;

    public function getDocumentUrlAttribute()
    {
        return $this->path ? Storage::disk('public')->url($this->path) : null;
    }
}
