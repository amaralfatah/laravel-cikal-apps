<div class="modal-dialog  modal-lg" style="min-width: 80%" role="document">
    <div class="modal-content">
        {!! Form::open(['url' => action('\Modules\Budgeting\Http\Controllers\BudgetingController@updateBudget', [$query->id]), 'method' => 'put', 'id' => 'update_status_form']) !!}
        <div class="modal-header ">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            <div class="row">
                <h4 class="modal-title text-black text-capitalize"
                    style='font-size: 2.5rem; font-weight: 600;  font-family: Roboto, BlinkMacSystemFont, sans-serif !important;'>{{ __('Budget Request ') }}</h4>
                <hr>

                <div class="col-md-12">
                    {{ Form::tabNav('first_name', [
                            ['name' => 'Budget Details' , 'id' => 'budget_detail', 'class' => 'text-black'],
                            ['name' => 'Bill Details' , 'id' => 'bill_detail'],
                            ['name' => 'Approve Details', 'id' => 'approve_detail']
                           ])
                     }}
                </div>
            </div>
        </div>

        @php
            $getMethodElement = function ($transactionPayment, $paymentTypes){
            $method ='' . ($transactionPayment->method ? ($paymentTypes[$transactionPayment->method] ?? '') : '') ;
            if ($transactionPayment->method == 'cheque') {
                 $method .= '<br>(' . __ ( 'lang_v1.cheque_no' )
                 . ': ' . $transactionPayment->cheque_number . ')';
             } elseif ($transactionPayment->method == 'card') {
                 $method .= '<br>(' . __ ( 'lang_v1.card_transaction_no' )
                 . ': ' . $transactionPayment->card_transaction_number . ')';
             } elseif ($transactionPayment->method == 'bank_transfer') {
                $method.=  blank($transactionPayment->bank_account_name) ? '': '<br>'. strtoupper($transactionPayment->bank_account_name);
                $method.=  blank($transactionPayment->bank_account_holder) ? '': ' | '. $transactionPayment->bank_account_holder;
                 $method .= '<br>(' . __ ( 'lang_v1.bank_account_no' ) . ': '
                 . $transactionPayment->bank_account_number . ')';
             } elseif ($transactionPayment->method == 'custom_pay_1') {
                 $method = __ ( 'lang_v1.custom_payment_1' ) . '<br>(' . __ ( 'lang_v1.transaction_no' )
                 . ': ' . $transactionPayment->transaction_no . ')';
             } elseif ($transactionPayment->method == 'custom_pay_2') {
                 $method = __ ( 'lang_v1.custom_payment_2' ) . '<br>(' . __ ( 'lang_v1.transaction_no' )
                 . ': ' . $transactionPayment->transaction_no . ')';
             } elseif ($transactionPayment->method == 'custom_pay_3') {
                 $method = __ ( 'lang_v1.custom_payment_3' ) . '<br>(' . __ ( 'lang_v1.transaction_no' )
                 . ': ' . $transactionPayment->transaction_no . ')';
             }
            return $method;
            };
        @endphp

                <!-- Budget Detail-->
        <div class="modal-body tab-item-detail">
            <div class="row" id="budget_detail">
                <br>

                <!-- Business identity selection -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                {!! Form::select('business_entities_id', [$query->businessSite->id => $query->businessSite->name], $query->businessSite->id, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;','disabled', 'placeholder' => __('-')]); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
                                {!! Form::select('business_sites_id',  [$query->businessLocation->id => $query->businessLocation->name], $query->businessLocation->id, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')]); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                {!! Form::select('business_units_id',[$query->businessUnit->id => $query->businessUnit->name], $query->businessUnit->id, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')]); !!}
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                <!-- Budget request information -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('category_id', __('category.category_name') . ':') !!}
                                {!! Form::select('category_id',
                                    ($query->category_id ? [$query->category->id => $query->category->name] : []),
                                     $query->category_id ? $query->category->id : null,
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')]);
                                !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="form-group">
                                {!! Form::label('expense_id', __('expense.expense_category').':') !!}
                                {!! Form::select('expense_id',
                                    ($query->expenseCategory ? [$query->expenseCategory->id => $query->expenseCategory->name]: []),
                                    ($query->expenseCategory->id ?? null),
                                    ['class' => 'form-control select2', 'disabled','style' => 'width: 100%;',  'placeholder' => __('-')]);
                                !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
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
                </div>
                <hr>

                <!-- Budget request information -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('amount', __('Amount') . ':') !!}
                                {!! Form::text('amount', number_format($query->amount, 0, ",", "."), ['class' => 'form-control', 'disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('coa', __('Charts Of Accounts') . ':') !!}
                            <div>
                                {!! Form::select('coa', [$query->codeOfAccount->id => $query->codeOfAccount->name], $query->codeOfAccount->id,  ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('Charts Of Accounts')]); !!}
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4">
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
                    </div>
                </div>
                <hr>

                <!-- Budget request bill information -->
                <div class="row">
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

                    <div class="col-md-6">
                        <div class="form-group">
                            <div>
                                {!! Form::label('tax_rate_id', __('tax_rate.tax_rates') . ':') !!}
                                {!! Form::select('tax_rate_id', ($query->taxRate ? [ $query->taxRate->id => $query->taxRate->name.' | '. $query->taxRate->tax_object_code.' | '. $query->taxRate->tax_object_desc ] : []), ($query->taxRate ? $query->taxRate->id : null),  ['class' => 'form-control select2', 'disabled','style' => 'width: 100%;', 'placeholder' => __('-')]); !!}
                            </div>
                        </div>

                        @if(($query->taxRate ?? false) &&(collect($query->transactions ?? [])->first()->is_npwp ?? false))
                            <div class="form-group">
                                {!! Form::label('is_npwp', __('with NPWP') . ':') !!}
                                <div>
                                    {!! Form::select('is_npwp',
                                        ['1' => 'Yes', '0' => 'No'],
                                        ($query->contact ? $query->contact->is_npwp : null),
                                        ['class' => 'form-control select2', 'style' => 'width: 100%;','disabled', 'placeholder' => __('-')]);
                                    !!}
                                </div>
                            </div>
                        @endif

                        @if(($query->contact ? !blank($query->contact->is_npwp ): false) && ($query->taxRate ?? false))
                            @if($query->contact->is_npwp  == 1)
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('tax_amount_npwp', __('Tax amount NPWP') . ':') !!}
                                        {!! Form::text('tax_amount_npwp', number_format(($query->taxRate ? $query->taxRate ->amount * $query->amount : 0), 0, ",", ".") , ['class' => 'form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('-')]); !!}
                                    </div>
                                </div>


                                {{--                        @if((collect($query->transactions ?? [])->first()->is_npwp ?? false) && collect($query->transactions ?? [])->first()->is_npwp == 0)--}}
                            @elseif($query->contact->is_npwp  == 0)
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('tax_amount_npwp', __('Tax amount non NPWP') . ':') !!}
                                        {!! Form::text('tax_amount_npwp',  number_format(($query->taxRate? $query->taxRate->amount_non_npwp * $query->amount : 0), 0, ",", "."), ['class' => 'form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('-')]); !!}
                                    </div>
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
                <hr>

                <!-- Budget request vendor information -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div>
                                {!! Form::label('vendor', __('tax_rate.vendor') ) !!}
                                {!! Form::select('vendor',
                                    ($query->contact ? [$query->contact->id => $query->contact->supplier_business_name . (($query->contact->supplier_business_name && $query->contact->name) ? ' | ' : '') .$query->contact->name ]: []),
                                    ($query->contact ? $query->contact->id : null),
                                    ['class' => 'form-control select2 ','disabled', 'placeholder' => __('-')]);
                                !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('contact_type', __('Contact type') ) !!}
                            <div>
                                {!! Form::select('contact_type', [
                                '0' => 'Individual',
                                '1' => 'Business',
                                ],
                                ($query->contact ? (blank($query->contact->supplier_business_name) ? '0' : '1') : null), ['class' => 'form-control select2', 'style' => 'width: 100%;','disabled', 'placeholder' => __('-')]); !!}
                            </div>
                        </div>
                        <div class="form-group">
                            {!! Form::label('tax_number', __('contact.tax_no') ) !!}
                            {!! Form::text('tax_number', $query->contact ? $query->contact->tax_number : null, ['class' => 'form-control','disabled', 'placeholder' => __('-')]); !!}
                        </div>
                    </div>
                </div>
                <hr>

                <!-- Note -->
                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            {!! Form::label('desc', __('Description') . ':') !!}
                            <div>
                                {!! Form::textarea('desc', $query->desc, ['class' => 'form-control', 'style' => 'width: 100%;','disabled', 'placeholder' => __('Description')]); !!}
                            </div>
                        </div>

                    </div>
                    @if($query->attachments ?? false)
                        <div class="col-md-12">
                        @foreach($query->attachments as $attachment)
                                <div class="form-group">
                                    {!! Form::label('desc', __('Document') . ':') !!}
                                    <div style="display: flex;    width: auto; overflow: hidden; overflow-x: auto;">
                                            @foreach($query->attachments as $attachment)
                                                <a href="{{$attachment->document_url}}"
                                                   style="
                                                            padding: 10px;
                                                            background-color: #fea431;
                                                            color: white;
                                                            width: max-content;
                                                            border-radius: 20px;
                                                            margin:5px;
                                                            text-wrap: nowrap;
                                                            height: fit-content;
                                                         "
                                                > {{$attachment->file_name}}</a>
                                            @endforeach
                                    </div>

                                </div>
                        @endforeach

                        </div>

                    @endif

                </div>
            </div>


        </div>
        <!-- Bill Detail-->
        <div class="modal-body tab-item-detail hidden">
            @foreach($query->transactions as  $transaction)
                <div class="border padding-10 margin-bottom-20 "
                     style="border: 1px solid lightgray; border-radius: 10px" id="bill_detail">
                    <div class="row">
                        <!-- Invoice Type -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <div id="split_business_units_checkbox">


                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                            {!! Form::select('business_units_id',[$transaction->businessUnit->id => $transaction->businessUnit->name], $transaction->businessUnit->id, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('business.business_units')]); !!}
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('category_id', __('essentials::lang.departments'). ':') !!}
                                            {!! Form::select('category_id',[$query->category->id => $query->category->name], $query->category->id, ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('category.add_category')]); !!}
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('total_before_tax', __('Total before tax') . ':') !!}
                                    {!! Form::text('total_before_tax', number_format($transaction->total_before_tax, 0, ",", "."), ['class' => 'form-control','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                                </div>
                            </div>


                            <div class="form-group">
                                <div>
                                    {!! Form::label('tax_amount', __('Tax') . ':') !!}
                                    {!! Form::text('tax_amount', number_format($transaction->tax_amount, 0, ",", ".") , ['class' => 'form-control k','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                                </div>
                            </div>

                            <div class="form-group">

                                <div>
                                    {!! Form::label('final_total', __('Total') . ':') !!}
                                    {!! Form::text('final_total[]["'.$transaction->businessUnit->id.'"]', number_format($transaction->final_total, 0, ",", ".") , [ 'step' =>'any','class' => 'form-control form-control-icheck','disabled','style' => 'width: 100%;', 'placeholder' => __('Amount')]); !!}
                                </div>

                            </div>
                        </div>
                    </div>

                    @if(!blank($transaction->transactionPayments?? []) )
                        <br>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>
                                        @lang('DATE PAID')
                                    </th>
                                    <th>
                                        @lang('REFERENCE NO')
                                    </th>
                                    <th>
                                        @lang('AMOUNT')
                                    </th>
                                    <th>
                                        @lang('PAYMENT METHOD')
                                    </th>
                                    <th>
                                        @lang('PAYMENT NOTE')
                                    </th>
                                    <th>
                                        @lang('DOCUMENT')
                                    </th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($transaction->transactionPayments as  $transactionPayment)

                                    <tr>

                                        <td>{{$transactionPayment->paid_on}}</td>
                                        <td>{{$transactionPayment->payment_ref_no}}</td>
                                        <td>@format_currency($transactionPayment->amount)</td>
                                        <td>
                                            {!! $getMethodElement($transactionPayment, $paymentTypes)!!}
                                        </td>
                                        <td>{{$transactionPayment->note}}</td>
                                        <td>
                                            <a href="{{$transactionPayment->document_url ?? '#'}}" target="_blank">
                                                {{$transactionPayment->document_url ? 'Document' : '-'}}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>

                                </tfoot>
                            </table>
                        </div>
                    @endif
                    {{--                        <br>--}}
                    <br>
                </div>
            @endforeach
        </div>
        <!-- Approve Detail-->
        <div class="modal-body tab-item-detail hidden">

            <div class="border padding-10 margin-bottom-20 " style="border: 1px solid lightgray; border-radius: 10px"
                 id="approve_detail">
                <div class="row">
                    <!-- Invoice Type -->

                </div>


                @if(!blank($query->budgetApproval ? $query->budgetApproval->budgetApprovalHistories : []) )
                    <br>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>
                                    @lang('DATE')
                                </th>
                                <th>
                                    @lang('APPROVE CREATOR')
                                </th>
                                <th>
                                    @lang('APPROVE OWNER')
                                </th>
                                <th>
                                    @lang('APPROVE CONTROLLER')
                                </th>
                                <th>
                                    @lang('NOTE')
                                </th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach( ($query->budgetApproval ? ($query->budgetApproval->budgetApprovalHistories ?? []): []) as  $budgetApprovalHistory)
                                <tr>
                                    <td> {{@format_datetime($budgetApprovalHistory->created_at)}} </td>
                                    <td>
                                            <span class="label" style="
                                                background-color:{{collect($budgetApprovalStatus)->where('id',$budgetApprovalHistory->approval_by_budget_creator)->first()->color}}">
                                            {{collect($budgetApprovalStatus)->where('id',$budgetApprovalHistory->approval_by_budget_creator)->first()->name ?? 'SYSTEM' }}
                                            </span>
                                    </td>
                                    <td>
                                            <span class="label" style="
                                                background-color:{{collect($budgetApprovalStatus)->where('id',$budgetApprovalHistory->approval_by_budget_owner)->first()->color}}">
                                            {{collect($budgetApprovalStatus)->where('id',$budgetApprovalHistory->approval_by_budget_owner)->first()->name ?? 'SYSTEM' }}
                                            </span>
                                    </td>
                                    <td>
                                            <span class="label" style="
                                                background-color:{{collect($budgetApprovalStatus)->where('id',$budgetApprovalHistory->approval_by_budget_controller)->first()->color}}">
                                            {{collect($budgetApprovalStatus)->where('id',$budgetApprovalHistory->approval_by_budget_controller)->first()->name ?? 'SYSTEM' }}
                                            </span>
                                    </td>
                                    <td>{{$budgetApprovalHistory->note}}</td>
                                    {{--                                        <td> {@format_currency($transactionPayment->amount)} </td>--}}
                                    {{--                                        <td>--}}
                                    {{--                                            {!! $getMethodElement($transactionPayment, $paymentTypes)!!}--}}
                                    {{--                                        </td>--}}
                                    {{--                                        <td>{{$transactionPayment->note}}</td>--}}
                                    {{--                                        <td>--}}
                                    {{--                                            <a href="{{$transactionPayment->document_url ?? '#'}}" target="_blank" >--}}
                                    {{--                                                {{$transactionPayment->document_url ? 'Document' : '-'}}--}}
                                    {{--                                            </a>--}}
                                    {{--                                        </td>--}}
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>

                            </tfoot>
                        </table>
                    </div>
                @else
                    <p class="justify-content-center"
                       style="margin:auto;text-align: center;padding-top: 15px;color: grey;"> No history approval </p>
                @endif
                <br>
            </div>
        </div>
        <div class="modal-footer">
            {{-- @if($job_sheet->status->is_completed_status != 1)
                <button type="submit" class="btn btn-danger ladda-button update_status_button hide mark-as-complete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.add_parts_and_mark_complete' )</button>
            @endif


            <button type="submit" class="btn btn-success ladda-button update_status_button mark-as-incomplete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.save_and_add_parts' )</button> --}}
            {{--            <button type="submit" class="btn btn-primary ladda-button" data-href="">@lang( 'messages.update' )</button>--}}
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
        </div>

        {!! Form::close() !!}
    </div>
    <!-- /.modal-content -->
    <script>
        $(document).ready(function() {
            $('.input-icheck#purchase_in_diff_currency').each(function(index, el) {
                $(el).on('click', function(event) {
                    $('.form-control-icheck').each(function(i, el) {
                        if (i == index) {
                            if ($(el).prop('disabled')) {
                                $(el).prop('disabled', false);
                            } else {
                                $(el).prop('disabled', true);
                            }

                        }
                    });
                });
            });

            //     .on('click', function (event) {
            //     console.log($(this).find().closest('#final_total'));
            //     $(this).closest('input#final_total').prop("disabled", false);
            //         // .each(function() {
            //         //     console.log(this)
            //         //     $(this).prop("disabled", false);
            //         // });
            //
            //
            //     $('input#purchase_in_diff_currency').siblings("input").prop("disabled", false);
            //     // $('input#final_total').prop("disabled", false);
            // });
            // $('input#purchase_in_diff_currency').on('ifUnchecked', function (event) {
            //     console.log('asd');
            // });

        });
    </script>
</div><!-- /.modal-dialog -->