<div class="modal-dialog  modal-lg" style="min-width: 80%" role="document">
    <div class="modal-content">
        {!! Form::open(['url' => action('\App\Http\Controllers\TaxRateController@updateBudget', [$query->id]), 'method' => 'put', 'id' => 'update_calculation_budget_request']) !!}
        <div class="modal-header ">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">{{ __('Budget Details ') }}</h4>
        </div>

        <div class="modal-body">
            <div class="row">
                <br>


                <div class="row">
                    <div class="col-md-6">

                        <div class="form-group">
                            <div>
                                {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                {!! Form::select('business_entities_id', [$query->businessSite->id => $query->businessSite->name], $query->businessSite->id, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;','disabled', 'placeholder' => __('business.business_entities')]); !!}
                            </div>
                        </div>


                        <div class="form-group">
                            <div>
                                {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
                                {!! Form::select('business_sites_id',  [$query->businessLocation->id => $query->businessLocation->name], $query->businessLocation->id, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('business.business_locations')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div>
                                {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                {!! Form::select('business_units_id',[$query->businessUnit->id => $query->businessUnit->name], $query->businessUnit->id, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('business.business_units')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div>
                                {!! Form::label('amount', __('Amount') . ':') !!}
                                {!! Form::number('amount', $query->amount, ['class' => 'form-control', 'disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-group">
                                {!! Form::label('expense_id', __('expense.expense_category').':') !!}
                                {!! Form::select('expense_id',[$query->expenseCategory->id => $query->expenseCategory->name], $query->expenseCategory->id, ['class' => 'form-control select2', 'disabled','style' => 'width: 100%;',  'placeholder' => __('messages.please_select')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            {!! Form::label('coa', __('Charts Of Accounts') . ':') !!}
                            <div>
                                {!! Form::select('coa', [$query->codeOfAccount->id => $query->codeOfAccount->name], $query->codeOfAccount->id,  ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('Charts Of Accounts')]); !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">


                        <div class="form-group">
                            {!! Form::label('budget_type', __('Budget Type') . ':') !!}
                            <div>
                                {!! Form::select('budget_type', [
                                'vendor_payment' => 'Vendor Payment',
                                'advance' => 'Advance',
                                'reimbursement' => 'Reimbursement',
                                'runds_receipt' => 'Funds Receipt',
                                'lpj' => 'LPJ',
                                ],
                                $query->budget_type, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('Budget type')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            {!! Form::label('payment_type', __('Payment Type') . ':') !!}
                            <div>
                                {!! Form::select('payment_type', [
                                'standard' => 'Standard Payment',
                                'urgent' => 'Urgent Payment',
                                ],
                                $query->payment_type, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('Payment type')]); !!}
                            </div>
                        </div>


                        <div class="form-group">
                            <div>
                                {!! Form::label('category_id', __('category.category_name') . ':') !!}
                                {!! Form::select('category_id',[$query->category->id => $query->category->name], $query->category->id, ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('category.add_category')]); !!}
                            </div>
                        </div>



                        <div class="form-group">
                            <div>
                                {!! Form::label('tax_rate_id', __('tax_rate.tax_rates') . ':') !!}
                                {!! Form::select('tax_rate_id', ($query->taxRate ? [ $query->taxRate->id => $query->taxRate->name.' | '. $query->taxRate->tax_object_code.' | '. $query->taxRate->tax_object_desc ] : []), ($query->taxRate ? $query->taxRate->id : null),  ['class' => 'form-control select2', 'disabled','style' => 'width: 100%;', 'placeholder' => __('tax_rate.add_tax_rate')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div>
                                {!! Form::label('tax_amount_npwp', __('Tax amount NPWP') . ':') !!}
                                {!! Form::number('tax_amount_npwp', $query->taxRate ? $query->taxRate ->amount * $query->amount : 0 , ['class' => 'form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div>
                                {!! Form::label('tax_amount_npwp', __('Tax amount non NPWP') . ':') !!}
                                {!! Form::number('tax_amount_npwp', ($query->taxRate? $query->taxRate->amount_non_npwp * $query->amount : 0), ['class' => 'form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                            </div>
                        </div>

                    </div>


                    <!-- Invoice Type -->
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('invoice_type', __('Invoice Type') . ':') !!}
                            <div>
                                {!! Form::select('invoice_type', [
                                'all' => 'All',
                                'split' => 'Split Bill',
                                ],
                                $query->invoice_type, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('Invoice Type')]); !!}
                            </div>
                        </div>
                    </div>


                    <div class="col-md-12" style="    margin-bottom: 20px; margin-top: 20px;">
                        <div class="form-group">
                            <div class="qlok-form" id="split_business_units_checkbox">
                                @foreach($query->transactions as  $transaction)
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <div>
                                                    {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                                    {!! Form::select('business_units_id',[$transaction->businessUnit->id => $transaction->businessUnit->name], $transaction->businessUnit->id, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('business.business_units')]); !!}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div>
                                                    {!! Form::label('category_id', __('category.category_name') . ':') !!}
                                                    {!! Form::select('category_id',[$query->category->id => $query->category->name], $query->category->id, ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('category.add_category')]); !!}
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div>
                                                    {!! Form::label('total_before_tax', __('Total before tax') . ':') !!}
                                                    {!! Form::number('total_before_tax', $transaction->total_before_tax, ['class' => 'form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div>
                                                    {!! Form::label('tax_amount', __('Tax') . ':') !!}
                                                    {!! Form::number('tax_amount', $transaction->tax_amount , ['class' => 'form-control k','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">


                                                <div class="checkbox"
                                                     style="position: absolute;right: 0;transform: translate(-29px, -15px);">

                                                    {!!  Form::checkbox('purchase_in_diff_currency', 1, ($transaction->total_before_tax - $transaction->tax_amount - $transaction->final_total  != 0) ?1:0 ,[ 'class' => 'input-icheck', 'id' =>'purchase_in_diff_currency']); !!}
                                                    {{($transaction->total_before_tax - $transaction->tax_amount - $transaction->final_total  != 0) ?'Uncheck to update': 'update' }}
                                                </div>


                                                <div>
                                                    {!! Form::label('final_total', __('Total') . ':') !!}
                                                    {!! Form::number('final_total[]["'.$transaction->businessUnit->id.'"]', $transaction->final_total , [ 'step' =>'any','class' => 'form-control form-control-icheck','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>


                    <div class="col-md-12">

                        <div class="form-group">
                            {!! Form::label('desc', __('Description') . ':') !!}
                            <div>
                                {!! Form::textarea('desc', $query->desc, ['class' => 'form-control', 'style' => 'width: 100%;','disabled', 'placeholder' => __('Description')]); !!}
                            </div>
                        </div>

                    </div>


                </div>
            </div>


        </div>
        <div class="modal-footer">
            {{-- @if($job_sheet->status->is_completed_status != 1)
                <button type="submit" class="btn btn-danger ladda-button update_status_button hide mark-as-complete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.add_parts_and_mark_complete' )</button>
            @endif


            <button type="submit" class="btn btn-success ladda-button update_status_button mark-as-incomplete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.save_and_add_parts' )</button> --}}
            <button type="submit" class="btn btn-primary ladda-button" data-href="">@lang( 'messages.update' )</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
        </div>

        {!! Form::close() !!}
    </div><!-- /.modal-content -->
    <script>
        $(document).ready(function () {
            $('.input-icheck#purchase_in_diff_currency').each(function (index, el) {
                $(el).on('click', function (event) {
                    $('.form-control-icheck').each(function (i, el) {
                        if (i == index) {
                            if ($(el).prop('disabled')) {
                                $(el).prop('disabled', false)
                            } else {
                                $(el).prop('disabled', true)
                            }

                        }
                    })
                });
            });

            $(document).on('submit', 'form#update_calculation_budget_request', function (e) {
                e.preventDefault();
                var data = $(this).serialize();
                var ladda = Ladda.create(document.querySelector('.ladda-button'));
                ladda.start();
                $.ajax({
                    method: $(this).attr("method"),
                    url: $(this).attr("action"),
                    dataType: "json",
                    data: data,
                    success: function (result) {
                        ladda.stop();
                        if (result.success == true) {
                            $('#status_modal').modal('hide');
                            if (result.msg) {
                                toastr.success(result.msg);
                            }
                            budget_table.ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
            });

        });



    </script>
</div><!-- /.modal-dialog -->