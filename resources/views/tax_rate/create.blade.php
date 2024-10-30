<div class="modal-dialog" role="document">
    <div class="modal-content">


        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang('tax_rate.add_tax_rate')</h4>
        </div>
        <form method="post" action="{{ url('tax-rates/store') }}">
            {{ csrf_field() }}
            <div class="modal-body">
                <div class="form-group">
                    {!! Form::label('tax_object_desc', __('tax_rate.tax_object_description') . ':*') !!}
                    {!! Form::text('tax_object_desc', null, [
                        'class' => 'form-control',
                        'required',
                        'placeholder' => __('tax_rate.tax_object_description'),
                    ]) !!}
                </div>

                <div class="form-group">
                    {!! Form::label('tax_object_code', __('tax_rate.tax_object_code') . ':*') !!}
                    {!! Form::text('tax_object_code', null, [
                        'class' => 'form-control',
                        'required',
                        'placeholder' => __('tax_rate.tax_object_code'),
                    ]) !!}
                </div>

                <div class="form-group">
                    {!! Form::label('amount', __('tax_rate.tax_rate_npwp') . ':*') !!} @show_tooltip(__('lang_v1.tax_exempt_help'))
                    {!! Form::number('amount', null, [
                        'class' => 'form-control input_number',
                        'required',
                        'placeholder' => __('tax_rate.tax_rate_npwp'),
                        'step' => '0.01',
                    ]) !!}
                </div>

                <div class="form-group">
                    {!! Form::label('amount_non_npwp', __('tax_rate.tax_rate_non_npwp') . ':*') !!} @show_tooltip(__('lang_v1.tax_exempt_help'))
                    {!! Form::number('amount_non_npwp', null, [
                        'class' => 'form-control input_number',
                        'required',
                        'placeholder' => __('tax_rate.tax_rate_non_npwp'),
                        'step' => '0.01',
                    ]) !!}

                </div>

                <div class="form-group">
                    {!! Form::label('name', __('tax_rate.wht_art') . ':*') !!}
                    {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => __('tax_rate.wht_art')]) !!}
                </div>

                <div class="form-group">
                    <div>
                        {!! Form::label('coa_id', __('Chart Of Account') . ':') !!}
                        {!! Form::select('coa_id', $coa, null, [
                            'class' => 'form-control select2',
                            'required',
                            'style' => 'width: 100%;',
                            'placeholder' => __('Chart Of Account'),
                            'id' => 'create_coa_id',
                        ]) !!}
                    </div>
                </div>

                <div class="form-group">
                    <div class="checkbox">
                        <label>
                            {!! Form::checkbox('for_tax_group', 1, false, ['class' => 'input_icheck']) !!} @lang('lang_v1.for_tax_group_only')
                        </label> @show_tooltip(__('lang_v1.for_tax_group_only_help'))
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">@lang('messages.save')</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
            </div>
        </form>

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

<script type="text/javascript">
    $(document).ready(function() {
        initCoa()

    });

    function initCoa() {
        $('#create_coa_id').select2()
    }
</script>
