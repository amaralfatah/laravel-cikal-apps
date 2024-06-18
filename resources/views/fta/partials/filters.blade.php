@if (empty($only) || in_array('tax_list_filter_location_id', $only))
    <div class="col-md-3">
        <div class="form-group">
            {!! Form::label('tax_list_filter_location_id', __('Business Entities') . ':') !!}
            {!! Form::select('tax_list_filter_location_id', $businessEntities, null, [
                'class' => 'form-control select2',
                'style' => 'width:100%',
                'placeholder' => __('messages.all'),
            ]) !!}
        </div>
    </div>
@endif
@if (empty($only) || in_array('tax_list_filter_site_id', $only))
    <div class="col-md-3">
        <div class="form-group">
            {!! Form::label('tax_list_filter_site_id', __('Business Sites') . ':') !!}
            {!! Form::select('tax_list_filter_site_id', $businessSites, null, [
                'class' => 'form-control select2',
                'style' => 'width:100%',
                'placeholder' => __('messages.all'),
            ]) !!}
        </div>
    </div>
@endif
@if (empty($only) || in_array('tax_list_filter_unit_id', $only))
    <div class="col-md-3">
        <div class="form-group">
            {!! Form::label('tax_list_filter_unit_id', __('Business Units') . ':') !!}
            {!! Form::select('tax_list_filter_unit_id', $businessUnits, null, [
                'class' => 'form-control select2',
                'style' => 'width:100%',
                'placeholder' => __('messages.all'),
            ]) !!}
        </div>
    </div>
@endif
@if (empty($only) || in_array('fta_filter_payment_method', $only))
    <div class="col-md-3">
        <div class="form-group">
            {!! Form::label('fta_filter_payment_method', __('purchase.payment_status') . ':') !!}
            {!! Form::select(
                'fta_filter_payment_method',
                [
                    '' => __('All'),
                    'bank_transfer' => __('lang_v1.bank_transfer'),
                    'cash' => __('lang_v1.cash'),
                    'credit_card' => __('Credit Card'),
                ],
                null,
                ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('purchase.payment_method')],
            ) !!}
        </div>
    </div>
@endif
@if (empty($only) || in_array('fta_status', $only))
    <div class="col-md-3">
        <div class="form-group">
            {!! Form::label('fta_status', __('Status') . ':') !!}
            {!! Form::select('fta_status', $ftaStatus, null, [
                'class' => 'form-control select2',
                'style' => 'width:100%',
                'placeholder' => __('messages.all'),
            ]) !!}
        </div>
    </div>
@endif
@if (empty($only) || in_array('budget_type', $only))
    <div class="col-md-3">
        <div class="form-group">
            {!! Form::label('budget_type', __('Budget Type') . ':') !!}
            {!! Form::select('budget_type', $budgetType, null, [
                'class' => 'form-control select2',
                'style' => 'width:100%',
                'placeholder' => __('messages.all'),
            ]) !!}
        </div>
    </div>
@endif
@if (empty($only) || in_array('tax_list_filter_date_range', $only))
    <div class="col-md-3">
        <div class="form-group">
            {!! Form::label('tax_list_filter_date_range', __('report.date_range') . ':') !!}
            {!! Form::text('tax_list_filter_date_range', null, [
                'placeholder' => __('lang_v1.select_a_date_range'),
                'class' => 'form-control',
                'readonly',
            ]) !!}
        </div>
    </div>
@endif
