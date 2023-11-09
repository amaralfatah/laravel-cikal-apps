<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class BusinessSchoolType extends Model
{
    /**
	 * The table associated with the model.
	 *
	 * @var string
	 */
	protected $table = 'business_school_types';

	/**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = [ 'id' ];


    /**
	 * Return list of locations for a business
	 *
	 * @param int $business_id
	 * @param bool $show_all = false
	 * @param array $receipt_printer_type_attribute =
	 * @return \Illuminate\Support\Collection
     */

	public static function forDropdown($business_id, $show_all = false, $receipt_printer_type_attribute = false, $append_id = true, $check_permission = true): \Illuminate\Support\Collection
    {
		$query = BusinessSchoolType::where ( 'business_id', $business_id );

		if ($append_id) {
			$query->select (
				DB::raw ( "IF(id IS NULL OR id='', name, CONCAT(name, ' (', name, ')')) AS name" ),
				'id'
			);
		}

		$result = $query->get ();

		$locations = $result->pluck ( 'name', 'id' );

        return $locations;
	}


}
