@if(empty($only) || in_array('payment_list_filter_location_id', $only))
	<div class="col-md-4">
    <div class="form-group">
	    {!! Form::label('payment_list_filter_location_id',  __('Business Entities') . ':') !!}
	    {!! Form::select('payment_list_filter_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%']); !!}
    </div>
</div>
@endif
@if(empty($only) || in_array('payment_list_filter_site_id', $only))
	<div class="col-md-4">
    <div class="form-group">
	    {!! Form::label('payment_list_filter_site_id',  __('Business Sites') . ':') !!}
	    {!! Form::select('payment_list_filter_site_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width:100%']); !!}
    </div>
</div>
@endif
@if(empty($only) || in_array('payment_list_filter_unit_id', $only))
	<div class="col-md-4">
    <div class="form-group">
	    @php
		    $locationsIds = collect($businessUnits)->pluck('full_id')->all();
	    @endphp
	    {!! Form::label('payment_list_filter_unit_id',  __('Business Units') . ':') !!}
	    {!! Form::select('payment_list_filter_unit_id', $businessUnits, $businessUnits, ['class' => 'form-control select2', 'style' => 'width:100%' ]); !!}
    </div>
	</div>
@endif
@if(empty($only) || in_array('payment_method', $only))
	<div class="col-md-4">
		<div class="form-group">
			{!! Form::label('payment_method',  __('purchase.payment_method') . ':') !!}
			{!! Form::select('payment_method', $getPaymentMethod, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('purchase.payment_method')]); !!}
    </div>
	</div>
@endif
@if(empty($only) || in_array('treasury_list_filter_payment_status', $only))
	<div class="col-md-4">
		<div class="form-group">
			{!! Form::label('treasury_filter_payment_status',  __('purchase.payment_status') . ':') !!}
			{!! Form::select('treasury_filter_payment_status', ['all' => __('All'), 'paid' => __('lang_v1.paid'), 'due' => __('lang_v1.due'), 'partial' => __('lang_v1.partial'), 'overdue' => __('lang_v1.overdue')], null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('purchase.payment_status')]); !!}
    </div>
</div>
@endif
@if(empty($only) || in_array('payment_list_filter_date_range', $only))
	<div class="col-md-4">
    <div class="form-group">
	    {!! Form::label('payment_list_filter_date_range', __('report.date_range') . ':') !!}
        {!! Form::text('payment_list_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
    </div>
</div>
@endif





