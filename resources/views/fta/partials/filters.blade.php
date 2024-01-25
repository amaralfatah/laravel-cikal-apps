@if(empty($only) || in_array('tax_list_filter_location_id', $only))
	<div class="col-md-2">
		<div class="form-group">
			{!! Form::mylabel('tax_list_filter_location_id',  __('Business Entities') . ':') !!}
			{!! Form::select('tax_list_filter_location_id', $businessEntities, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Entities') ]); !!}
		</div>
	</div>
@endif
@if(empty($only) || in_array('tax_list_filter_site_id', $only))
	<div class="col-md-2">
		<div class="form-group">
			{!! Form::mylabel('tax_list_filter_site_id',  __('Business Sites') . ':') !!}
			{!! Form::select('tax_list_filter_site_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Sites') ]); !!}
		</div>
	</div>
@endif
@if(empty($only) || in_array('tax_list_filter_unit_id', $only))
	<div class="col-md-2">
		<div class="form-group">
			{!! Form::mylabel('tax_list_filter_unit_id',  __('Business Units') . ':') !!}
			{!! Form::select('tax_list_filter_unit_id', $businessUnits, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Units') ]); !!}
		</div>
	</div>
@endif
@if(empty($only) || in_array('fta_filter_payment_method', $only))
	<div class="col-md-2">
		<div class="form-group">
			{!! Form::mylabel('fta_filter_payment_method',  __('purchase.payment_status') . ':') !!}
			{!! Form::select('fta_filter_payment_method', ['bank_transfer' => __('lang_v1.bank_transfer'), 'cash' => __('lang_v1.cash')], null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('purchase.payment_method')]); !!}
		</div>
	</div>
@endif
@if(empty($only) || in_array('tax_list_filter_date_range', $only))
	<div class="col-md-4">
		<div class="form-group">
			{!! Form::mylabel('tax_list_filter_date_range', __('report.date_range') . ':') !!}
			{!! Form::text('tax_list_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
		</div>
	</div>
@endif