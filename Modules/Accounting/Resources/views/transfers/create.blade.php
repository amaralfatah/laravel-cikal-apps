<div class="modal-dialog" role="document">
	@can('accounting.transfers.create')
		<div class="modal-content">
			<form method="post" id="fund_transfer_form" action="{{ url('accounting/transfers/store') }}" enctype="multipart/form-data">
				@csrf
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
					<h4 class="modal-title">@lang('account.fund_transfer')</h4>
				</div>

				<div class="modal-body">
					<div class="col-md-12">
						@if(empty($only) || in_array('location_id', $only))
							<div class="form-group">
								{!! Form::label('location_id', __('Business Entities') . ':') !!}
								{!! Form::select('location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]) !!}
							</div>
						@endif

						@if(empty($only) || in_array('transfer_create_filter_site_id', $only))
							<div class="form-group">
								{!! Form::label('transfer_create_filter_site_id', __('Business Sites') . ':') !!}
								{!! Form::select('transfer_create_filter_site_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]) !!}
							</div>
						@endif

						@if(empty($only) || in_array('transfer_create_filter_unit_id', $only))
							<div class="form-group">
								{!! Form::label('transfer_create_filter_unit_id', __('Business Units') . ':') !!}
								{!! Form::select('transfer_create_filter_unit_id', $businessUnits, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]) !!}
							</div>
						@endif

							<div class="form-group">
								<label for="currency_id">{{ trans_choice('accounting::lang.currency', 1) }}</label>
								<select name="currency_id" id="currency_id" class="form-control" required>
									<option value="">{{ trans_choice('accounting::lang.select', 1) }}</option>
									@foreach($currencies as $currency)
										<option value="{{ $currency->id }}">{{ $currency->currency }}</option>
									@endforeach
								</select>
							</div>


							<div class="form-group">
							<label for="amount">{{ trans_choice('accounting::lang.amount', 1) }}</label>
							<input type="text" name="amount" id="amount" class="form-control numeric" required>
						</div>

						<div class="form-group">
							<label for="debit">{{ trans_choice('accounting::general.transfer_from', 1) }}</label>
							<select name="debit" id="debit" class="form-control" required>
								<option value="" disabled selected>{{ trans_choice('accounting::lang.select', 1) }}</option>
								@foreach ($chart_of_accounts as $key)
									<option value="{{ $key->id }}">{{ $key->name }}</option>
								@endforeach
							</select>
						</div>

						<div class="form-group">
							<label for="credit">{{ trans_choice('accounting::general.transfer_to', 1) }}</label>
							<select name="credit" id="credit" class="form-control" required>
								<option value="" disabled selected>{{ trans_choice('accounting::lang.select', 1) }}</option>
								@foreach ($chart_of_accounts as $key)
									<option value="{{ $key->id }}">{{ $key->name }}</option>
								@endforeach
							</select>
							<span class="text-danger" id="same_account_error" style="display: none;">
                                {{ __('accounting::general.transfer_accounts_same') }}
                            </span>
						</div>

						<div class="form-group">
							{!! Form::label('date', __('messages.date') . ':*') !!}
							<div class="input-group date">
								{!! Form::text('date', date('Y-m-d'), ['class' => 'form-control datepicker', 'required', 'readonly']) !!}
								<span class="input-group-addon" id="date_addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
							</div>
						</div>

						<div class="form-group">
							<label for="reference">{{ trans_choice('accounting::general.reference', 1) }}</label>
							<input type="text" name="reference" id="reference" class="form-control">
						</div>

						<div class="form-group">
							<label for="payment_type_id">{{ trans_choice('accounting::lang.payment', 1) }} {{ trans_choice('accounting::lang.type', 1) }}</label>
							<select name="payment_type_id" id="payment_type_id" class="form-control">
								@foreach ($payment_types as $payment_type)
									<option value="{{ $payment_type->id }}">{{ $payment_type->name }}</option>
								@endforeach
							</select>
						</div>

						<div class="form-group">
							<label for="receipt">{{ trans_choice('accounting::lang.transaction', 1) }}</label>
							<input type="text" name="receipt" id="receipt" class="form-control">
						</div>

						<div class="form-group">
							<label for="notes">{{ trans_choice('accounting::lang.note', 2) }}</label>
							<textarea name="notes" id="notes" class="form-control"></textarea>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
					<button type="submit" class="btn btn-primary" id="submit_btn">{{ trans_choice('accounting::lang.save', 1) }}</button>
				</div>
			</form>
		</div>
	@endcan
</div>

<script>
	$(document).ready(function() {
		// Initialize Select2
		$('.select2').select2();

		// Initialize Datepicker
		$('.datepicker').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});

		// Format amount input
		$('#amount').on('input', function() {
			let value = $(this).val().replace(/[^\d]/g, '');
			$(this).val(value.replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
		});

		// Check if debit and credit accounts are same
		function checkSameAccount() {
			const debit = $('#debit').val();
			const credit = $('#credit').val();
			const sameAccount = debit && credit && debit === credit;

			$('#same_account_error').toggle(sameAccount);
			$('#submit_btn').prop('disabled', sameAccount);
		}

		$('#debit, #credit').on('change', checkSameAccount);

		// Handle form submission
		$('#fund_transfer_form').on('submit', function(e) {
			e.preventDefault();

			const formData = new FormData(this);
			formData.set('amount', formData.get('amount').replace(/\./g, ''));

			$.ajax({
				url: $(this).attr('action'),
				method: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				success: function(result) {
					if (result.success) {
						$('.account_model').modal('hide');
						toastr.success(result.msg);
						transfers_table.ajax.reload();
					} else {
						toastr.error(result.msg);
					}
				}
			});
		});

		// Dynamic loading of dependent dropdowns
		function getSites() {
			$.ajax({
				method: 'GET',
				url: '/business-entities/get-entities',
				data: { entities_id: $("#location_id").val() },
				success: function(result) {
					$('#transfer_create_filter_site_id').html(result);
				}
			});
		}

		function getUnits() {
			$.ajax({
				method: 'GET',
				url: '/business-units/get-units',
				data: {
					sites_id: $("#transfer_create_filter_site_id").val(),
					entities_id: $("#location_id").val()
				},
				success: function(result) {
					$('#transfer_create_filter_unit_id').html(result);
				}
			});
		}

		function getCoa() {
			$.ajax({
				method: 'GET',
				url: '/business-units/get-coa',
				data: {
					sites_id: $("#transfer_create_filter_site_id").val(),
					entities_id: $("#location_id").val(),
					units_id: $("#transfer_create_filter_unit_id").val()
				},
				success: function(result) {
					$('#debit, #credit').html(result);
				}
			});
		}

		$('#location_id').on('change', getSites);
		$('#transfer_create_filter_site_id').on('change', getUnits);
		$('#transfer_create_filter_unit_id').on('change', getCoa);

		$('#currency_id').select2({
			width: '100%',
			allowClear: true,
			placeholder: "{{ trans_choice('accounting::lang.select', 1) }}"
		});
	});
</script>