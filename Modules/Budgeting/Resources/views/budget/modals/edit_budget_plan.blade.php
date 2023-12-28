<!-- Modal -->
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="editYearlyModalTitle">
					{{ $title }}
				</h4>
				<p class="modal-title" id="editYearlyModalTitle">
					{{ $coa_name }}
					{{ trans_choice('accounting::general.budget', 1) }} {{ $financial_year }}
				</p>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<form action="{{ url('accounting/budget/update_yearly_budget') }}" method="post">
				@csrf
				<div class="modal-body">

{{--					<input type="hidden" name="business_id" v-model="business_id">--}}

{{--					<input type="hidden" name="chart_of_account_id" v-model="chart_of_account_id">--}}

					<input type="hidden" name="financial_year" value="financial_year">

					<div class="form-group">
						<label for="yearly_budget"> {{ trans_choice('accounting::general.budget', 1) }} {{$input_label}} {{ $financial_year }}</label>
						<input class="form-control" id="yearly_budget" name="yearly_budget" value="0">
					</div>

					<div class="form-group">
						<div class="checkbox">
							<label>
								<input class="input-icheck" name="eliminate_decimals" type="checkbox"
								       v-model="eliminate_decimals">
								Eliminate decimals (Recommended if you wish to avoid rounding off loss)
							</label>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Save changes</button>
				</div>

			</form>

		</div>
	</div>
