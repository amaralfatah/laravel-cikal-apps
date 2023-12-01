<?php

namespace Modules\Budgeting\Services;

use Illuminate\Database\Eloquent\Builder;
use Modules\Budgeting\Entities\BudgetRequests;
use DB;

class BudgetService
{
	private mixed $starting_month;
	private mixed $financial_year;

    public const DEFAULT_APPROVAL_REQUEST = 1;

	public function __construct($starting_month = '', $financial_year = '')
	{
		$this->starting_month = $starting_month;
		$this->financial_year = $financial_year;
	}

	public static function getCurrentFinancialYear($start_month): string
	{
		$current_month                  = date ( 'Y-m' );
		$financial_year_starts          = date ( 'Y' ) . '-' . $start_month;
		$previous_financial_year_starts = date ( 'Y-m', strtotime ( "-1 year", strtotime ( $financial_year_starts ) ) );

		$financial_year =
			(strtotime ( $current_month ) < strtotime ( $financial_year_starts )) ?
				date ( 'Y', strtotime ( $previous_financial_year_starts ) ) :
				date ( 'Y', strtotime ( $financial_year_starts ) );

		return $financial_year;
	}

	public function setStartingMonth($starting_month): static
	{
		$this->starting_month = $starting_month;
		return $this;
	}

	public function getMonths(): \Illuminate\Support\Collection
	{
		$first_month = $this->financial_year . '-' . $this->starting_month;

		$months = collect ( [
			$this->readableMonth ( $first_month )
		] );

		//Init the first month
		$current_month = $first_month;

		// Iterate over the nex
		for ($i = 0; $i < 11; $i++) {
			$current_month  = date ( 'Y-m', strtotime ( "+1 months", strtotime ( $current_month ) ) );
			$readable_month = $this->readableMonth ( $current_month );
			$months->push ( $readable_month );
		}

		return $months;
	}

	public function readableMonth($date): string
	{
		return date ( 'F Y', strtotime ( $date ) );
	}

	public function quartelyBudgetToMonthly(array $months, int $quarter_budget, bool $eliminate_decimals): array
	{
		$monthly_budget = [];

		switch ( $eliminate_decimals ) {
			case true:
				$single_month     = intdiv ( $quarter_budget, 3 );
				$first_two_months = $single_month * 2;
				$last_month       = $quarter_budget - $first_two_months;

				foreach ($months as $index => $month) {
					$month_number = $index + 1;
					if ($month_number == 3) {
						$monthly_budget[$month] = $last_month;
						break;
					}
					$monthly_budget[$month] = $single_month;
				}
				break;

			case false:
				$single_month = $quarter_budget / 3;
				foreach ($months as $month) {
					$monthly_budget[$month] = $single_month;
				}
				break;
		}

		return $monthly_budget;
	}

	public function yearlyBudgetToMonthly(int $yearly_budget, bool $eliminate_decimals): array
	{
		$monthly_budget = [];

		switch ( $eliminate_decimals ) {
			case true:
				$single_month        = intdiv ( $yearly_budget, 12 );
				$first_eleven_months = $single_month * 11;
				$last_month          = $yearly_budget - $first_eleven_months;

				for ($i = 1; $i <= 12; $i++) {
					$month_number = "month_$i";
					if ($i == 12) {
						$monthly_budget[$month_number] = $last_month;
						break;
					}
					$monthly_budget[$month_number] = $single_month;
				}
				break;

			case false:
				$single_month = $yearly_budget / 12;
				for ($i = 1; $i <= 12; $i++) {
					$month_number                  = "month_$i";
					$monthly_budget[$month_number] = $single_month;
				}
				break;
		}

		return $monthly_budget;
	}

    public function getDetailBudgetRequest(): Builder
    {
        return BudgetRequests::query()
             ->with(['approval'])
             ->select('budget_requests.id as id', 'bl.name as entities_name', 'bls.name as sites_name', 'bu.name as units_name', 'budget_requests.desc',
                    'budget_requests.budget_type', 'budget_requests.amount', 'budget_requests.coa',
                    'budget_requests.created_at as date', 'budget_requests.status',
                    'budget_requests.invoice_type', 'coas.name as coa_name',
                    'budget_requests.budget_no',
                    'budget_statuses.status_id as status_id', 'budget_statuses.name as status_name',
                    'budget_statuses.color as status_color', 'budget_approvals.approval_type',
                    'budget_approvals.approval_by_budget_creator as approval_creator',
                    'budget_approvals.approval_by_budget_owner as approval_owner',
                    'budget_approvals.approval_by_budget_controller as approval_controller',
                    'budget_approval_statuses.color as approval_color_creator',
                    'budget_approval_statuses.name as approval_name_creator',
                    'budget_requests.created_by as created_by',
                    'budget_requests.business_sites_id',
                    'bo.color as approval_color_owner',
                    'bo.name as approval_name_owner',
                    'bc.color as approval_color_controller',
                    'bc.name as approval_name_controller',
                    DB::raw ( "CONCAT(COALESCE(users.surname, ''),' ',COALESCE(users.first_name, ''),' ',COALESCE(users.last_name,'')) as added_by" ))
            ->leftjoin ('business_locations as bl', 'budget_requests.business_entities_id', '=', 'bl.id')
            ->leftJoin('business_locations_sites as bls', 'budget_requests.business_sites_id', '=', 'bls.id')
            ->leftJoin('chart_of_accounts as coas', 'budget_requests.coa', '=', 'coas.id')
            ->leftJoin('business_units as bu', 'budget_requests.business_units_id', '=', 'bu.id')
            ->leftJoin('users', 'budget_requests.created_by', '=', 'users.id')
            ->leftJoin('budget_statuses', 'budget_requests.status', '=', 'budget_statuses.status_id')
            ->leftJoin('budget_approvals', 'budget_requests.id', '=', 'budget_approvals.budget_id')
            ->leftJoin('budget_approval_statuses', 'budget_approvals.approval_by_budget_creator', '=', 'budget_approval_statuses.status_id')
            ->leftJoin('budget_approval_statuses as bo', 'budget_approvals.approval_by_budget_owner', '=', 'bo.status_id')
            ->leftJoin('budget_approval_statuses as bc', 'budget_approvals.approval_by_budget_controller', '=', 'bc.status_id')
            ->orderBy('budget_requests.id', 'desc');
    }
}
