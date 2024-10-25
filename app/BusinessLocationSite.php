<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\CoaHasLocation;

class BusinessLocationSite extends Model
{
    use HasFactory, SoftDeletes;

    protected $id = 'id';
    protected $table = 'business_locations_sites';
    protected $guarded = [];

    /**
     * Get list of business location sites for dropdown options.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  bool  $checkPermission
     * @param  bool  $paginate
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function forOptions(Request $request, bool $checkPermission = true, bool $paginate = true)
    {
        $user = User::findOrFail(Auth::id());
        $businessId = session('business.id');

        $query = BusinessLocationSite::select(['business_locations_sites.*'])
            ->addSelect(DB::raw("IF(business_locations_sites.business_sites_id IS NULL OR business_locations_sites.business_sites_id='', business_locations_sites.name, CONCAT(business_locations_sites.name, ' (', CONCAT(business_locations_sites.alias,' - ',business_locations.location_id), ')')) AS label"))
            ->leftJoin('business_locations', 'business_locations_sites.business_sites_id', '=', 'business_locations.id')
            ->where('business_locations_sites.business_id', $businessId)
            ->whereNull('business_locations_sites.deleted_at')
            ->when($request->filled('business_location_id'), function ($query) use ($request) {
                // @note: business_sites_id is the entity id
                $query->where('business_locations_sites.business_sites_id', $request->business_location_id);
            })->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('business_locations_sites.name', 'like', '%' . $request->search . '%')
                        ->orWhere('business_locations_sites.alias', 'like', '%' . $request->search . '%')
                        ->orWhereRaw("CONCAT(business_locations_sites.name, ' (', business_locations_sites.alias, ')') like ?", ['%' . $request->search . '%']);
                });
            })
            ->when($request->filled('exclude_id'), function ($query) use ($request) {
                $query->where('id', '!=', $request->exclude_id);
            })
            ->when($request->filled('include_id'), function ($query) use ($request) {
                $query->orWhere('id', $request->include_id);
            });

        if ($checkPermission) {
            $permittedSiteIds = $user->permitted_locations_entities();

            if ($permittedSiteIds != 'all') {
                $query->whereIn('business_locations_sites.id', $permittedSiteIds);
            }
        }

        if (!$paginate) {
            return $query->get();
        }

        return $query->paginate($request->size ?? 99999999);
    }

    public static function forDropdown($business_id,)
    {
        $query = BusinessLocationSite::where('business_id', $business_id);
        $result = $query->orderBy('name', 'asc')->get();

        $sites = $result->pluck('name', 'id');

        return $sites;
    }

    public function businessEntity(): BelongsTo
    {
        return $this->belongsTo(BusinessLocation::class, 'business_sites_id', 'id');
    }

    public function coaHasLocations(): HasMany
    {
        return $this->hasMany(CoaHasLocation::class, 'business_sites_id', 'id');
    }
}
