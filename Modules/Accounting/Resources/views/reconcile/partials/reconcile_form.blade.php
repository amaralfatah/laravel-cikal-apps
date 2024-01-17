<form action="{{ url('accounting/reconcile/start') }}" method="post">
	@csrf
	<input type="hidden" name="chart_of_account_name" v-model="chart_of_account.name">

	<div class="row">
		<div class="form-group col-4 pl-1">
			<label>{{ trans('accounting::lang.which_account_to_reconcile') }}</label>
		</div>
	</div>

	<div class="row">
		{{-- <div class="form-group col-md-12">
			<label for="chart_of_account_id"
			       class="control-label">{{ trans_choice('accounting::general.account', 1) }}</label>
			<v-select label="name_with_subtype" :options="chart_of_accounts" :reduce="account => account.id"
			          v-model="chart_of_account_id" id="chart_of_account_id">
				<template #search="{attributes, events}">
					<input autocomplete="off" class="vs__search @error('chart_of_account_id') is-invalid @enderror"
					       v-bind="attributes" v-bind:required="!chart_of_account_id" v-on="events" />
				</template>
			</v-select>
			<input type="hidden" name="chart_of_account_id" v-model="chart_of_account_id">
			@error('chart_of_account_id')
			<span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
			@enderror
		</div> --}}
		{{-- @if(empty($only) || in_array('location_id', $only))
		<div class="col-md-4">
			<div class="form-group">
				{!! Form::label('location_id',  __('Business Entities') . ':') !!}
				{!! Form::select('location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
			</div>
		</div>
		@endif
		@if(empty($only) || in_array('business_site_id', $only))
		<div class="col-md-4">
			<div class="form-group">
				{!! Form::label('business_site_id',  __('Business Sites') . ':') !!}
				{!! Form::select('business_site_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
			</div>
		</div>
		@endif
		@if(empty($only) || in_array('business_unit_id', $only))
		<div class="col-md-4">
			<div class="form-group">
				{!! Form::label('business_unit_id',  __('Business Units') . ':') !!}
				{!! Form::select('business_unit_id', $businessUnits, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all') ]); !!}
			</div>
		</div>
		@endif --}}
		@if(empty($only) || in_array('entity_type', $only))
		<div class="col-md-6">
			<div class="form-group">
				{!! Form::mylabel('entity_type', __('Entity type') . ':') !!}
				<div>
					{!! Form::select('entity_type', [\App\Enums\COAEnum::PT => \App\Enums\COAEnum::PT, \App\Enums\COAEnum::YAYASAN => \App\Enums\COAEnum::YAYASAN], $coa->entity_type ?? null, ['class' => 'form-control select2', 'style' => 'width: 100%;','required', 'placeholder' => __('Entity type')]); !!}
				</div>
			</div>
		</div>
		@endif
		<div class="form-group col-md-6">
			{{-- <label for="chart_of_account_id"
				   class="control-label">{{ trans_choice('accounting::general.account', 1) }}</label> --}}
			<select class="form-control @error('chart_of_account_id') is-invalid @enderror" name="chart_of_account_id" id="chart_of_account_id"
					v-model="chart_of_account_id"
					required>
				<option value="" disabled selected>{{ trans_choice('accounting::general.account', 1) }}</option>
				@foreach ($chart_of_accounts as $key)
					<option value="{{ $key->id }}">{{ $key->name }}</option>
				@endforeach
			</select>
			@error('chart_of_account_id')
			<span class="invalid-feedback" role="alert">
					<strong>{{ $message }}</strong>
				</span>
			@enderror
		</div>
	</div>

	<div class="row">
		<div class="form-group col-4 pl-1">
			<label>{{ trans('accounting::lang.add_the_following_information') }}</label>
		</div>
	</div>

	<div class="row">
		<div class="form-group col-md-4">
			<label for="opening_balance"
			       class="control-label">{{ trans_choice('account.opening_balance', 1) }}</label>
			<input class="form-control" v-model="chart_of_account.last_opening_balance" type="text"
			       name="opening_balance"
			       id="opening_balance" readonly>
			@error('opening_balance')
			<span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
			@enderror
		</div>

		<div class="form-group col-md-4">
			<label for="ending_balance"
			       class="control-label">{{ trans_choice('accounting::lang.ending_balance', 1) }}</label>
			<input class="form-control" v-model="ending_balance" type="text" name="ending_balance" id="ending_balance">
			@error('ending_balance')
			<span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
			@enderror
		</div>

		<div class="form-group col-md-4">
			<label for="ending_date" class="control-label">{{ trans_choice('accounting::lang.ending_date', 1) }}</label>
			<input class="form-control datepicker" v-model="ending_date" type="text" name="ending_date"
			       id="ending_date">
			@error('ending_date')
			<span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
			@enderror
		</div>
	</div>

	<div class="form-group">
		<div class="btn-group float-right">
			<button type="button" class="btn btn-danger" @click="storeUndoReconciliation"
			        :disabled="chart_of_account.last_reconcile_transaction_id == null">
				{{ trans('accounting::lang.undo_last_reconciliation') }}
			</button>
			<button type="submit" class="btn btn-primary">
				{{ trans('accounting::lang.reconcile') }}
			</button>
		</div>
	</div>
</form>
@section('javascript')
<script type='text/javascript'>
	$(document).on('change', '#entity_type', function () {
		getCOA();
	});

	$(document).on('change', '#chart_of_account_id', function () {
		getCoaBalance();
	});

	function getCOA() {
		var data = {
			entity_type: $("#entity_type").val()
		};

		$.ajax({
			method: 'GET',
			url: '/business-units/get-coa',
			dataType: 'html',
			data: data,
			success: function (result) {
				$('select#chart_of_account_id').html(result);
			}
		});
	}

	function getCoaBalance(formType = null) {
		var data = {
			coa_id: $("#opening_balance").val(),
		};

		$.ajax({
			method: 'GET',
			url: '/business-units/get-balance-coa',
			dataType: 'html',
			data: data,
			success: function (result) {
					$('input#opening_balance').val(result);
				}
		});
	}
</script>
{{-- <script type='text/javascript'>
	$(document).on('change', '#location_id', function () {
		getSites();
	});

	$(document).on('change', '#business_site_id', function () {
		getUnits();
	});

	$(document).on('change', '#business_unit_id', function () {
		getCoa();
	});

	$(document).on('change', '#chart_of_account_id', function () {
		getCoaBalance();
	});

	function getSites() {
		var data = {
			entities_id: $("#location_id").val()
		};

		$.ajax({
			method: 'GET',
			url: '/business-entities/get-entities',
			dataType: 'html',
			data: data,
			success: function (result) {
				$('select#business_site_id').html(result);
			}
		});
	}

	function getUnits(formType = null) {
		var data = {
			sites_id: $("#business_site_id").val(),
			entities_id: $("#location_id").val(),
		};

		$.ajax({
			method: 'GET',
			url: '/business-units/get-units',
			dataType: 'html',
			data: data,
			success: function (result) {
					$('select#business_unit_id').html(result);
				}
		});
	}

	function getCoa(formType = null) {
		var data = {
			sites_id: $("#business_site_id").val(),
			entities_id: $("#location_id").val(),
			units_id: $("#business_unit_id").val(),
		};

		$.ajax({
			method: 'GET',
			url: '/business-units/get-coa',
			dataType: 'html',
			data: data,
			success: function (result) {
					$('select#chart_of_account_id').html(result);
				}
		});
	}

	function getCoaBalance(formType = null) {
		var data = {
			coa_id: $("#opening_balance").val(),
		};

		$.ajax({
			method: 'GET',
			url: '/business-units/get-balance-coa',
			dataType: 'html',
			data: data,
			success: function (result) {
					$('input#opening_balance').val(result);
				}
		});
	}
</script> --}}
@endsection