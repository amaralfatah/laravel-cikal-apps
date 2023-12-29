<div class="col-sm-12">
	<br>
	<div class="table-responsive">
		<table class="table table-bordered table-striped datatable" id="transfers_table">
			<thead>
			<tr>
				<th rowspan="2"></th>
				<th rowspan="2" class="text-center">{{ trans('account.account') }}</th>
				@foreach ($months as $month)
					<th colspan="3" class="text-center">{{ $month }}</th>
				@endforeach
			</tr>
			<tr>
				@foreach ($months as $month)
					<th class="text-center">{{ trans('BUDGET') }}</th>
					<th class="text-center">{{ trans('ACTUAL') }}</th>
					<th class="text-center">{{ trans('OVER BUDGET') }}</th>
				@endforeach
			</tr>
			</thead>
			<tbody>
			@foreach ($chart_of_accounts as $chart_of_account)
				<tr>
					<td>
						<div class="btn-group">
							<button href="#" class="btn btn-info dropdown-toggle btn-xs" data-toggle="dropdown"
							        aria-expanded="false">
								{{ trans_choice('accounting::lang.action', 1) }}
								<span class="caret"></span><span class="sr-only"></span>
							</button>

							<div class="dropdown-menu dropdown-menu-left">
								<a href="#" class="dropdown-item" data-toggle="modal" data-target="#editMonthlyModal"
								   chart_of_account_id="{{ $chart_of_account->id }}" @click="onClickEditBudget">
									<i class="fas fa-edit"></i>{{ trans_choice('accounting::lang.edit', 1) }}
								</a>
							</div>
						</div>
					</td>
					<td>{{ $chart_of_account->name }}</td>
					@php
						$budget = $chart_of_account->budget;
						$actual = $chart_of_account->monthamount ?? 0;
					@endphp

					@for ($month_number = 1; $month_number <= 12; $month_number++)
						@php
							$month = 'month_' . $month_number;
							$budget_amount = $budget[$month];
							$over_budget = $actual - $budget_amount;
							$over_budget_class = ($over_budget < 0) ? 'text-danger' : 'text-success';
						@endphp

								<!-- BUDGET -->
						<td class="{{ $month }} text-center">{{ number_format($budget_amount, 2) }}</td>

						<!-- ACTUAL -->
						<td class="{{ 'actual' }} text-center">{{ number_format($actual, 2) }}</td>

						<!-- OVER BUDGET -->
						<td class="{{ $month }} {{ $over_budget_class }} text-center">{{ number_format($over_budget, 2) }}</td>
					@endfor

				</tr>
			@endforeach
			</tbody>
		</table>
	</div>
</div>

@include('accounting::budget.modals.edit_monthly_modal')
