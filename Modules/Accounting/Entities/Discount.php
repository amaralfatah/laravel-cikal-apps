<?php

namespace Modules\Accounting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Discount extends Model
{
	/**
	 * The attributes that should be mutated to dates.
	 *
	 * @var array
	 */
	protected $dates = [ 'starts_at', 'ends_at' ];

	/**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = [ 'id' ];

	public function variations()
	{
		return $this->belongsToMany ( \App\Variation::class, 'discount_variations', 'discount_id', 'variation_id' );
	}

    public function category():BelongsTo
    {
        return $this->belongsTo(\App\Category::class);
    }
}
