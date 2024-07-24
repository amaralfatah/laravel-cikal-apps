<div class="modal-dialog  modal-lg" style="min-width: 80%" role="document">
    <div class="modal-content">
        {!! Form::open([
            'url' => action('\App\Http\Controllers\TaxRateController@updateBudget', [$query->id]),
            'method' => 'put',
            'id' => 'update_calculation_budget_request',
        ]) !!}
        {{-- {!! Form::open([
            'url' => action('\App\Http\Controllers\TaxRateController@newUpdateBudget', [$query->id]),
            'method' => 'put',
            'id' => 'new_update_calculation_budget_request',
        ]) !!} --}}
        <div class="modal-header ">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <div class="row">
                <h4 class="modal-title text-black text-capitalize"
                    style='font-size: 1.5rem; font-weight: 600;  font-family: Roboto, BlinkMacSystemFont, sans-serif !important;'>
                    {{ __('Tax management :  ') }} ( #{{ $query->budget_no }} )</h4>
                <hr>

                <div class="col-md-12">
                    {{ Form::tabNav('first_name', [
                        ['name' => 'Budget Details', 'id' => 'budget_detail', 'class' => 'text-black'],
                        ['name' => 'Bill Details', 'id' => 'bill_detail_tab', 'class' => 'tab-link'],
                        ['name' => 'Documents', 'id' => 'documents'],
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
        <div class="modal-body tab-item-detail">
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
                                    // $query->businessSite->id,
                                    [$query->businessLocation->id => $query->businessLocation->name],
                                    $query->businessLocation->id,
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'disabled', 'placeholder' => __('-')],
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
                                    // $query->businessLocation->id,
                                    [$query->businessSite->id => $query->businessSite->name],
                                    $query->businessSite->id,
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')],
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
                                    // [optional($query->businessUnit)->id => optional($query->businessUnit)->name],
                                    $units,
                                    optional($query->businessUnit)->id,
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')],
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
                                {!! Form::label('category_id', __('category.category_name') . ':') !!}
                                {!! Form::select(
                                    'category_id',
                                    $query->category_id ? [$query->category->id => $query->category->name] : [],
                                    $query->category_id ? $query->category->id : null,
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="form-group">
                                {!! Form::label('expense_id', __('expense.expense_category') . ':') !!}
                                {!! Form::select(
                                    'expense_id',
                                    $query->expenseCategory ? [$query->expenseCategory->id => $query->expenseCategory->name] : [],
                                    $query->expenseCategory->id ?? null,
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('budget_type', __('Budget Type') . ':') !!}
                            <div>
                                {!! Form::select(
                                    'budget_type',
                                    // [
                                    //     'vendor_payment' => 'Vendor Payment',
                                    //     'advance' => 'Advance',
                                    //     'reimbursement' => 'Reimbursement',
                                    //     'runds_receipt' => 'Funds Receipt',
                                    //     'lpj' => 'LPJ',
                                    // ],
                                    $budgetTypes,
                                    $query->budget_type,
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('Budget type')],
                                ) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                <!-- Budget request information -->
                <div class="row">
                    <div class="col-md-3">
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
                                    ['class' => 'form-control select2', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('Payment type')],
                                ) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('invoice_number', __('Invoice No.') . ':') !!}
                                {!! Form::text('invoice_number', $query->invoice_number ?? null, [
                                    'class' => 'form-control ',
                                    'id' => 'invoice_number',
                                    'disabled',
                                    'placeholder' => __('Invoice Number'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('invoice_date', __('Invoice Date') . ':') !!}
                                {!! Form::text('invoice_date', $query->invoice_date ?? null, [
                                    'class' => 'form-control month-datepicker',
                                    'id' => 'invoice_date',
                                    'disabled',
                                    'placeholder' => __('Invoice Date'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('vat_invoice_number', __('VAT Invoice No.') . ':') !!}
                                {!! Form::text('vat_invoice_number', $query->vat_invoice_number, [
                                    'class' => 'form-control ',
                                    'id' => 'vat_invoice_number',
                                    'disabled',
                                    'placeholder' => __('Enter VAT Invoice No.'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                <!-- Budget request bill information -->
                <div class="row">

                    <div class="col-md-3">
                        {{-- <div class="form-group">
                            <div>
                                {!! Form::label('tax_rate_id', __('tax_rate.tax_rates') . ':*') !!}
                                {!! Form::select('tax_rate_id', $taxRates, $query->taxRate ? $query->taxRate->id : null, [
                                    'class' => 'form-control select2 ',
                                    'style' => 'width: 100%;',
                                    'required',
                                    'disabled',
                                    'placeholder' => __('tax_rate.add_tax_rate'),
                                    'data-budget-request-id' => $query->id,
                                ]) !!}
                            </div>
                        </div> --}}
                        <div class="form-group">
                            <div class="form-check">
                                {!! Form::checkbox(
                                    'ppn_checkbox',
                                    number_format($query->transactions[0]['tax_amount'], 0, ',', '') ?? 0,
                                    $query->taxRate ? true : false,
                                    [
                                        'class' => 'form-check-input',
                                        'id' => 'ppn_checkbox',
                                        // optional($query->ftaStatuses)->name == 'Completed' ? 'disabled' : 'enabled',
                                        'disabled',
                                    ],
                                ) !!}
                                {!! Form::label('ppn_checkbox', __('VAT'), ['class' => 'form-check-label']) !!}
                            </div>
                        </div>


                        @php
                            $taxAmount = collect($query->transactions ?? [])->sum('tax_amount');
                            $finalTotal = collect($query->transactions ?? [])->sum('final_total');
                            $totalBeforeTax = collect($query->transactions ?? [])->sum('total_before_tax');
                            $isChangeFinalTotal = $totalBeforeTax - $taxAmount - $finalTotal != 0;
                        @endphp
                        {{-- @if ($query->contact ? $query->contact->is_npwp : null)
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('tax_value', __('Tax Rates') . ':') !!}
                                        {!! Form::text('tax_value', $query->taxRate ? $query->taxRate->amount : 0, [
                                            'step' => 'any',
                                            // 'class' => 'input_number form-control',
                                            'class' => 'form-control',
                                            'id' => 'tax_value',
                                            'disabled',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Amount'),
                                            'data-tax-value' => $query->taxRate ? $query->taxRate->amount : 0,
                                        ]) !!}
                                    </div>
                                    <a href="{{ url('tax-rates/setting') }}" target="_blank" class="button">Edit Tax
                                        Value</a>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="checkbox"
                                        style="position: absolute;right: 0;transform: translate(-29px, -15px);">

                                        {!! Form::checkbox('change_final_total', 1, $isChangeFinalTotal, [
                                            'class' => 'input-icheck',
                                            'id' => 'change_final_total',
                                        ]) !!}
                                        {{ $isChangeFinalTotal ? 'Uncheck to update' : 'update' }}
                                    </div>
                                    <div id="tax_npwp">
                                        {!! Form::label('tax_amount_npwp', __('Tax amount NPWP') . ':') !!}
                                        {!! Form::text('tax_amount_npwp', number_format($query->transactions->sum('tax_amount'), 0, ',', '.'), [
                                            'step' => 'any',
                                            'class' => ' form-control',
                                            'disabled',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Amount'),
                                            'data-amount' => $query->taxRate ? $query->taxRate->amount * $query->amount : 0,
                                        ]) !!}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div>
                                        {!! Form::label('tax_value', __('Tax Rates') . ':') !!}
                                        {!! Form::text('tax_value', ($query->taxRate ? $query->taxRate->amount_non_npwp : 0) * 100 . '%', [
                                            'step' => 'any',
                                            'class' => ' form-control',
                                            'disabled',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Amount'),
                                            'data-tax-value' => $query->taxRate ? $query->taxRate->amount_non_npwp : 0,
                                        ]) !!}
                                    </div>
                                    <a href="{{ url('tax-rates/setting') }}" target="_blank" class="button">Edit Tax
                                        Value</a>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="checkbox"
                                        style="position: absolute;right: 0;transform: translate(-29px, -15px);">

                                        {!! Form::checkbox('change_final_total', 1, $isChangeFinalTotal, [
                                            'class' => 'input-icheck',
                                            'id' => 'change_final_total',
                                        ]) !!}
                                        {{ $isChangeFinalTotal ? 'Uncheck to update' : 'update' }}
                                    </div>
                                    <div id="tax_non_npwp">
                                        {!! Form::label('tax_amount_non_npwp', __('Tax amount non NPWP') . ':') !!}
                                        {!! Form::text('tax_amount_non_npwp', @num_format($query->transactions->sum('tax_amount')), [
                                            'step' => 'any',
                                            'class' => 'input_number form-control form-control-icheck',
                                            'disabled',
                                            'style' => 'width: 100%;',
                                            'placeholder' => __('Amount'),
                                            'data-amount' => $query->taxRate ? $query->taxRate->amount_non_npwp * $query->amount : 0,
                                        ]) !!}
                                    </div>

                                </div>
                            </div>
                        @endif --}}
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
                                    'data-amount' => $query->amount,
                                ]) !!}
                            </div>
                        </div>
                    </div>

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
                                {!! Form::label('total_payment', __('VAT Amount') . ':') !!}
                                {{-- {!! Form::text('total_payment', number_format($query->transactions[0]->final_total, 0, ',', '.'), [ --}}
                                {!! Form::text('total_payment', number_format($query->transactions[0]->tax_amount, 0, ',', '.'), [
                                    'class' => 'form-control',
                                    'disabled',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('VAT Amount'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                {{-- withHolding  tax --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div>
                                {!! Form::label('tax_wht_desc', __('Withholding Tax Description') . ':') !!}
                                {!! Form::text(
                                    'tax_wht_desc',
                                    $query->budget_type == '2'
                                        ? optional($userContact['tax_rate'])->name . ' - ' . optional($userContact['tax_rate'])->tax_object_desc ??
                                            'No-WHT'
                                        : optional(optional($query->contact)->taxRate)->name .
                                                ' -  ' .
                                                optional(optional($query->contact)->taxRate)->tax_object_desc ??
                                            'No-WHT',
                                    // optional($query->contact)->taxRate
                                    //     ? optional(optional($query->contact)->taxRate)->name .
                                    //         ' -  ' .
                                    //         optional(optional($query->contact)->taxRate)->tax_object_desc
                                    //     : 'No-WHT',
                                    [
                                        'class' => 'form-control',
                                        'disabled',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Withholding Tax Rate Description'),
                                    ],
                                ) !!}
                            </div>
                        </div>

                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('amount_tax_wht', __('Withholding Tax Rate') . ':') !!}
                                {{-- {!! Form::text('tax_wht', number_format($query->amount * $query->contact->taxRate->amount, 0, ',', '.'), [ --}}
                                {{-- {!! Form::text('tax_wht', $query->contact->taxRate ? optional($query->contact->taxRate)->amount : 0, [ --}}
                                {!! Form::text('amount_tax_wht', $query->transactions[0]['wht_percentage'] ?? 0, [
                                    'class' => 'form-control',
                                    'disabled',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Withholding Tax'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div>
                                {!! Form::label('tax_wht', __('Withholding Tax Value') . ':') !!}
                                {!! Form::text('tax_wht', number_format($query->transactions_sum_wht_tax_amount, 0, ',', '.') ?? 0, [
                                    'class' => 'form-control',
                                    'disabled',
                                    'style' => 'width: 100%;',
                                    'placeholder' => __('Withholding Tax'),
                                ]) !!}
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Budget request vendor information -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div>
                                {!! Form::label('vendor', __('tax_rate.vendor')) !!}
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
                                    // $query->contact ? $query->contact->id : null,
                                    $vendor,
                                    $query->budget_type == '2' ? $userContact['id'] ?? null : optional($query->contact)->id ?? null,
                                    ['class' => 'form-control select2 ', 'disabled', 'style' => 'width: 100%;', 'placeholder' => __('-')],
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
                                'disabled',
                                'placeholder' => __('-'),
                            ]) !!}
                        </div>
                    </div>
                    {{-- <div class="col-md-6">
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

                        <div class="form-group">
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
                        </div>
                        <div class="form-group">
                            {!! Form::label('tax_number', __('contact.tax_no')) !!}
                            {!! Form::text('tax_number', $query->contact ? $query->contact->tax_number : null, [
                                'class' => 'form-control',
                                'disabled',
                                'placeholder' => __('-'),
                            ]) !!}
                        </div>
                    </div> --}}
                </div>
            </div>
            <hr>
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

            <hr>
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
                                    <th>Tax Amount</th>
                                    <th> Total</th>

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
        <div class="modal-body tab-item-detail hidden">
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
                                    <div class="form-group">
                                        {!! Form::label('site_id', __('location')) !!}
                                        {!! Form::text('site_id', $query->businessSite->name, [
                                            'class' => 'form-control',
                                            'disabled',
                                            'placeholder' => __('-'),
                                        ]) !!}
                                    </div>
                                    <div class="form-group">
                                        {!! Form::label('unit_id', __('Units')) !!}
                                        {!! Form::text('unit_id', optional($query->businessUnit)->name, [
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
                                        {!! Form::label('invoice_no', __('Invoice No')) !!}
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
                                        ? optional($userContact['bank_details'])->tax_payer_id ?? null
                                        : optional($query->contact)->tax_number ?? null,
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
                                        ? optional($userContact['bank_details'])->account_number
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
                                    $query->budget_type == '2'
                                        ? optional($userContact['bank_details'])->bank_name
                                        : optional($query->contact)->custom_field2,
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
                                        ? optional($userContact['bank_details'])->account_holder_name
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
                                        // number_format(optional($query->contact->taxRate)->amount * $query->amount, 0, ',', '.'),
                                        number_format($query->transactions[0]['wht_tax_amount'], 0, ',', '.'),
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

        <!-- Documents -->
        <div class="modal-body tab-item-detail hidden">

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
            {{-- <button type="submit" class="btn btn-primary ladda-button" id="submitted-button"
                data-href="">@lang('messages.update')</button> --}}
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
        $(document).ready(function() {
            function numFormat(angka) {
                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                // tambahkan titik jika yang di input sudah menjadi angka ribuan
                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return rupiah;
            }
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
                        "data": "tax_amount",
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
                                // data = formatNumber(rowData.amount * rowData.quantity)
                                const total = Number(rowData.amount) + Number(rowData.tax_amount)
                                data = formatNumber(total)
                            }
                            return data;
                        }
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
                                            // return s + (a.quantity * a.amount);
                                            return s + (Number(a.tax_amount) +
                                                Number(a.amount));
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
                                    // console.log(group, i, groupIndex, total, tbodyData[i])
                                }
                                last = group;

                            } else {

                            }
                        });
                    });
                },
            });
            buildSplitTable(table)

            function buildSplitTable(table) {
                table.rows().every(function(rowIdx, tableLoop, rowLoop) {
                    var data = this.data();
                    let splitData = data['split_units'] ?? []
                    if (splitData.length > 0) {
                        console.log(this, data, rowIdx.tableLoop, rowLoop)
                        let tableSplit = `
                                    <table class="split-table">
                                        <thead>
                                            <tr>
                                                <td> Unit </td>
                                                <td> Budget COA name</td>
                                                <td> Budget COA Detail</td>
                                                <td> Quantity </td>
                                                <td> Amount </td>
                                                <td> Tax amount </td>
                                                <td> Description </td>
                                                <td> total </td>
                                            </tr>
                                        </thead>
                                        <tbody>`


                        let splitData = data['split_units'] ?? []
                        console.log('spliTData', splitData)
                        splitData.forEach(function(d) {
                            let desc = '-'
                            if (d.desc !== null) {
                                desc = d.desc
                            }
                            tableSplit = tableSplit + '<tr>'

                            tableSplit = tableSplit + '<td>' + d.unit_name ?? '-' + '</td>'
                            tableSplit = tableSplit + '<td>' + d.coa_name ?? '-' + '</td>'
                            tableSplit = tableSplit + '<td>' + d.coa_sub_name ?? '-' + '</td>'
                            tableSplit = tableSplit + '<td>' + d.quantity ?? '-' + '</td>'
                            tableSplit = tableSplit + '<td>' + formatNumber(d.amount ?? 0) + '</td>'
                            tableSplit = tableSplit + '<td>' + formatNumber(d.tax_amount ?? 0) +
                                '</td>'
                            tableSplit = tableSplit + '<td>' + desc + '</td>'
                            tableSplit = tableSplit + '<td>' + formatNumber(d.quantity * d.amount ??
                                0) + '</td>'

                            tableSplit = tableSplit + '</tr>'
                        })

                        tableSplit = tableSplit + `
                                        </tbody>
                                     </table>`
                        this.child('<dl>  ' + tableSplit + '</dl>').show()
                    }
                    // ... do something with data(), or this.node(), etc
                });
            }


            function reloadTable(dataTable) {
                table.clear();
                console.log('dataTable', dataTable);
                table.rows.add(dataTable);
                table.draw();


                buildSplitTable(table)


            }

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
                        console.log('asllll', result, key, i)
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

            function formatNumber(number, withCurrency = true) {
                if (withCurrency) {
                    return new Intl.NumberFormat("id-ID", {
                        style: "currency",
                        currency: "IDR"
                    }).format(number);
                } else {
                    return new Intl.NumberFormat("id-ID", {}).format(number);
                }

            }

            function changeTaxAmount(result) {
                const isNpwp = $('select#is_npwp').val() != 0;

                $('.split-transaction-tax-amount').each(function(i, e) {
                    const unitId = $(e).data('unit-id')
                    $(e).val(parseInt(result.data[unitId][isNpwp ? 'npwp_amount' : 'non_npwp_amount']))
                    $(e).val(numFormat($(e).val()));
                });

                $('.split-transaction-amount').each(function(i, e) {
                    const unitId = $(e).data('unit-id')
                    $(e).val(parseInt(result.data[unitId]['amount']))
                    $(e).val(numFormat($(e).val()));
                });

                $('.split-transaction-final-total').each(function(i, e) {
                    const unitId = $(e).data('unit-id')
                    $(e).val(parseInt(result.data[unitId][isNpwp ? 'final_npwp' : 'final_non_npwp']))
                    $(e).val(numFormat($(e).val()));
                });


                const amount = $('input#amount').data('amount');
                const taxAmount = (result['tax_rates']['amount'] * amount);
                const taxAmountNonNpwp = (result['tax_rates']['amount_non_npwp'] * amount);
                $('input#tax_amount_npwp').data('amount', result.data.npwp_amount).attr('data-amount', result.data
                    .npwp_amount);
                $('input#tax_amount_non_npwp').data('amount', result.data.amount_non_npwp).attr('data-amount',
                    result.data.non_npwp_amount);
                $('input#tax_amount_npwp').val(formatNumber(result.tax_rates.amount, false));
                $('input#tax_amount_non_npwp').val(formatNumber(result.data.non_npwp_amount, false));

            }

            $('.input-icheck#change_total_before_tax').each(function(index, el) {
                $(el).on('click', function(event) {
                    $('.form-control-icheck').each(function(i, el) {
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

            $('.input-icheck#change_final_total').each(function(index, el) {
                $(el).on('click', function(event) {
                    $('.form-control-icheck').each(function(i, el) {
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

            $('.input_number').each(function(i, e) {
                $(e).keyup(function() {
                    $(e).val(numFormat(this.value));
                    let normalAmount = $(e).val().replace(/[^,\d]/g, '').toString();
                    $(e).data('amount', normalAmount).attr('data-amount', normalAmount);
                    const taxRateId = $('select#tax_rate_id').val();
                    const budgetRequestId = $('select#tax_rate_id').data('budget-request-id');

                    $.ajax({
                        method: 'POST',
                        url: '/tax-rates/calculate',
                        dataType: 'json',
                        data: {
                            'tax_rate_id': taxRateId,
                            'budget_request_id': budgetRequestId,
                            'tax_amount': normalAmount
                        },
                        success: function(result) {
                            // console.log(result);
                            if (result.success == true) {
                                dataTable = updateTaxAmountOnDataTable(result.data
                                    .distributed_tax_amount, dataTable)
                                reloadTable(dataTable)

                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                });
                $(e).val(numFormat($(e).val()));

            });

            $('.split-transaction-tax-amount').each(function(i, e) {
                $(e).keyup(function() {
                    $(e).val(numFormat(this.value));
                });
                $(e).val(numFormat($(e).val()));
            });


            $('.split-transaction-amount').each(function(i, e) {
                $(e).keyup(function() {
                    $(e).val(numFormat(this.value));
                });
                $(e).val(numFormat($(e).val()));
            });

            $('.split-transaction-final-total').each(function(i, e) {
                $(e).keyup(function() {
                    $(e).val(numFormat(this.value));
                });
                $(e).val(numFormat($(e).val()));
            });

            // $(document).on('submit', 'form#new_update_calculation_budget_request', function(e) {
            //     e.preventDefault();
            //     const data = {
            //         taxBasis: Number($('#dpp_input').val()),
            //     }

            //     var ladda = Ladda.create(document.querySelector('.ladda-button'));
            //     ladda.start();
            //     $.ajax({
            //         method: 'PUT',
            //         url: $(this).attr("action"),
            //         dataType: "json",
            //         data: data,
            //         success: function(result) {
            //             ladda.stop();
            //             if (result.success == true) {
            //                 $('#status_modal').modal('hide');
            //                 if (result.msg) {
            //                     toastr.success(result.msg);
            //                 }
            //                 budget_table.ajax.reload();
            //             } else {
            //                 toastr.error(result.msg);
            //             }
            //         }
            //     });
            // });

            $(document).on('submit', 'form#update_calculation_budget_request', function(e) {
                e.preventDefault();
                let isDecimal = false;
                const isNpwp = $('select#is_npwp').val() != 0;
                const taxId = $('select#tax_rate_id').val();

                let transactionTaxRates = []
                dataTable.forEach(function(item) {
                    if (item.split_units.length) {
                        item.split_units.forEach(function(item) {
                            transactionTaxRates.push({
                                id: item.transaction_id,
                                tax_amount: item.tax_amount
                            });
                        })
                    } else {
                        transactionTaxRates.push({
                            id: item.transaction_id,
                            tax_amount: item.tax_amount
                        });
                    }
                })

                // let data = {
                //     'tax_id': taxId,
                //     'is_npwp': isNpwp ? 1 : 0,
                //     'split_bills': [],
                //     'transaction_tax_rates': transactionTaxRates,
                //     'vendor_id': $('#vendor').val(),
                // }

                const data = {
                    amount: $('#amount').data('amount'),
                    taxBasis: $('#dpp_input').val().replace(/\./g, ''),
                }


                // if (isDecimal) {
                //     toastr.error('Total cannot be decimal');
                //     $('#submitted-button').attr('disabled', false);
                //     return
                // }

                var ladda = Ladda.create(document.querySelector('.ladda-button'));
                ladda.start();
                $.ajax({
                    method: 'PUT',
                    url: $(this).attr("action"),
                    dataType: "json",
                    data: data,
                    success: function(result) {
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

            $('select#tax_rate_id, select#is_npwp').select2().change(function() {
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
                    success: function(result) {
                        if (result.success == true) {
                            changeTaxAmount(result)
                            dataTable = updateTaxAmountOnDataTable(result.data
                                .distributed_tax_amount, dataTable)
                            // console.log('malaam', result.data.distributed_tax_amount, dataTable)
                            reloadTable(dataTable)
                            // console.log(result.data.non_npwp_amount)
                            if ($('select#is_npwp').val() == 1) {

                                $('#tax_amount').val(result.data.npwp_amount);
                                $('#tax_npwp').css('display', 'block')
                                $('#tax_non_npwp').css('display', 'none')
                            } else {
                                $('#tax_value').val(result.tax_rates.amount_non_npwp);

                                $('#tax_npwp').css('display', 'none')
                                $('#tax_non_npwp').css('display', 'block')
                            }
                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
            });

            $('select#vendor').change(function() {
                $.ajax({
                    method: 'POST',
                    url: '/check-is-npwp',
                    dataType: 'json',
                    data: {
                        'contact_id': this.value
                    },
                    success: function(result) {
                        console.log(result.is_npwp);
                        $('#is_npwp').val(result.is_npwp)
                        $('#tax_number').val(result.tax_number);
                        $('#is_npwp').prop('enabled', true)

                    }
                });
            });

            function updateTaxAmountOnDataTable(data, dataTable) {
                // Create a map to store tax_amount by transaction_id from data
                let taxAmountMap = new Map();
                data.forEach(item => {
                    taxAmountMap.set(item.id, item.tax_amount);
                });

                // console.log('aduh', taxAmountMap)
                // Create a deep copy of dataTable
                let newDataTable = JSON.parse(JSON.stringify(dataTable));

                // Update tax_amount in newDataTable using the values from the map
                newDataTable.forEach(item => {
                    if (item.split_units.length) {
                        // console.log('ada split', item.split_units, item.split_units.length)
                        let totalTax = 0
                        item.split_units.forEach(splitUnit => {
                            if (taxAmountMap.has(splitUnit.transaction_id)) {
                                splitUnit.tax_amount = taxAmountMap.get(splitUnit
                                    .transaction_id);
                                totalTax += splitUnit.tax_amount
                            }
                        })
                        item.tax_amount = totalTax
                    } else {
                        if (taxAmountMap.has(item.transaction_id)) {
                            item.tax_amount = taxAmountMap.get(item.transaction_id);
                            item.final_amount = item.amount + item.tax_amount;
                        }
                    }

                });
                // console.log({
                //     newDataTable
                // });
                return newDataTable;
            }

            $(document).on('change', '#is_npwp', function() {
                if ($('select#is_npwp').val() == 1) {
                    $('#tax_npwp').css('display', 'block')
                    $('#tax_non_npwp').css('display', 'none')
                } else {
                    $('#tax_npwp').css('display', 'none')
                    $('#tax_non_npwp').css('display', 'block')
                }

            });

            $(document).on('change', '#contact_type', function() {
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
                    success: function(result) {
                        // console.log(result);
                        $('select#vendor').html(result);
                    }
                });
            }

            // getVendor()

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
