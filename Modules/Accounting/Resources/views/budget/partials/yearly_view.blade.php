<div class="col-sm-12">
	<br>
	<div class="table-responsive">
		<table class="table table-bordered table-striped datatable" id="transfers_table">
			<thead>
			<tr>
				<th></th>
				<th class='text-center'>{{ trans('account.account') }}</th>
				<th colspan="3" class='text-center'>{{ Request::get('year') }}</th>
			</tr>
			<tr>
				<th></th>
				<th></th>
				<th class='text-center'>{{ trans('BUDGET') }}</th>
				<th class='text-center'>{{ trans('ACTUAL') }}</th>
				<th class='text-center'>{{ trans('OVER BUDGET') }}</th>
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
								<a href="#" class="dropdown-item" data-toggle="modal" data-target="#editYearlyModal"
								   chart_of_account_id="{{ $chart_of_account->id }}" @click="onClickEditBudget">
									<i class="fas fa-edit"></i>{{ trans_choice('accounting::lang.edit', 1) }}
								</a>
							</div>
						</div>
					</td>

					<td>{{ $chart_of_account->name }}</td>

					{{-- Yearly Budget Data --}}
					<td class="{{ $financial_year }}">{{ number_format($chart_of_account->budget->yearly, 2) }}</td>
					<td class="{{ $financial_year }}">{{ number_format($chart_of_account->yearsAmount, 2) }}</td>
					<td class="{{ $financial_year }}">{{--{{ number_format($chart_of_account->budget->yearly, 2) }}--}}
						@php
							$budget = floatval($chart_of_account->budget->yearly);
							$actual = floatval($chart_of_account->yearsAmount ?? 0);
							$over_budget = max($actual - $budget, 0);
							$percentage = ($budget > 0) ? ($over_budget / $budget) * 100 : 0;
						@endphp
						{{ $percentage }}%
					</td>

				</tr>
			@endforeach
			</tbody>
		</table>
	</div>
</div>
@include('accounting::budget.modals.edit_yearly_modal')
