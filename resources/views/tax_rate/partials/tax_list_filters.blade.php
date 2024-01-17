@if(empty($only) || in_array('tax_list_filter_location_id', $only))
<div class="col-md-3">
    <div class="form-group">
        {!! Form::mylabel('tax_list_filter_location_id',  __('Business Entities') . ':') !!}
        {!! Form::select('tax_list_filter_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Entities') ]); !!}
    </div>
</div>
@endif
@if(empty($only) || in_array('tax_list_filter_site_id', $only))
<div class="col-md-3">
    <div class="form-group">
        {!! Form::mylabel('tax_list_filter_site_id',  __('Business Sites') . ':') !!}
        {!! Form::select('tax_list_filter_site_id', $businessSites, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Sites') ]); !!}
    </div>
</div>
@endif
@if(empty($only) || in_array('tax_list_filter_unit_id', $only))
<div class="col-md-3">
    <div class="form-group">
        {!! Form::mylabel('tax_list_filter_unit_id',  __('Business Units') . ':') !!}
        {!! Form::select('tax_list_filter_unit_id', $businessUnits, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('Business Units') ]); !!}
    </div>
</div>
@endif
@if(empty($only) || in_array('tax_list_filter_date_range', $only))
<div class="col-md-3">
    <div class="form-group">
        {!! Form::mylabel('tax_list_filter_date_range', __('report.date_range') . ':') !!}
        {!! Form::text('tax_list_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
    </div>
</div>
@endif





