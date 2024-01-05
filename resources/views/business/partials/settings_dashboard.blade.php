<div class="pos-tab-content">
     <div class="row">
        <div class="col-sm-4" style="margin-left: -751px">
            <div class="form-group">
                {!! Form::label('stock_expiry_alert_days', __('business.view_stock_expiry_alert_for') . ':*') !!}
               
                {!! Form::number('stock_expiry_alert_days', $business->stock_expiry_alert_days, ['class' => 'form-control','required']); !!}
                <span class="input-group-addon">
                    @lang('business.days')
                </span>
            </div>
        </div>
    </div>
</div>