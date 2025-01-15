<div class="modal-dialog  modal-lg" style="min-width: 80%" role="document">
    <div class="modal-content">
        {!! Form::open([
            'url' => action('\Modules\Budgeting\Http\Controllers\BudgetingController@updateBudgetDataVerification', [
                $query->id,
            ]),
            'method' => 'put',
            'id' => 'update_status_data_verification_form',
        ]) !!}
        <div class="modal-header ">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <div class="row">
                <h6 class="modal-title text-black text-capitalize"
                    style='font-size: 1.5rem; font-weight: 600;  font-family: Roboto, BlinkMacSystemFont, sans-serif !important;'>
                    {{ __('Budget Request :  ') }} ( #{{ $query->budget_no }} )</h6>
                <hr>

                <div class="col-md-12">
                    {{ Form::tabNav('first_name', [
                        ['name' => 'Budget Details', 'id' => 'budget_detail_tab', 'class' => 'text-black tab-link'],
                        ['name' => 'Bill Details', 'id' => 'bill_detail_tab', 'class' => 'tab-link'],
                        ['name' => 'Approve Details', 'id' => 'approve_detail_tab', 'class' => 'tab-link'],
                        ['name' => 'Documents', 'id' => 'documents_tab', 'class' => 'tab-link'],
                    ]) }}
                </div>
            </div>
        </div>

        @php
            $getMethodElement = function ($transactionPayment, $paymentTypes) {
                $method = '' . ($transactionPayment->method ? $paymentTypes[$transactionPayment->method] ?? '' : '');
                if ($transactionPayment->method == 'cheque') {
                    $method .= '<br>(' . __('lang_v1.cheque_no') . ': ' . $transactionPayment->cheque_number . ')';
                } elseif ($transactionPayment->method == 'card') {
                    $method .=
                        '<br>(' .
                        __('lang_v1.card_transaction_no') .
                        ': ' .
                        $transactionPayment->card_transaction_number .
                        ')';
                } elseif ($transactionPayment->method == 'bank_transfer') {
                    $method .= blank($transactionPayment->bank_account_name)
                        ? ''
                        : '<br>' . strtoupper($transactionPayment->bank_account_name);
                    $method .= blank($transactionPayment->bank_account_holder)
                        ? ''
                        : ' | ' . $transactionPayment->bank_account_holder;
                    $method .=
                        '<br>(' . __('lang_v1.bank_account_no') . ': ' . $transactionPayment->bank_account_number . ')';
                } elseif ($transactionPayment->method == 'custom_pay_1') {
                    $method =
                        __('lang_v1.custom_payment_1') .
                        '<br>(' .
                        __('lang_v1.transaction_no') .
                        ': ' .
                        $transactionPayment->transaction_no .
                        ')';
                } elseif ($transactionPayment->method == 'custom_pay_2') {
                    $method =
                        __('lang_v1.custom_payment_2') .
                        '<br>(' .
                        __('lang_v1.transaction_no') .
                        ': ' .
                        $transactionPayment->transaction_no .
                        ')';
                } elseif ($transactionPayment->method == 'custom_pay_3') {
                    $method =
                        __('lang_v1.custom_payment_3') .
                        '<br>(' .
                        __('lang_v1.transaction_no') .
                        ': ' .
                        $transactionPayment->transaction_no .
                        ')';
                }
                return $method;
            };
        @endphp

        <!-- Budget Detail-->
        {{-- <div class="modal-body tab-item-detail" style="max-height: 500px; overflow-y: auto"> --}}
        <div class="modal-body tab-item-detail" style="max-height: 500px; overflow-y: auto">
            <input type="hidden" id="populatedRow" name="populatedRow" value="{{ $query->budget_request_details }}">
            <div class="row" id="budget_detail">
                <br>

                <!-- Business identity selection -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_entities_id', __('business.business_entities') . ':') !!}
                                {!! Form::select(
                                    'business_entities_id',
                                    // [$query->businessSite->id => $query->businessSite->name],
                                    // [$query->businessLocation->id => $query->businessLocation->id],
                                    $sites,
                                    // $query->businessSite->id ?? null,
                                    $query->businessLocation->id ?? null,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_sites_id', __('business.business_locations') . ':') !!}
                                {!! Form::select(
                                    'business_sites_id',
                                    // [$query->businessLocation->id => $query->businessLocation->name],
                                    // [$query->businessSite->id => $query->businessSite->id],
                                    $entities,
                                    // $query->businessLocation->id ?? null,
                                    $query->businessSite->id ?? null,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('business_units_id', __('business.business_units') . ':') !!}
                                {!! Form::select(
                                    'business_units_id',
                                    $units,
                                    // [$query->businessUnit->id => $query->businessUnit->name],
                                    $query->businessUnit->id ?? null,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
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
                                {{-- {!! Form::label('category_id', __('category.category_name') . ':') !!} --}}
                                {!! Form::label('category_id', __('Functions') . ':') !!}
                                {!! Form::select(
                                    'category_id',
                                    // $query->category_id ? [$query->category->id => $query->category->name] : [],
                                    $categories,
                                    $query->category_id ? $query->category->id : null,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-md-4">
                        <div class="form-group">
                            <div class="form-group">
                                {!! Form::label('expense_id', __('expense.expense_category') . ':') !!}
                                {!! Form::select(
                                    'expense_id',
                                    // $query->expenseCategory ? [$query->expenseCategory->id => $query->expenseCategory->name] : [],
                                    $expenseCategories,
                                    $query->expenseCategory->id ?? null,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('budget_type_name', __('Budget Type') . ':') !!}
                            <div>
                                {!! Form::select(
                                    'budget_type_name',
                                    // [
                                    //     'vendor_payment' => 'Vendor Payment',
                                    //     'advance' => 'Advance',
                                    //     'reimbursement' => 'Reimbursement',
                                    //     'runds_receipt' => 'Funds Receipt',
                                    //     'lpj' => 'LPJ',
                                    // ],
                                    $budgetTypes,
                                    $query->budget_type,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'placeholder' => __('Budget type'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('payment_type', __('Payment Type') . ':') !!}
                            <div>
                                {!! Form::select(
                                    'payment_type',
                                    [
                                        'standard' => 'Standard Payment',
                                        'urgent' => 'Urgent Payment',
                                    ],
                                    $query->payment_type,
                                    [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'placeholder' => __('Payment type'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Budget request information -->
                <div class="row">
                    {{-- <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('amount', __('Amount') . ':') !!}
                                {!! Form::text('amount', number_format($query->amount, 0, ',', '.'), [
                                    'class' => 'form-control',
                                    'disabled',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Amount'),
                                ]) !!}
                            </div>
                        </div>
                    </div> --}}
                    {{--                    <div class="col-md-4"> --}}
                    {{--                        <div class="form-group"> --}}
                    {{--                            {!! Form::label('coa', __('Charts Of Accounts') . ':') !!} --}}
                    {{--                            <div> --}}
                    {{--                                {!! Form::select('coa', [$query->codeOfAccount->id => $query->codeOfAccount->name], $query->codeOfAccount->id,  ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('Charts Of Accounts')]); !!} --}}
                    {{--                            </div> --}}
                    {{--                        </div> --}}

                    {{--                    </div> --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('invoice_number', __('Invoice Number') . ':') !!}
                                {!! Form::text('invoice_number', $query->invoice_number ?? null, [
                                    'class' => 'form-control ',
                                    'id' => 'invoice_number',
                                    optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                    'placeholder' => __('Invoice Number'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('invoice_date', __('Invoice Date') . ':') !!}
                                {!! Form::text('invoice_date', $query->invoice_date ?? null, [
                                    'class' => 'form-control month-datepicker',
                                    'id' => 'invoice_date',
                                    optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                    'placeholder' => __('Invoice Date'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('vat_invoice_number', __('VAT Invoice No.') . ':') !!}
                                {!! Form::text('vat_invoice_number', $query->vat_invoice_number, [
                                    'class' => 'form-control ',
                                    'id' => 'vat_invoice_number',
                                    optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                    'placeholder' => __('Enter VAT Invoice No.'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                <!-- Budget request bill information -->
                {{-- DPP , PPN, WHT group --}}
                <div class="row">
                    {{-- #1 --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="form-check">
                                {!! Form::checkbox(
                                    'ppn_checkbox',
                                    number_format($query->transactions[0]['tax_amount'], 0, ',', '') ?? 0,
                                    $query->taxRate ? true : false,
                                    [
                                        'class' => 'form-check-input',
                                        'id' => 'ppn_checkbox',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                    ],
                                ) !!}
                                {!! Form::label('ppn_checkbox', __('VAT'), ['class' => 'form-check-label']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('amount', __('Amount') . ':') !!}
                                {!! Form::text('amount', number_format($query->amount, 0, ',', '.'), [
                                    'class' => 'form-control',
                                    'disabled',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Amount'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    {{-- #3 --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('dpp_input', __('Tax Basis') . ':') !!}
                                {{-- {!! Form::text('dpp_input', number_format($query->transactions[0]['total_before_tax'], 0, ',', '.') ?? 0, [ --}}
                                {!! Form::text('dpp_input', number_format($query->transactions_sum_total_before_tax, 0, ',', '.') ?? 0, [
                                    'class' => 'form-control',
                                    'id' => 'dpp_input',
                                    optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                    'placeholder' => __('Enter tax basis'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('vat_amount', __('VAT Amount') . ':') !!}
                                {{-- {!! Form::text('final_total', number_format($query->transactions[0]['final_total'], 0, ',', '.') ?? 0, [ --}}
                                {!! Form::text('vat_amount', number_format($query->transactions[0]['tax_amount'], 0, ',', '.') ?? 0, [
                                    'class' => 'form-control',
                                    'id' => 'vat_amount',
                                    'disabled',
                                    'placeholder' => __('VAT Amount'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{--                    <div class="col-md-6"> --}}
                    {{--                        <div class="form-group"> --}}
                    {{--                            {!! Form::label('invoice_type', __('Invoice Type') . ':') !!} --}}
                    {{--                            <div> --}}
                    {{--                                {!! Form::select('invoice_type', [ --}}
                    {{--                                'all' => 'All', --}}
                    {{--                                'split' => 'Split Bill', --}}
                    {{--                                ], --}}
                    {{--                                $query->invoice_type, ['class' => 'form-control select2','disabled', 'style' => 'width: 100%;', 'placeholder' => __('Invoice Type')]); !!} --}}
                    {{--                            </div> --}}
                    {{--                        </div> --}}
                    {{--                    </div> --}}


                    {{-- #2 --}}
                    {{-- <div class="col-md-6"> --}}
                    {{-- <div class="form-group">
                            <div>
                                {!! Form::label('tax_rate_id', __('tax_rate.tax_rates') . ':') !!}
                                {!! Form::select(
                                    'tax_rate_id',
                                    $query->taxRate
                                        ? [
                                            $query->taxRate->id =>
                                                $query->taxRate->name .
                                                ' | ' .
                                                $query->taxRate->tax_object_code .
                                                ' | ' .
                                                $query->taxRate->tax_object_desc,
                                        ]
                                        : [],
                                    $query->taxRate ? $query->taxRate->id : null,
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')],
                                ) !!}
                            </div>
                        </div> --}}

                    {{-- @if (($query->taxRate ?? false) && (collect($query->transactions ?? [])->first()->is_npwp ?? false))
                            <div class="form-group">
                                {!! Form::label('is_npwp', __('with NPWP') . ':') !!}
                                <div>
                                    {!! Form::select('is_npwp', ['1' => 'Yes', '0' => 'No'], $query->contact ? $query->contact->is_npwp : null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'disabled',
                                        'placeholder' => __('-'),
                                    ]) !!}
                                </div>
                            </div>
                        @endif --}}

                    {{-- @if (($query->contact ? !blank($query->contact->is_npwp) : false) && ($query->taxRate ?? false)) --}}
                    {{-- @if ($query->contact->is_npwp == 1) --}}
                    {{-- <div class="col-md-6">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('tax_percentage_npwp', __('Tax Percentage NPWP') . ':') !!}
                                            {!! Form::text('tax_percentage_npwp', $query->taxRate ? $query->taxRate->amount : 0, [
                                                'class' => 'form-control',
                                                'disabled',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('-'),
                                            ]) !!}
                                        </div>
                                    </div>
                                </div> --}}
                    {{-- <div class="col-md-6">
                                    <div class="form-group">
                                        <div>
                                            {!! Form::label('tax_amount_npwp', __('Tax amount NPWP') . ':') !!}
                                            {!! Form::text(
                                                'tax_amount_npwp',
                                                $query->taxRate ? number_format($query->taxRate->amount * $query->amount, 0, ',', '.') : 0,
                                                ['class' => 'form-control', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')],
                                            ) !!}
                                        </div>
                                    </div>
                                </div> --}}

                    {{--                        @if ((collect($query->transactions ?? [])->first()->is_npwp ?? false) && collect($query->transactions ?? [])->first()->is_npwp == 0) --}}
                    {{-- @elseif($query->contact->is_npwp == 0) --}}
                    {{-- <div class="form-group">
                                    <div>
                                        {!! Form::label('tax_amount_npwp', __('Tax amount non NPWP') . ':') !!}
                                        {!! Form::text(
                                            'tax_amount_npwp',
                                            $query->taxRate ? number_format($query->taxRate->amount_non_npwp * $query->amount, 0, ',', '.') : 0,
                                            ['class' => 'form-control', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')],
                                        ) !!}
                                    </div>
                                </div> --}}
                    {{-- @endif --}}
                    {{-- @end`if --}}
                    {{-- </div> --}}

                    {{-- @if (!blank($query->contact->taxRate)) --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('tax_wht_desc', __('Withholding Tax Description') . ':') !!}
                                {!! Form::text(
                                    'tax_wht_desc',
                                    $query->budget_type == '2'
                                        ? optional($userContact['tax_rate'])->name . ' - ' . optional($userContact['tax_rate'])->tax_object_desc ??
                                            'No-WHT'
                                        : optional(optional($query->contact)->taxRate)->name .
                                                '  -  ' .
                                                optional(optional($query->contact)->taxRate)->tax_object_desc ??
                                            'No-WHT',
                                    // ($query->budget_type == '2'
                                    //         ? $userContact['tax_rate']->name
                                    //         : optional($query->contact)->taxRate)
                                    //     ? optional(optional($query->contact)->taxRate)->name .
                                    //         '  -  ' .
                                    //         optional(optional($query->contact)->taxRate)->tax_object_desc
                                    //     : 'No-WHT',
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Withholding Tax Description'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('amount_tax_wht', __('Withholding Tax Rate') . ':') !!}
                                {{-- {!! Form::text('tax_wht', number_format($query->amount * $query->contact->taxRate->amount, 0, ',', '.'), [ --}}
                                {!! Form::text(
                                    'amount_tax_wht',
                                    // $query->contact->taxRate
                                    //     ? ($query->contact->is_npwp == 1
                                    //         ? optional($query->contact->taxRate)->amount
                                    //         : optional($query->contact->taxRate)->amount_non_npwp)
                                    //     : 0,
                                    // $query->transactions[0]['wht_percentage']*100.'%' ?? 0,
                                    isset($query->transactions[0]['wht_percentage'])
                                        ? number_format($query->transactions[0]['wht_percentage'] * 100, 0) . '%'
                                        : '0%',
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Withholding Tax Rate'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('tax_wht', __('Withholding Tax Value') . ':') !!}
                            <div id="auto_wht_tax_amount_container">
                                {!! Form::text(
                                    'tax_wht',
                                    number_format($query->transactions->first()->wht_tax_amount, 0, ',', '.'),
                                    // ($query->budget_type == '2'
                                    //         ? number_format($query->transactions->first()->wht_tax_amount, 0, ',', '.')
                                    //         : optional($query->contact)->taxRate)
                                    //     ? (optional($query->contact)->is_npwp == 1
                                    //         ? number_format($query->amount * optional(optional($query->contact)->taxRate)->amount, 0, ',', '.')
                                    //         : number_format(
                                    //             $query->amount * optional(optional($query->contact)->taxRate)->amount_non_npwp,
                                    //             0,
                                    //             ',',
                                    //             '.',
                                    //         ))
                                    //     : 0,
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Withholding Tax'),
                                    ],
                                ) !!}
                            </div>
                            <div id="custom_wht_tax_amount_container" style="display: none;">
                                {!! Form::number('custom_wht_tax_amount', intval($query->transactions->first()->wht_tax_amount ?? 0), [
                                    'id' => 'custom_wht_tax_amount',
                                    'class' => 'form-control',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Withholding Tax'),
                                    'step' => '0.01',
                                    optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                ]) !!}
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px; margin-top: 8px;">
                                <input type="checkbox" class="input-icheck" id="auto_calculate_wht_checkbox"
                                    @if (empty($query->transactions->first()->is_custom_wht_tax_amount)) checked @endif
                                    @if (optional($query->ftaStatuses)->name == 'Completed') disabled @endif style="margin: 0;">
                                <label for="auto_calculate_wht_checkbox" style="margin: 0; padding: 0;">Auto Calculate
                                    WHT
                                    Value</label>
                            </div>
                        </div>
                    </div>
                    {{-- @endif --}}
                </div>
                <hr>

                <!-- Budget request vendor information -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('vendor', __('tax_rate.vendor')) !!}
                            <div>
                                {!! Form::select(
                                    'vendor',
                                    // $query->contact
                                    //     ? [
                                    //         $query->contact->id =>
                                    //             $query->contact->supplier_business_name .
                                    //             ($query->contact->supplier_business_name && $query->contact->name ? ' | ' : '') .
                                    //             $query->contact->name,
                                    //     ]
                                    //     : [],
                                    $vendor,
                                    $query->budget_type == '2' ? $userContact['id'] ?? null : ($query->contact ? optional($query->contact)->id : null),
                                    [
                                        'class' => 'form-control select2 ',
                                        optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('employee_name', __('Employee Name') . ':') !!}
                                {!! Form::text('employee_name', $query->employee_name ?? null, [
                                    'class' => 'form-control',
                                    'disabled',
                                    // optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Withholding Tax'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('desc', __('Description')) !!}
                            {!! Form::text('desc', $query->desc, [
                                'class' => 'form-control',
                                optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                'placeholder' => __('-'),
                            ]) !!}
                        </div>


                        {{-- <div class="form-group">
                            {!! Form::label('contact_type', __('Contact type')) !!}
                            <div>
                                {!! Form::select(
                                    'contact_type',
                                    [
                                        '0' => 'Individual',
                                        '1' => 'Business',
                                    ],
                                    $query->contact ? (blank($query->contact->supplier_business_name) ? '0' : '1') : null,
                                    ['class' => 'form-control select2', 'style' => 'width: 100%;', 'disabled', 'placeholder' => __('-')],
                                ) !!}
                            </div>
                        </div> --}}
                        {{-- <div class="form-group">
                            {!! Form::label('tax_number', __('contact.tax_no')) !!}
                            {!! Form::text('tax_number', $query->contact ? $query->contact->tax_number : null, [
                                'class' => 'form-control',
                                'disabled',
                                'placeholder' => __('-'),
                            ]) !!}
                        </div> --}}
                    </div>
                </div>
                <hr>
                {{-- baank name --}}
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('bank_name', __('Bank Name')) !!}
                            {{-- {!! Form::text('bank_name', $query->desc, [ --}}
                            {!! Form::text(
                                'bank_name',
                                $query->budget_type == '2' ? $userContact['bank_details']->bank_name : optional($query->contact)->custom_field2,
                                [
                                    'class' => 'form-control',
                                    'disabled',
                                    'placeholder' => __('-'),
                                ],
                            ) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('bank_account_name', __('Bank Account Name')) !!}
                            {{-- {!! Form::text('bank_name', $query->desc, [ --}}
                            {!! Form::text(
                                'bank_account_name',
                                $query->budget_type == '2'
                                    ? $userContact['bank_details']->account_holder_name
                                    : optional($query->contact)->custom_field3,
                                [
                                    'class' => 'form-control',
                                    'disabled',
                                    'placeholder' => __('-'),
                                ],
                            ) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('bank_account_number', __('Bank Account Number')) !!}
                            {{-- {!! Form::text('bank_name', $query->desc, [ --}}
                            {!! Form::text(
                                'bank_account_number',
                                $query->budget_type == '2'
                                    ? $userContact['bank_details']->account_number
                                    : optional($query->contact)->custom_field1,
                                [
                                    'class' => 'form-control',
                                    'disabled',
                                    'placeholder' => __('-'),
                                ],
                            ) !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            {!! Form::label('bank_account_address', __('Bank Account Adddress')) !!}
                            {{-- {!! Form::text('bank_name', $query->desc, [ --}}
                            {!! Form::text(
                                'bank_account_address',
                                $query->budget_type == '2' ? $userContact['bank_details']->branch : optional($query->contact)->custom_field4,
                                [
                                    'class' => 'form-control',
                                    'disabled',
                                    'placeholder' => __('-'),
                                ],
                            ) !!}
                        </div>
                    </div>
                </div>
                <hr>

                <!-- Note -->
                {{--                <div class="row"> --}}
                {{--                    <div class="col-md-12"> --}}

                {{--                        <div class="form-group"> --}}
                {{--                            {!! Form::label('desc', __('Description') . ':') !!} --}}
                {{--                            <div> --}}
                {{--                                {!! Form::textarea('desc', $query->desc, ['class' => 'form-control', 'style' => 'width: 100%;','disabled', 'placeholder' => __('Description')]); !!} --}}
                {{--                            </div> --}}
                {{--                        </div> --}}

                {{--                    </div> --}}
                {{--                    @if ($query->attachments ?? false) --}}
                {{--                        <div class="col-md-12"> --}}
                {{--                        @foreach ($query->attachments as $attachment) --}}
                {{--                                <div class="form-group"> --}}
                {{--                                    {!! Form::label('desc', __('Document') . ':') !!} --}}
                {{--                                    <div style="display: flex;    width: auto; overflow: hidden; overflow-x: auto;"> --}}
                {{--                                            @foreach ($query->attachments as $attachment) --}}
                {{--                                                <a href="{{$attachment->document_url}}" --}}
                {{--                                                   style=" --}}
                {{--                                                            padding: 10px; --}}
                {{--                                                            background-color: #fea431; --}}
                {{--                                                            color: white; --}}
                {{--                                                            width: max-content; --}}
                {{--                                                            border-radius: 20px; --}}
                {{--                                                            margin:5px; --}}
                {{--                                                            text-wrap: nowrap; --}}
                {{--                                                            height: fit-content; --}}
                {{--                                                         " --}}
                {{--                                                > {{$attachment->file_name}}</a> --}}
                {{--                                            @endforeach --}}
                {{--                                    </div> --}}

                {{--                                </div> --}}
                {{--                        @endforeach --}}

                {{--                        </div> --}}

                {{--                    @endif --}}

                {{--                </div> --}}
            </div>
            <div class="row">
                <div class="row col-md-12" style="margin-top: 30px">
                    <div class="col-md-12" style="overflow: auto">
                        <table class="table width-100 dataTables_wrapper form-inline dt-bootstrap no-footer"
                            id="data-table-budget-request">
                            <thead>
                                <tr>
                                    <th>Acc Code</th>
                                    <th> Chart of account name</th>
                                    <th> Description</th>
                                    <th> Acc Code</th>
                                    <th> Budget COA name</th>
                                    <th> Budget COA Detail</th>
                                    <th> Request COA for</th>
                                    <th> Request COA Detail for</th>
                                    <th>Category</th>
                                    <th>Expense type</th>
                                    <th>Budget type</th>
                                    <th>Note</th>
                                    <th>Qty</th>
                                    <th>Amount</th>
                                    <th> Total</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody id="budget-request-list">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <!-- Bill Detail-->
        <div class="modal-body tab-item-detail hidden" style="max-height: 500px; overflow-y: auto">
            @foreach ($query->transactions as $transaction)
                <div class="border padding-10 margin-bottom-20 "
                    style="border: 1px solid lightgray; border-radius: 10px" id="bill_detail">
                    <div class="row">
                        <!-- Invoice Type -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <div id="split_business_units_checkbox">
                                    {{-- <div class="form-group">
                                        <div>
                                            {!! Form::label('bill_business_units_id', __('business.business_units') . ':') !!}
                                            {!! Form::select(
                                                'bill_business_units_id',
                                                [$transaction->businessUnit->id => $transaction->businessUnit->name],
                                                $transaction->businessUnit->id,
                                                [
                                                    'class' => 'form-control select2',
                                                    'disabled',
                                                    'style' => 'width: 100%;',
                                                    'placeholder' => __('business.business_units'),
                                                ],
                                            ) !!}
                                        </div>
                                    </div> --}}

                                    <div class="form-group">
                                        {!! Form::label('budget_no', __('Budget No.')) !!}
                                        {!! Form::text('budget_no', $query->budget_no, [
                                            'class' => 'form-control',
                                            'disabled',
                                            'placeholder' => __('-'),
                                        ]) !!}
                                    </div>
                                    {{-- units --}}
                                    <div class="form-group">
                                        {!! Form::label('site_id', __('Location')) !!}
                                        {!! Form::text('site_id', optional($query->businessSite)->name, [
                                            'class' => 'form-control',
                                            'disabled',
                                            'placeholder' => __('-'),
                                        ]) !!}
                                    </div>
                                    <div class="form-group">
                                        {!! Form::label('unit_id', __('Units')) !!}
                                        {!! Form::text('unit_id', optional($transaction->businessUnit)->name, [
                                            'class' => 'form-control',
                                            'disabled',
                                            'placeholder' => __('-'),
                                        ]) !!}
                                    </div>

                                    {{-- <div class="form-group">
                                        <div>
                                            {!! Form::label('bill_category_id', __('essentials::lang.departments') . ':') !!}
                                            {!! Form::select('bill_category_id', [$query->category->id => $query->category->name], $query->category->id, [
                                                'class' => 'form-control select2',
                                                'disabled',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('category.add_category'),
                                            ]) !!}
                                        </div>
                                    </div> --}}
                                    <div class="form-group">
                                        {!! Form::label('budget_desc', __('Budget Description')) !!}
                                        {!! Form::text('budget_desc', $query->desc, [
                                            'class' => 'form-control',
                                            'disabled',
                                            'placeholder' => __('-'),
                                        ]) !!}
                                    </div>

                                    {{-- <div class="form-group">
                                        <div>
                                            {!! Form::label('bill_amount', __('Amount') . ':') !!}
                                            {!! Form::text('bill_amount', number_format($query->amount, 0, ',', '.'), [
                                                'class' => 'form-control',
                                                'disabled',
                                                'style' => 'width: 100%;',
                                                'placeholder' => __('Amount'),
                                            ]) !!}
                                        </div>
                                    </div> --}}
                                    <div class="form-group">
                                        {!! Form::label('invoice_no', __('Invoice Number')) !!}
                                        {!! Form::text('invoice_no', $query->invoice_number, [
                                            'class' => 'form-control',
                                            'disabled',
                                            'placeholder' => __('-'),
                                        ]) !!}
                                    </div>

                                </div>
                            </div>


                            <div class="form-group">
                                {!! Form::label('vendor', __('tax_rate.vendor')) !!}
                                {!! Form::text(
                                    'vendor',
                                    $query->budget_type == '2' ? $userContact['name'] : optional($query->contact)->supplier_business_name,
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('tax_number', __('contact.tax_no')) !!}
                                {!! Form::text(
                                    'tax_number',
                                    $query->budget_type == '2'
                                        ? optional($userContact['bank_details'])->tax_payer_id
                                        : optional($query->contact)->tax_number,
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('bank_account_number', __('Bank Account Number')) !!}
                                {!! Form::text(
                                    'bank_account_number',
                                    $query->budget_type == '2'
                                        ? $userContact['bank_details']->account_number
                                        : optional($query->contact)->custom_field1,
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>
                            <div class="form-group">
                                {!! Form::label('bank_name', __('Bank Name')) !!}
                                {!! Form::text(
                                    'bank_name',
                                    $query->budget_type == '2' ? $userContact['bank_details']->bank_name : optional($query->contact)->custom_field2,
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>
                            <div class="form-group">
                                {!! Form::label('bank_account_name', __('Bank Account Name')) !!}
                                {!! Form::text(
                                    'bank_account_name',
                                    $query->budget_type == '2'
                                        ? $userContact['bank_details']->account_holder_name
                                        : optional($query->contact)->custom_field3,
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'placeholder' => __('-'),
                                    ],
                                ) !!}
                            </div>

                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <div>
                                    {!! Form::label('bill_total_before_tax', __('Tax Basis') . ':') !!}
                                    {!! Form::text('bill_total_before_tax', number_format($transaction->total_before_tax, 0, ',', '.'), [
                                        // {{-- {!! Form::text('bill_total_before_tax', number_format($query->transactions_sum_total_before_tax, 0, ',', '.'), [ --}}
                                        'class' => 'form-control',
                                        'disabled',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Amount'),
                                    ]) !!}
                                </div>
                            </div>


                            <div class="form-group">
                                <div>
                                    {!! Form::label('bill_tax_amount', __('Value Added Tax') . ':') !!}
                                    {!! Form::text('bill_tax_amount', number_format($transaction->tax_amount, 0, ',', '.'), [
                                        'class' => 'form-control',
                                        'disabled',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Amount'),
                                    ]) !!}
                                </div>
                            </div>
                            {{-- #wht --}}
                            <div class="form-group">
                                <div>
                                    {!! Form::label('bill_tax_wht', __('Withholding Tax') . ':') !!}
                                    {!! Form::text(
                                        'bill_tax_wht',
                                        // $query->contact->taxRate
                                        //     ? number_format(optional($query->contact->taxRate)->amount * $query->amount, 0, ',', '.')
                                        //     : 0,
                                        number_format($query->transactions[0]['wht_tax_amount'], 0, ',', '.') ?? 0,
                                        [
                                            'class' => 'form-control',
                                            'disabled',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('WithHolding Tax'),
                                        ],
                                    ) !!}
                                </div>
                            </div>

                            <div class="form-group">
                                <div>
                                    {!! Form::label('bill_final_total', __('Total Payment') . ':') !!}
                                    {!! Form::text(
                                        'bill_final_total[]["' . optional($transaction->businessUnit)->id . '"]',
                                        number_format($transaction->final_total, 0, ',', '.'),
                                        [
                                            'step' => 'any',
                                            'class' => 'form-control form-control-icheck',
                                            'disabled',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Amount'),
                                        ],
                                    ) !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!blank($transaction->transactionPayments ?? []))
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
                                    @foreach ($transaction->transactionPayments as $transactionPayment)
                                        <tr>

                                            <td>{{ $transactionPayment->paid_on }}</td>
                                            <td>{{ $transactionPayment->payment_ref_no }}</td>
                                            <td>@format_currency($transactionPayment->amount)</td>
                                            <td>
                                                {!! $getMethodElement($transactionPayment, $paymentTypes) !!}
                                            </td>
                                            <td>{{ $transactionPayment->note }}</td>
                                            <td>
                                                <a href="{{ $transactionPayment->document_url ?? '#' }}"
                                                    target="_blank">
                                                    {{ $transactionPayment->document_url ? 'Document' : '-' }}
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
                    {{--                        <br> --}}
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


                @if (!blank($query->budgetApproval ? $query->budgetApproval->budgetApprovalHistories : []))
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

                                @foreach ($query->budgetApproval ? $query->budgetApproval->budgetApprovalHistories ?? [] : [] as $budgetApprovalHistory)
                                    <tr>
                                        <td> {{ @format_datetime($budgetApprovalHistory->created_at) }} </td>
                                        <td>
                                            <span class="label"
                                                style="
                                                background-color:{{ collect($budgetApprovalStatus)->where('id', $budgetApprovalHistory->approval_by_budget_creator)->first()->color }}">
                                                {{ collect($budgetApprovalStatus)->where('id', $budgetApprovalHistory->approval_by_budget_creator)->first()->name ?? 'SYSTEM' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="label"
                                                style="
                                                background-color:{{ collect($budgetApprovalStatus)->where('id', $budgetApprovalHistory->approval_by_budget_owner)->first()->color }}">
                                                {{ collect($budgetApprovalStatus)->where('id', $budgetApprovalHistory->approval_by_budget_owner)->first()->name ?? 'SYSTEM' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="label"
                                                style="
                                                background-color:{{ collect($budgetApprovalStatus)->where('id', $budgetApprovalHistory->approval_by_budget_controller)->first()->color }}">
                                                {{ collect($budgetApprovalStatus)->where('id', $budgetApprovalHistory->approval_by_budget_controller)->first()->name ?? 'SYSTEM' }}
                                            </span>
                                        </td>
                                        <td>{{ $budgetApprovalHistory->note }}</td>
                                        {{--                                        <td> {@format_currency($transactionPayment->amount)} </td> --}}
                                        {{--                                        <td> --}}
                                        {{--                                            {!! $getMethodElement($transactionPayment, $paymentTypes)!!} --}}
                                        {{--                                        </td> --}}
                                        {{--                                        <td>{{$transactionPayment->note}}</td> --}}
                                        {{--                                        <td> --}}
                                        {{--                                            <a href="{{$transactionPayment->document_url ?? '#'}}" target="_blank" > --}}
                                        {{--                                                {{$transactionPayment->document_url ? 'Document' : '-'}} --}}
                                        {{--                                            </a> --}}
                                        {{--                                        </td> --}}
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
        <!-- Documents -->
        <div class="modal-body tab-item-detail hidden" style="max-height: 500px; overflow-y: auto">

            <div class="border padding-10 margin-bottom-20 " style="border: 1px solid lightgray; border-radius: 10px"
                id="documents">

                <div class="row">
                    @foreach ($query->attachments as $document)
                        <div class="col-sm-3 col-md-3 invoice-col">
                            <a class="thumbnail"
                                href="{{ blank($document->document_url) ? asset('img/default.png') : $document->document_url }}"
                                target="blank">
                                <img src="{{ blank($document->document_url) ? asset('img/default.png') : $document->document_url }}"
                                    alt="attachment image">
                            </a>
                        </div>
                    @endforeach
                </div>
                <br>
            </div>
        </div>

        <div class="modal-footer">
            {{-- @if ($job_sheet->status->is_completed_status != 1)
                <button type="submit" class="btn btn-danger ladda-button update_status_button hide mark-as-complete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.add_parts_and_mark_complete' )</button>
            @endif


            <button type="submit" class="btn btn-success ladda-button update_status_button mark-as-incomplete-btn" data-href="{{action('\Modules\Repair\Http\Controllers\JobSheetController@addParts', [$job_sheet->id])}}">@lang( 'repair::lang.save_and_add_parts' )</button> --}}
            {{--            <button type="submit" class="btn btn-primary ladda-button" data-href="">@lang( 'messages.update' )</button> --}}

            @if (optional($query->ftaStatuses)->name != 'Completed')
                <button type="submit" class="btn btn-primary ladda-button" id="submitted-button" data-href="">
                    @lang('messages.update')
                </button>
            @endif
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}
    </div>
    <!-- /.modal-content -->
    <script>
        function toggleAutoCalculateWHT() {
            const isAutoCalculate = $('#auto_calculate_wht_checkbox').is(':checked');

            if (isAutoCalculate) {
                $('#auto_wht_tax_amount_container').show();
                $('#custom_wht_tax_amount_container').hide();
            } else {
                $('#custom_wht_tax_amount_container').show();
                $('#auto_wht_tax_amount_container').hide();
            }
        }

        $(document).ready(function() {
            toggleAutoCalculateWHT();

            $('#auto_calculate_wht_checkbox').on('change', function() {
                toggleAutoCalculateWHT();
            });



            let dataTable = @json($dataTable);
            var groupColumn = [1, 2];
            let listPeriods = [];

            groupedData = getGroupData(dataTable, ['coa', 'coa_sub', 'business_units_id'])
            dataTable = [];
            Object.keys(groupedData).forEach(function(data) {
                groupedData[data].forEach(function(d) {
                    d.group = data
                    dataTable.push(d)
                })
            })
            let table = $('#data-table-budget-request').DataTable({
                data: dataTable,
                // .sort((a, b) => {
                // // Compare financial_year first
                // if (a.financial_year !== b.financial_year) {
                //     return a.financial_year - b.financial_year;
                // }

                // If financial_year is the same, compare financial_month
                //     return a.financial_month - b.financial_month;
                // }),
                'searching': false,
                'paging': false,
                'info': false,
                "columns": [{
                        "data": "group"
                    },
                    {
                        "data": "business_units_id"
                    },
                    {
                        "data": "unit_name",
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = data ?? rowData.site_name
                            }
                            return data;
                        }
                    },
                    {
                        "data": "gl_code",
                        'orderable': false
                    },
                    {
                        "data": "coa_name",
                        'orderable': false
                    },
                    {
                        "data": "coa_sub_name",
                        'orderable': false
                    },
                    {
                        "data": "request_coa_name",
                        'orderable': false
                    },
                    {
                        "data": "request_coa_sub_name",
                        'orderable': false
                    },
                    {
                        "data": "category_name",
                        'orderable': false
                    },
                    {
                        "data": "expense_name",
                        'orderable': false
                    },
                    {
                        "data": "budget_type_name",
                        'orderable': false
                    },

                    {
                        "data": "desc",
                        'orderable': false,
                        'defaultContent': '-'
                    },
                    {
                        "data": "quantity",
                        'orderable': false,
                        'defaultContent': 1
                    },
                    {
                        "data": "amount",
                        'orderable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = formatNumber(data)
                            }
                            return data;
                        }
                    },
                    {
                        "data": "amount",
                        'orderable': false,
                        'render': function(data, type, rowData, meta) {
                            if (type === 'display') {
                                data = formatNumber(rowData.amount * rowData.quantity)
                            }
                            return data;
                        }
                    },
                    {
                        data: null,
                        // defaultContent: '<a href="#" class="edit-link" style="width: 100%;"><span class="btn btn-primary" style="width: 100%;">Edit</span></a>',
                        render: function(data, type, rowData, meta) {
                            if (rowData.ftaName == 'Completed') {
                                return null;
                                // return '<a href="#" class="edit-link disabled" style="width: 100%;" tabindex="-1" aria-disabled="true"><span class="btn btn-primary disabled" style="width: 100%;">Edit</span></a>';
                            } else {
                                return '<a href="#" class="edit-link" style="width: 100%;"><span class="btn btn-primary" style="width: 100%;">Edit</span></a>';
                            }
                        },
                        orderable: false
                    },
                ],
                columnDefs: [{
                        targets: [0, 1, 2],
                        visible: false,
                    },
                    {
                        'targets': 'no-sort',
                        'orderable': false,
                        'searchable': false,
                    }
                ],
                order: [],
                stripeClasses: [],
                drawCallback: function(settings) {
                    var api = this.api();
                    var rows = api.rows({
                        page: 'current'
                    }).nodes();
                    var last = null;
                    var tbodyData = this.api().data()
                    api.columns(groupColumn, {
                        page: "current"
                    }).every(function(groupIndex) {
                        this.data().each(function(group, i) {
                            if (last !== group) {
                                if (groupIndex == groupColumn[groupColumn.length - 1]) {
                                    let total = tbodyData.reduce(function(s, a) {
                                        if (a.unit_name == group) {
                                            return s + (a.quantity * a.amount);
                                        } else {
                                            return s
                                        }
                                    }, 0);

                                    $(rows)
                                        .eq(i)
                                        .before(
                                            '<tr class="group bg-cikal-blue">' +
                                            '<td colspan="12">' +
                                            (group ?? tbodyData[i]['site_name']) +
                                            '</td>' +
                                            '<td colspan="">' +
                                            formatNumber(total) +
                                            '</td>' +
                                            '</tr>'
                                        );
                                }
                                last = group;

                            } else {

                            }
                        });
                    });
                },
            });
            table.rows().every(function(rowIdx, tableLoop, rowLoop) {
                var data = this.data();
                let splitData = data['split_units'] ?? []
                if (splitData.length > 0) {

                    let tableSplit = `
                                    <table class="split-table">
                                        <thead>
                                            <tr>
                                                <td> Unit </td>
                                                <td> Budget COA name</td>
                                                <td> Budget COA Detail</td>
                                                <td> Quantity </td>
                                                <td> amount </td>
                                                <td> Description </td>
                                                <td> total </td>
                                            </tr>
                                        </thead>
                                        <tbody>`



                    let splitData = data['split_units'] ?? []
                    splitData.forEach(function(d) {
                        tableSplit = tableSplit + '<tr>'

                        tableSplit = tableSplit + '<td>' + d.unit_name ?? '-' + '</td>'
                        tableSplit = tableSplit + '<td>' + d.coa_name ?? '-' + '</td>'
                        tableSplit = tableSplit + '<td>' + d.coa_sub_name ?? '-' + '</td>'
                        tableSplit = tableSplit + '<td>' + d.quantity ?? '-' + '</td>'
                        tableSplit = tableSplit + '<td>' + d.amount ?? '-' + '</td>'
                        tableSplit = tableSplit + '<td>' + d.desc ?? '-' + '</td>'
                        tableSplit = tableSplit + '<td>' + d.quantity * d.amount ?? '-' + '</td>'

                        tableSplit = tableSplit + '</tr>'
                    })

                    tableSplit = tableSplit + `
                                        </tbody>
                                     </table>`
                    this.child('<dl>  ' + tableSplit + '</dl>').show()
                }
                // ... do something with data(), or this.node(), etc
            });

            function getGroupData(dataTable, groupBys) {
                let updateKey = null
                groupedData = dataTable.reduce((result, item, i) => {
                    let key = ''
                    groupBys.forEach(function(d) {
                        key = key + (item[d] ?? '') + '-';

                    })
                    listPeriods[`${item.financial_year}-${item.financial_month}`] = null;
                    if (!result[key]) {
                        result[key] = [];

                    }

                    const existingItemIndex = result[key].findIndex(function(d) {
                        return d.financial_year == item.financial_year && d.financial_month == item
                            .financial_month && d.coa == item.coa && d.coa_sub == item.coa_sub && d
                            .business_sites_id == item.business_sites_id && d.business_units_id ==
                            item.business_units_id
                    });

                    if (existingItemIndex >= 0) {
                        result[key][existingItemIndex] = item;
                        updateKey = key

                    } else {
                        result[key].push(item);
                    }

                    if (existingItemIndex >= 0) {
                        if (result[key][i] ?? false) {
                            result[key][i]['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                        }
                    }
                    return result;
                }, []);

                if (updateKey) {
                    groupedData[updateKey].map(function(d) {
                        d['amount'] = dataTable[dataTable.length - 1].amount ?? 0
                        return d
                    })
                }

                return groupedData;
            }

            function formatNumber(number) {
                return new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR"
                }).format(number);
            }

            function submitForm(e) {
                e.preventDefault();

                const employeeName = $('#employee_name').val();
                const invoiceNumber = $('#invoice_number').val();
                const invoiceDate = $('#invoice_date').val();
                const vatInvoiceNumber = $('#vat_invoice_number').val();
                const entitiesId = $('select#business_entities_id').val();
                const sitesId = $('select#business_sites_id').val();
                const unitsId = $('select#business_units_id').val();
                const categoryId = $('select#category_id').val();
                const expenseId = $('select#expense_id').val();
                const budgetType = $('select#budget_type_name').val();
                const paymentType = $('select#payment_type').val();
                const vendor = $('select#vendor').val();
                const finalAmount = parseFloat($('#amount').val().replace(/\./g, ''));
                const taxBasis = parseFloat($('#dpp_input').val().replace(/\./g, ''));
                const taxWht = parseFloat($('#tax_wht').val().replace(/\./g, ''));
                const isPPN = $('#ppn_checkbox').is(':checked') ? true : false;
                const isAutoCalculateWht = $('#auto_calculate_wht_checkbox').is(':checked') ? 1 : 0;
                const customWhtTaxAmount = parseFloat($('#custom_wht_tax_amount').val().replace(/\./g, ''));

                const detailBR = $('#populatedRow').val() === '' ? null : JSON.parse($('#populatedRow')
                    .val());
                const BRDetailId = detailBR?.id ?? null;
                const amount = detailBR?.amount ?? null;
                const coaId = detailBR?.coa_id ?? null;
                const coaSubId = detailBR?.coa_sub_id ?? null;
                const quantity = detailBR?.quantity ?? null;
                // const finalAmount = detailBR?.final_amount ?? null;
                const desc = $('#desc').val();

                const data = {
                    employeeName,
                    invoiceNumber,
                    invoiceDate,
                    vatInvoiceNumber,
                    entitiesId,
                    sitesId,
                    unitsId,
                    categoryId,
                    expenseId,
                    budgetType,
                    paymentType,
                    vendor,
                    finalAmount,
                    taxBasis,
                    taxWht,
                    isPPN,
                    BRDetailId,
                    amount,
                    coaId,
                    coaSubId,
                    quantity,
                    isAutoCalculateWht,
                    customWhtTaxAmount,
                    desc,
                };

                var ladda = Ladda.create(document.querySelector('.ladda-button'));
                ladda.start();
                $.ajax({
                    method: 'PUT',
                    url: $(this).attr("action"),
                    dataType: 'json',
                    data: data,
                    success: function(result) {
                        ladda.stop();
                        if (result.success == true) {
                            $('#status_modal').modal('hide');
                            if (result.msg) {
                                toastr.success(result.msg);
                            }
                            advance_table.ajax.reload();
                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
            }

            // Add event listener
            $('form#update_status_data_verification_form').on('submit', submitForm);

            // Remove event listener
            $('#editModal').on('hidden.bs.modal', function() {
                $('form#update_status_data_verification_form').off('submit', submitForm);
            });

            $('.select2').select2();

            // $('#data-table-budget-request tbody').on('click', 'tr', function() {
            // $('#data-table-budget-request tbody').on('click', '.edit-btn ', function() {
            $('#data-table-budget-request tbody').on('click', '.edit-link ', function(e) {
                e.preventDefault();
                // let data = table.row(this).data();
                // let data = table.row($(this).parents('tr')).data();
                $('#data-table-budget-request tbody tr').removeClass('selected');
                $(this).closest('tr').addClass('selected');
                let data = table.row($(this).closest('tr')).data();
                populateEditModal(data);
                $('#editModal').modal('show');
            });

            $('#editModal .close').on('click', function() {
                $('#editModal').modal('hide');
            });

            $('#closeModal').on('click', function() {
                $('#editModal').modal('hide');
            });

            $('#saveChanges').click(function() {
                // let updatedData = $('#editForm').serializeArray().reduce(function(obj, item) {
                //     obj[item.name] = item.value;
                //     return obj;
                // }, {});
                // table.row('.selected').data(updatedData).draw(false);
                // $('#editModal').modal('hide');

                let updatedData = $('#editForm').serializeArray().reduce(function(obj, item) {
                    obj[item.name] = item.value;
                    return obj;
                }, {});
                updatedData['coa_id'] = updatedData['editCoaId'];
                updatedData['coa_sub_id'] = updatedData['editSubCoaId'];
                // Update the row data in DataTable
                let rowIndex = table.row('.selected').index();
                let rowData = table.row(rowIndex).data();

                let coaName = '',
                    glCode = '';
                const coaNameGlCode = $('#editCoaId').select2('data')[0].text;
                const matches = coaNameGlCode.match(/^(.+?)\s*\(([^)]+)\)$/);
                if (matches) {
                    coaName = matches[1].trim();
                    glCode = matches[2].trim();
                }

                const finalAmount = parseInt($('#editQty').val()) * parseFloat($('#editAmount')
                    .val());
                rowData['final_amount'] = finalAmount;
                rowData['quantity'] = parseInt($('#editQty').val());
                rowData['amount'] = parseFloat($('#editAmount').val());
                rowData['coa_id'] = updatedData['editCoaId'];
                rowData['coa_name'] = coaName;
                rowData['gl_code'] = glCode;
                rowData['request_coa_name'] = coaName;
                rowData['coa_sub'] = updatedData['editSubCoaId'];
                rowData['coa_sub_id'] = updatedData['editSubCoaId'];
                rowData['request_coa_sub'] = updatedData['editSubCoaId'];
                rowData['request_coa_sub_id'] = updatedData['editSubCoaId'];
                rowData['coa_sub_name'] = $('#editSubCoaId').select2('data')[0].text;;
                rowData['request_coa_sub_name'] = $('#editSubCoaId').select2('data')[0].text;

                let formattedAmount = new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(finalAmount);

                $('#amount').val(formattedAmount);
                $('#populatedRow').val(JSON.stringify(rowData));

                // Object.keys(updatedData).forEach(key => {
                //     if (updatedData[key] !== "") {
                //         rowData[key] = updatedData[key];
                //     }
                // });

                table.row(rowIndex).data(rowData).draw(false);
                // table.row(rowIndex).data(populatedRow).draw(false);
                table.draw();

                $('#editModal').modal('hide');
            });

            function populateEditModal(data) {
                $('#populatedRow').val(JSON.stringify(data));
                $('#editCoaId').val(data.coa_id);
                $('#editSubCoaId').val(data.coa_sub_id);
                $('#editQty').val(data.quantity);
                $('#editAmount').val(data.amount);
                // Populate other fields as needed
            }

            $('#editModal').on('show.bs.modal', function(e) {
                $('#status_modal .close').removeAttr('data-dismiss');
            });

            $('#editModal').on('hidden.bs.modal', function(e) {
                $('#status_modal .close').attr('data-dismiss', 'modal');
                $('#status_modal').modal('show');
            });

            $(document).on('change', '#editCoaId', function(e) {
                getSubCoa();
            });

            function getSubCoa() {
                var data = {
                    business_sites_id: $('#business_sites_id').val(),
                    business_units_id: $('#business_units_id').val(),
                    business_entities_id: $('#business_entities_id').val(),
                    coa_id: $('#editCoaId').val(),
                    type: 'budget_request',
                    // category: $('#category_id').val() ?? null,
                };

                $.ajax({
                    method: 'GET',
                    url: '/accounting/sub-coa/coa-sub-fresh',
                    dataType: 'html',
                    // dataType: 'json',
                    // contentType: 'application/json',
                    data: data,
                    success: function(result) {
                        $('select#editSubCoaId:not([data-id])').html(result);
                    },
                });
            }

            $('#invoice_date').datepicker({
                uiLibrary: 'bootstrap4',
                format: 'yyyy-mm-dd', // Set the date format to show month and year
                // startView: 'months', // Set the starting view to months
                // minViewMode: 'months', // Set the minimum view to months
                autoclose: true,
                todayBtn: 'linked',
                // defaultViewDate: {
                //     year: currentYear,
                //     month: currentMonth,
                // }, // Adjust as needed
            });

            $(document).on('change', '#ppn_checkbox', function() {
                let vatAmount = $('#vat_amount')
                let isChecked = $(this).is(':checked')
                let dppValue = $('#dpp_input').val().replace(/[^0-9]/g, '')

                if (isChecked) {
                    let ppn = dppValue * 0.11
                    vatAmount.val(new Intl.NumberFormat('id-ID', {
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(ppn))
                } else {
                    vatAmount.val(0)
                }
            })

            $(document).on('input', '#dpp_input', function() {
                let vatCheckbox = $('#ppn_checkbox').is(':checked')
                let vatAmount = $('#vat_amount')
                let whtValue = $('#tax_wht')
                let whtTaxRate = $('#amount_tax_wht').val().replace(/%/g, '')
                let value = this.value.replace(/[^0-9]/g, '')

                $(this).val(new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(value))

                whtValue.val(new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(value * (whtTaxRate / 100)))



                if (vatCheckbox) {
                    let ppn = value * 0.11
                    vatAmount.val(new Intl.NumberFormat('id-ID', {
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(ppn))
                } else {
                    vatAmount.val(0)
                }
            })
        });
    </script>
    <style>
        table.split-table thead {
            background-color: aliceblue;
            padding: 10px;
            text-align: center;
            font-weight: 700;
        }

        table.split-table {
            width: 100%;
            text-align: center;
        }

        .select2-container .select2-selection--multiple {
            min-height: 45px;
        }

        .sub-title {
            text-align: center;
            font-size: 16px;
            border-bottom: 1px solid;
            font-weight: 600;
            padding: 5px;
            margin-bottom: 30px;
        }

        .select2-selection--multiple {
            overflow: hidden !important;
            height: auto !important;
        }

        .budgeting_header_form {
            background-color: aliceblue;
            height: fit-content;
            display: inline-block;
            border-radius: 10px;
        }

        .form-item {
            background-color: aliceblue;
            height: fit-content;
            display: inline-block;
            border-radius: 10px;
        }

        .total-nominal {
            font-weight: normal;
        }

        .total-label {
            font-size: 12px;
            float: right;
            font-weight: 600;
            padding: 0px;
            margin-top: -23px;
        }

        .budget-table-div {
            width: 100%;
            margin-bottom: 20px;
            overflow-x: scroll;
            position: relative;
        }

        .budget-table {
            min-width: 100%;
            width: max-content;
            border-collapse: collapse;
        }

        .budget-table td {
            min-width: 150px;
        }

        .budget-table thead td {
            font-size: 12px;
            border: 1px solid black;
            text-align: center;
            vertical-align: middle !important;
        }

        .budget-table tbody td {
            font-size: 12px;
            padding: 0px 10px;
            border: 1px solid black;
            text-align: center;
            vertical-align: middle !important;
        }

        .bg-cikal-blue {
            border: 1px solid white !important;
            background-color: var(--cikal-blue);
            color: white;
        }
    </style>
</div><!-- /.modal-dialog -->

{{-- Modal for editing a row --}}
<div class="modal fade" id="editModal" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h5 class="modal-title" id="editModalLabel">{{ __('Edit Budget Request') }}</h5>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <div class="form-group">
                        <div>
                            {!! Form::label('editCoaId', __('COA') . ':') !!}
                            {!! Form::select('editCoaId', $coa, $query->coa, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'placeholder' => __('-'),
                            ]) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        <div>
                            {!! Form::label('editSubCoaId', __('Sub COA') . ':') !!}
                            {!! Form::select('editSubCoaId', $subCoa, optional($query->budgetRequestDetails[0])->coa_sub_id, [
                                'class' => 'form-control select2',
                                'style' => 'width: 100%;',
                                'placeholder' => __('-'),
                            ]) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="editQty">{{ __('Qty') }}</label>
                        <input type="number" class="form-control" id="editQty" name="qty">
                    </div>
                    <div class="form-group">
                        <label for="editAmount">{{ __('Amount') }}</label>
                        <input type="text" class="form-control" id="editAmount" name="amount">
                    </div>
                    {{-- Other fields as needed --}}
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="saveChanges">{{ __('Save changes') }}</button>
                {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button> --}}
                <button type="button" class="btn btn-secondary" id="closeModal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>
