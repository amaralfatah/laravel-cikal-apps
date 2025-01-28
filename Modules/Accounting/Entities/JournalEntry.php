<?php

namespace Modules\Accounting\Entities;

use App\BusinessEntities;
use App\BusinessUnits;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\User;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\EnrollmentManagements\Entities\EnrollmentInvoice;

class JournalEntry extends Model
{
	protected $table    = "journal_entries";
	protected $guarded = [];

	public function chart_of_account(): HasOne
	{
		return $this->hasOne(ChartOfAccount::class, 'id', 'chart_of_account_id')->withDefault();
	}

	public function business_location(): HasOne
	{
		return $this->hasOne(BusinessLocation::class, 'id', 'location_id')
			->where('business_locations.business_id', session('business.id'))
			->withDefault();
	}

	public function budget_request(): HasOne
	{
		return $this->hasOne(BudgetRequests::class, 'coa', 'chart_of_account_id')
			->withDefault([
				'budget_no' => "-",
				'invoice_number' => "-"
			]);
	}

	public function entities(): HasOne
	{
		return $this->hasOne(BusinessEntities::class, 'id', 'business_sites_id');
	}

	public function units(): HasOne
	{
		return $this->hasOne(BusinessUnits::class, 'id', 'business_units_id');
	}

	public function created_by(): HasOne
	{
		return $this->hasOne(User::class, 'id', 'created_by_id')->withDefault();
	}

	public function transactions(): HasOne
	{
		// return $this->hasOne(\App\Transaction::class, 'journal_entry_id', 'id');
		return $this->hasOne(\App\Transaction::class, 'journal_no', 'transaction_number');
	}

	public function scopeNotReversed($query)
	{
		return $query->where('reversed', 0);
	}

	public function scopeReconcileEntry($query)
	{
		return $query->where('transaction_type', 'reconcile_entry');
	}

	public function scopeForBusiness($query)
	{
		return $query->whereHas('business_location', function ($q) {
			$q->where('business_locations.business_id', session('business.id'));
		});
	}

	public function getAmountAttribute()
	{
		return $this->credit - $this->debit;
	}

	public function enrollment_invoice() : HasOne
	{
		return $this->hasOne(EnrollmentInvoice::class, 'transaction_number', 'transaction_number');
	}
}
