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
                                {!! Form::text('amount',@num_format( $query->amount), ['class' => 'input-number form-control', 'disabled','style' => 'width: 100%;', 'placeholder' => __('Amount'), 'data-amount'=>$query->amount]); !!}
                            </div>
                        </div>


                        <div class="form-group">
                            <div class="form-group">
                                {!! Form::label('expense_id', __('expense.expense_category').':') !!}
                                {!! Form::select('expense_id',[$query->expenseCategory->id => $query->expenseCategory->name], $query->expenseCategory->id, ['class' => 'form-control select2', 'disabled','style' => 'width: 100%;',  'placeholder' => __('messages.please_select')]); !!}
                            </div>
                        </div>

{{--                        <div class="form-group">--}}
{{--                            {!! Form::label('coa', __('Charts Of Accounts') . ':') !!}--}}
{{--                            <div>--}}
{{--                                {!! Form::select('coa', [$query->codeOfAccount->id => $query->codeOfAccount->name], $query->codeOfAccount->id,  ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('Charts Of Accounts')]); !!}--}}
{{--                            </div>--}}
{{--                        </div>--}}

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
                    </div>

                    <div class="col-md-6">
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
                            {!! Form::label('contact_type', __('Contact type') . ':*') !!}
                            <div>
                                {!! Form::select('contact_type', [
                                '0' => 'Individual',
                                '1' => 'Business',
                                ],
                                $selectedContactType == 1 ? 1 : 0, ['class' => 'form-control select2', 'style' => 'width: 100%;','required', 'placeholder' => __('Select Contact Type')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div>
                                {!! Form::label('vendor', __('tax_rate.vendor') . ':*') !!}
                                {!! Form::select('vendor', $contact, ($query->vendor ? $query->vendor->id : null),  ['class' => 'form-control select2 ', 'style' => 'width: 100%;', 'required', 'placeholder' => __('tax_rate.add_vendor'), 'data-budget-request-id' => $query->id]); !!}


                                {{-- {!! Form::label('vendor', __('tax_rate.vendor') . ':*') !!}
                                {!! Form::select('vendor', $contact, (@$query->vendor->id ? $query->vendor->id : null),  ['class' => 'form-control select2 ','required', 'placeholder' => __('tax_rate.add_vendor'), 'data-budget-request-id' => $query->id]); !!} --}}
                            </div>
                        </div>

                        <div class="form-group">
                            {!! Form::label('is_npwp', __('with NPWP') . ':*') !!}
                            <div>
                                {!! Form::select('is_npwp', [
                                '1' => 'Yes',
                                '0' => 'No',
                                ],
                                $query->vendor->is_npwp ?? null, ['class' => 'form-control select2', 'disabled' => false, 'style' => 'width: 100%;','required', 'placeholder' => __('Select NPWP')]); !!}
                            </div>
                        </div>

                        <div class="form-group">
                            {!! Form::label('tax_number', __('contact.tax_no') . ':') !!}
                            {!! Form::text('tax_number', $query->vendor->tax_number ?? null, ['class' => 'form-control', 'disabled' => true, 'placeholder' => __('contact.tax_no')]); !!}
                          </div>

                        <div class="form-group">
                            <div>
                                {!! Form::label('tax_rate_id', __('tax_rate.tax_rates') . ':*') !!}
                                {!! Form::select('tax_rate_id', $taxRates, ($query->taxRate ? $query->taxRate->id : null),  ['class' => 'form-control select2 ', 'style' => 'width: 100%;', 'required', 'placeholder' => __('tax_rate.add_tax_rate'), 'data-budget-request-id' => $query->id]); !!}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('tax_value', __('Tax Rates Value') . ':') !!}
                                        {!! Form::text('tax_value', @num_format($query->taxRate ? $query->taxRate->amount * $query->amount : 0) ,
                                            ['step' =>'any','class' => 'input_number form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount'),
                                            'data-tax-value' => ($query->taxRate ? $query->taxRate->amount * $query->amount : 0)]);
                                        !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div id="tax_npwp" style="display: none;">
                                        {!! Form::label('tax_amount_npwp', __('Tax amount NPWP') . ':') !!}
                                        {!! Form::text('tax_amount_npwp', @num_format($query->taxRate ? $query->taxRate->amount * $query->amount : 0) ,
                                            ['step' =>'any','class' => 'input_number form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount'),
                                            'data-amount' => ($query->taxRate ? $query->taxRate->amount * $query->amount : 0)]);
                                        !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div id="tax_non_npwp" style="display: none;">
                                        {!! Form::label('tax_amount_non_npwp', __('Tax amount non NPWP') . ':') !!}
                                        {!! Form::text('tax_amount_non_npwp',   @num_format($query->taxRate ? $query->taxRate->amount_non_npwp * $query->amount : 0),
                                            ['step' =>'any','class' => 'input_number form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount') ,
                                            'data-amount' => ($query->taxRate ? $query->taxRate->amount_non_npwp * $query->amount : 0)]);
                                        !!}
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <a href="{{ url('tax-rates/setting') }}" target="_blank" class="button">Edit Tax Value</a>
                    </div>

                    <div class="col-md-12" style="margin-bottom: 20px; margin-top: 20px;">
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
                                                {{-- <div class="checkbox"
                                                     style="position: absolute;right: 0;transform: translate(-29px, -15px);">

                                                    {!!  Form::checkbox('change_total_before_tax', null, (null),[ 'class' => 'input-icheck', 'id' =>'change_total_before_tax']); !!}
                                                    {{($transaction->total_before_tax - $transaction->tax_amount - $transaction->final_total  != 0) ?'Uncheck to update': 'update' }}
                                                </div> --}}

                                                <div>
                                                    {!! Form::label('total_before_tax', __('Total before tax') . ':') !!}
                                                    {!! Form::text('total_before_tax', (int)$transaction->total_before_tax, ['class' => 'form-control split-transaction-amount','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount'),'data-unit-id' => $transaction->business_units_id, 'data-id' => $transaction->id]); !!}
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div>
                                                    {!! Form::label('tax_amount', __('Tax') . ':') !!}
                                                    {!! Form::text('tax_amount', (int)$transaction->tax_amount , ['class' => 'form-control split-transaction-tax-amount','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount'),'data-unit-id' => $transaction->business_units_id, 'data-id' => $transaction->id]); !!}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">


                                                <div class="checkbox"
                                                     style="position: absolute;right: 0;transform: translate(-29px, -15px);">

                                                    {!!  Form::checkbox('change_final_total', 1, ($transaction->total_before_tax - $transaction->tax_amount - $transaction->final_total  != 0) ? 1:0 ,[ 'class' => 'input-icheck', 'id' =>'change_final_total']); !!}
                                                    {{($transaction->total_before_tax - $transaction->tax_amount - $transaction->final_total  != 0) ?'Uncheck to update': 'update' }}
                                                </div>


                                                <div>
                                                    {!! Form::label('final_total', __('Total') . ':') !!}
                                                    {!! Form::text('final_total[]["'.$transaction->businessUnit->id.'"]', (int)$transaction->final_total , [ 'step' =>'any',
                                                        'class' => 'split-transaction-final-total final-total form-control form-control-icheck',
                                                        'id' => 'final_total[]["'.$transaction->businessUnit->id.'"]',
                                                        'disabled','style' => 'width: 100%;', 'placeholder' => __('Amount') ,'data-unit-id' => $transaction->business_units_id,  'data-id' => $transaction->id]);
                                                    !!}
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
                <button type="submit" class="btn btn-danger ladda-button update_status_button hide mark-as-complete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">
                    @lang( 'repair::lang.add_parts_and_mark_complete' ) 
                </button>
            @endif --}}


            {{-- <button type="submit" class="btn btn-success ladda-button update_status_button mark-as-incomplete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">
                @lang( 'repair::lang.save_and_add_parts' )
            </button>  --}}
            <button type="submit" class="btn btn-primary ladda-button" id="submitted-button"
                    data-href="">@lang( 'messages.update' )</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
        </div>

        {!! Form::close() !!}
    </div><!-- /.modal-content -->
    <script>

        function numFormat(angka){
                            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                            split   		= number_string.split(','),
                            sisa     		= split[0].length % 3,
                            rupiah     		= split[0].substr(0, sisa),
                            ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);
                
                            // tambahkan titik jika yang di input sudah menjadi angka ribuan
                            if(ribuan){
                                separator = sisa ? '.' : '';
                                rupiah += separator + ribuan.join('.');
                            }
                
                            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                            return rupiah;
        }
        $(document).ready(function () {

            function changeTaxAmount(result) {
                const isNpwp = $('select#is_npwp').val() != 0;

                $('.split-transaction-tax-amount').each(function (i, e) {
                    const unitId = $(e).data('unit-id')
                    $(e).val(parseInt(result.data[unitId][isNpwp ? 'npwp_amount' : 'non_npwp_amount']))
                    $(e).val(numFormat($(e).val()));
                });

                $('.split-transaction-amount').each(function (i, e) {
                    const unitId = $(e).data('unit-id')
                    $(e).val(parseInt(result.data[unitId]['amount']))
                    $(e).val(numFormat($(e).val()));
                });

                $('.split-transaction-final-total').each(function (i, e) {
                    const unitId = $(e).data('unit-id')
                    $(e).val(parseInt(result.data[unitId][isNpwp ? 'final_npwp' : 'final_non_npwp']))
                    $(e).val(numFormat($(e).val()));
                });

                // $('#status_modal').modal('hide');
                const amount = $('input#amount').data('amount');
                const taxAmount = (result['tax_rates']['amount'] * amount);
                const taxAmountNonNpwp = (result['tax_rates']['amount_non_npwp'] * amount);
                $('input#tax_amount_npwp').data('amount', taxAmount).attr('data-amount', taxAmount);
                $('input#tax_amount_non_npwp').data('amount', taxAmountNonNpwp).attr('data-amount', taxAmount);

                __write_number($('input#tax_amount_npwp'), taxAmount);
                __write_number($('input#tax_amount_non_npwp'), taxAmountNonNpwp);

            }

            $('.input-icheck#change_total_before_tax').each(function (index, el) {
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
                    console.log('test');
                });
            });

            $('.input-icheck#change_final_total').each(function (index, el) {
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
            
            $('.split-transaction-tax-amount').each(function (i, e) {
                $(e).keyup(function(){
                    $(e).val(numFormat(this.value));
                });
                    $(e).val(numFormat($(e).val()));
            });

            $('.split-transaction-amount').each(function (i, e) {
                $(e).keyup(function(){
                    $(e).val(numFormat(this.value));
                });
                    $(e).val(numFormat($(e).val()));
            });

            $('.split-transaction-final-total').each(function (i, e) {
                $(e).keyup(function(){
                    $(e).val(numFormat(this.value));
                });
                    $(e).val(numFormat($(e).val()));
            });

            $(document).on('submit', 'form#update_calculation_budget_request', function (e) {
                e.preventDefault();
                let total = 0;
                let isDecimal = false;
                const amount = $('input#amount').data('amount');
                const taxAmount = $('input#tax_amount_npwp').data('amount');
                const taxAmountNonNpwp = $('input#tax_amount_non_npwp').data('amount');
                const isNpwp = $('select#is_npwp').val() != 0;
                const taxId = $('select#tax_rate_id').val();
                let splitData = {}
                let splitBillUnit = [];
                let data = {
                    'tax_id': taxId,
                    'is_npwp': isNpwp ? 1 : 0,
                    'split_bills': [],
                    'vendor_id': $('#vendor').val(),
                }

                $('.split-transaction-tax-amount').each(function (i, e) {
                    const unitId = $(e).data('unit-id')
                    const id = $(e).data('id')
                    if (typeof splitData[unitId] == 'undefined') {
                        splitData[unitId] = {}
                        splitData[unitId]['id'] = id;
                        splitBillUnit.push(unitId)
                    }
                    splitData[unitId]['tax_amount'] = parseInt($(e).val().split('.').join(""))
                });

                $('.split-transaction-amount').each(function (i, e) {
                    const unitId = $(e).data('unit-id')
                    const id = $(e).data('id')
                    if (typeof splitData[unitId] == 'undefined') {
                        splitData[unitId] = {}
                        splitData[unitId]['id'] = id;
                    }
                    splitData[unitId]['total_before_tax'] = parseInt($(e).val().split('.').join(""))
                });

                $('.split-transaction-final-total').each(function (i, e) {
                    // console.log(this.value);
                    const unitId = $(e).data('unit-id')
                    const id = $(e).data('id')
                    if (typeof splitData[unitId] == 'undefined') {
                        splitData[unitId] = {}
                        splitData[unitId]['id'] = id;
                    }
                    splitData[unitId]['final_total'] = parseInt($(e).val().split('.').join(""))
                });

                splitBillUnit.forEach(function (item, i) {
                    data.split_bills.push(splitData[item])
                })

                //  console.log(total , amount , isNpwp , taxAmount , taxAmountNonNpwp);
                // console.log(data);
                // Validation
                $('.split-transaction-final-total').each(function (i, e) {
                    if (!isDecimal) {
                        const finalAmount = parseInt($(e).val().split('.').join("")) * 1
                        total = finalAmount + total;
                        const id = $(e).attr('id')
                        isDecimal = Number.isFinite(finalAmount) && finalAmount % 1 !== 0;
                    }

                });

                if (isDecimal) {
                    toastr.error('Total cannot be decimal');
                    $('#submitted-button').attr('disabled', false);
                    return
                }
                // console.log(total);
                // console.log((amount - (isNpwp ? taxAmount : taxAmountNonNpwp)));
                if (total != (amount - (isNpwp ? taxAmount : taxAmountNonNpwp))) {

                    toastr.error('Total cost is not match ' + (total - (amount - (isNpwp ? taxAmount : taxAmountNonNpwp)) + ' point'));
                    $('#submitted-button').attr('disabled', false);
                    return
                }


                var ladda = Ladda.create(document.querySelector('.ladda-button'));
                ladda.start();
                $.ajax({
                    method: 'PUT',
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

            $('#vendor').select2();

            $('select#tax_rate_id, select#is_npwp').select2().change(function () {
                // console.log('select tax rate id');
                const taxRateId = $('select#tax_rate_id').val();
                const budgetRequestId = $('select#tax_rate_id').data('budget-request-id');
                $.ajax({
                    method: 'POST',
                    url: '/tax-rates/calculate',
                    dataType: 'json',
                    data: {
                        'tax_rate_id': taxRateId,
                        'budget_request_id': budgetRequestId
                    },
                    success: function (result) {
                        // console.log(result);
                        if (result.success == true) {
                            changeTaxAmount(result)
                            if ($('select#is_npwp').val() == 1) {
                                $('#tax_value').val(result.tax_rates.amount);
                                $('#tax_npwp').css('display', 'block')
                                $('#tax_non_npwp').css('display', 'none')
                            }else{
                                $('#tax_value').val(result.tax_rates.amount_non_npwp);
                                $('#tax_npwp').css('display', 'none')
                                $('#tax_non_npwp').css('display', 'block')
                            }
                            
                            // console.log(result)
                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
            });

            $('select#vendor').change(function () {
                $.ajax({
                    method: 'POST',
                    url: '/check-is-npwp',
                    dataType: 'json',
                    data: {
                        'contact_id': this.value
                    },
                    success: function (result) {
                        console.log(result.is_npwp);
                        $('#is_npwp').val(result.is_npwp)
                        $('#tax_number').val(result.tax_number);
                        $('#is_npwp').prop('enabled', true)

                    }
                });
            });

            $(document).on('change', '#is_npwp', function () {
                if ($('select#is_npwp').val() == 1) {
                    $('#tax_npwp').css('display', 'block')
                    $('#tax_non_npwp').css('display', 'none')
                }else{
                    $('#tax_npwp').css('display', 'none')
                    $('#tax_non_npwp').css('display', 'block')
                }

            });

            $(document).on('change', '#contact_type', function () {
                getVendor();
            });

            function getVendor() {
                var data = {
                    id_contact_type: $("#contact_type").val()
                };

                $.ajax({
                    method: 'POST',
                    url: '/check-contact-vendor',
                    dataType: 'html',
                    data: data,
                    success: function (result) {
                        // console.log(result);
                        $('select#vendor').html(result);
                    }
                });
            }
            // getVendor()

        });
    </script>
</div><!-- /.modal-dialog -->