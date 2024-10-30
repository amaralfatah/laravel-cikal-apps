<div class="modal-dialog" role="document">
    <div class="modal-content">

        {!! Form::open([
            'url' => action([\App\Http\Controllers\TaxRateController::class, 'update'], [$tax_rate->id]),
            'method' => 'post',
            'id' => 'tax_rate_edit_form',
        ]) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">×</span></button>
            <h4 class="modal-title">@lang('tax_rate.edit_taxt_rate')</h4>
        </div>

        <div class="modal-body">
            <div class="form-group">
                {!! Form::label('tax_object_desc', __('tax_rate.tax_object_description') . ':*') !!}
                {!! Form::text('tax_object_desc', $tax_rate->tax_object_desc, [
                    'class' => 'form-control',
                    'required',
                    'placeholder' => __('tax_rate.tax_object_description'),
                ]) !!}
            </div>

            <div class="form-group">
                {!! Form::label('tax_object_code', __('tax_rate.tax_object_code') . ':*') !!}
                {!! Form::text('tax_object_code', $tax_rate->tax_object_code, [
                    'class' => 'form-control',
                    'required',
                    'placeholder' => __('tax_rate.tax_object_code'),
                ]) !!}
            </div>

            <div class="form-group">
                {!! Form::label('amount', __('tax_rate.tax_rate_npwp') . ':*') !!} @show_tooltip(__('lang_v1.tax_exempt_help'))
                {!! Form::number('amount', $tax_rate->amount * 100, [
                    'class' => 'form-control input_number',
                    'required',
                    'step' => '0.01',
                ]) !!}
            </div>

            <div class="form-group">
                {!! Form::label('amount_non_npwp', __('tax_rate.tax_rate_non_npwp') . ':*') !!} @show_tooltip(__('lang_v1.tax_exempt_help'))
                {!! Form::number('amount_non_npwp', $tax_rate->amount_non_npwp * 100, [
                    'class' => 'form-control input_number',
                    'required',
                    'step' => '0.01',
                ]) !!}
            </div>

            <div class="form-group">
                {!! Form::label('name', __('tax_rate.wht_art') . ':*') !!}
                {!! Form::text('name', $tax_rate->name, [
                    'class' => 'form-control',
                    'required',
                    'placeholder' => __('tax_rate.wht_art'),
                ]) !!}
            </div>

            <div class="form-group">
                <div>
                    {!! Form::label('coa_id', __('Chart Of Account') . ':') !!}
                    {!! Form::select('coa_id', $coa, $tax_rate->coa_id, [
                        'class' => 'form-control select2',
                        'required',
                        'style' => 'width: 100%;',
                        'placeholder' => __('Chart Of Account'),
                        'id' => 'edit_coa_id',
                    ]) !!}
                </div>
            </div>

            <div class="form-group">
                <div class="checkbox">
                    <label>
                        {!! Form::checkbox('for_tax_group', 1, !empty($tax_rate->for_tax_group), ['class' => 'input_icheck']) !!} @lang('lang_v1.for_tax_group_only')
                    </label> @show_tooltip(__('lang_v1.for_tax_group_only_help'))
                </div>
            </div>

        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">@lang('messages.update')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

<script type='text/javascript'>
    $(document).ready(function() {
        $('#edit_coa_id').select2();

        $('#tax_rate_edit_form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: $(this).attr('method'),
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.msg);
                        setTimeout(() => {
                            window.location.reload()
                        }, 1000);

                    } else {
                        toastr.error(response.msg);
                    }
                }
            });
        });
    });
</script>
