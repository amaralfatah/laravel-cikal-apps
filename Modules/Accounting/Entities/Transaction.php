<?php

namespace Modules\Accounting\Entities;

use App\BusinessUnits;
use App\Transaction as AppTransaction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Modules\Budgeting\Entities\BudgetRequests;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends AppTransaction
{
	use SoftDeletes;
	protected $appends = [ 'days_passed', 'amount_due' ];
    protected $guarded = [];

    public static function getDaysPassedOptions()
    {
        return [
            'one_to_thirty_past_due' => trans('accounting::general.one_to_thirty_past_due'),
            'thirty_one_to_sixty_past_due' => trans('accounting::general.thirty_one_to_sixty_past_due'),
            'sixty_one_to_ninety_past_due' => trans('accounting::general.sixty_one_to_ninety_past_due'),
            'ninety_one_to_one_hundred_and_eighty_past_due' => trans('accounting::general.ninety_one_to_one_hundred_and_eighty_past_due'),
            'one_hundred_and_eighty_one_to_three_hundred_and_sixty_past_due' => trans('accounting::general.one_hundred_and_eighty_one_to_three_hundred_and_sixty_past_due'),
            'three_hundred_and_sixty_one_and_over_past_due' => trans('accounting::general.three_hundred_and_sixty_one_and_over_past_due')
        ];
    }

	public static function getPayrollGroups()
	{
		return Transaction::where ( 'transactions.business_id', session ( 'business.id' ) )
		                  ->where ( 'transactions.type', 'payroll' )
		                  ->join ( 'users as u', 'u.id', '=', 'transactions.expense_for' )
		                  ->leftJoin ( 'categories as dept', 'u.essentials_department_id', '=', 'dept.id' )
		                  ->leftJoin ( 'categories as dsgn', 'u.essentials_designation_id', '=', 'dsgn.id' )
		                  ->leftJoin ( 'essentials_payroll_group_transactions as epgt', 'transactions.id', '=', 'epgt.transaction_id' )
		                  ->select ( [
			                  'transactions.id as transaction_id',
			                  'u.id as user_id',
			                  DB::raw ( "CONCAT(COALESCE(u.surname, ''), ' ', COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, '')) as user" ),
			                  'final_total',
			                  'transaction_date',
			                  'ref_no',
			                  'transactions.payment_status',
			                  'dept.name as department',
			                  'dsgn.name as designation',
			                  'epgt.payroll_group_id as id'
		                  ] )
		                  ->get ()
		;
	}

	public function journal_entry()
	{
		return $this->belongsTo ( JournalEntry::class, 'journal_entry_id' )->withDefault ();
	}

	public function scopeExpenses($query)
	{
		return $query->whereIn ( 'transactions.type', [ 'expense', 'expense_refund' ] )
		             ->selectRaw ( 'COALESCE(total_before_tax + tax_amount, 0) AS amount' )
		;
	}

	public function scopeIncome($query)
	{
		return $query->whereIn ( 'transactions.type', [ 'income', 'income_refund' ] )
		             ->selectRaw ( 'COALESCE(total_before_tax + tax_amount, 0) AS amount' )
		;
	}

	public function scopeForBusiness($query)
	{
		return $query->where ( 'transactions.business_id', session ( 'business.id' ) );
	}

    public function getDaysPassedAttribute()
    {
        $days = now()->diffInDays($this->transaction_date);

        if($days <= 30) {
            return 'one_to_thirty_past_due';
        } elseif($days <= 60) {
            return 'thirty_one_to_sixty_past_due';
        } elseif($days <= 90) {
            return 'sixty_one_to_ninety_past_due';
        } elseif($days <= 180) {
            return 'ninety_one_to_one_hundred_and_eighty_past_due';
        } elseif($days <= 360) {
            return 'one_hundred_and_eighty_one_to_three_hundred_and_sixty_past_due';
        } else {
            return 'three_hundred_and_sixty_one_and_over_past_due';
        }
    }

	public function getAmountDueAttribute()
	{
		return $this->total_before_tax - $this->tax_amount;
	}

	public function getTransactionTypeAttribute($value)
	{
		return ucfirst ( str_replace ( '_', ' ', $value ) );
	}

	public function getTransactionDateAttribute($value)
	{
		$date = date_create ( $value );
		return date_format ( $date, "Y-m-d" );
	}

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnits::class, 'business_units_id');
    }

    public function TransactionPayments(): HasMany
    {
        return $this->hasMany ( TransactionPayment::class,);
    }

    public function budgetRequest(): BelongsTo
    {
        return $this->belongsTo ( BudgetRequests::class, 'ref_no','budget_no' );
    }
}
