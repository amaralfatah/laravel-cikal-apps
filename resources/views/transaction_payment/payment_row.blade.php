<div class="modal-dialog" role="document" style="width: 50%; margin: 0 auto">
    <div class="modal-content">
        {!! Form::open([
            'url' => action([\App\Http\Controllers\TransactionPaymentController::class, 'store']),
            'method' => 'post',
            'id' => 'transaction_payment_add_form',
            'files' => true,
        ]) !!}

        {!! Form::hidden('transaction_id', $transaction->id) !!}
        @if (!empty($transaction->location))
            {!! Form::hidden('default_payment_accounts', $transaction->location->default_payment_accounts, [
                'id' => 'default_payment_accounts',
            ]) !!}
        @endif
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang('purchase.add_payment')</h4>
        </div>

        <div class="modal-body" style="max-height: 600px; overflow-y: auto">
            <div class="row">
                @if (!empty($transaction->contact))
                    <div class="col-md-4">
                        <div class="well">
                            <strong>
                                @if (in_array($transaction->type, ['purchase', 'purchase_return']))
                                    @lang('purchase.supplier')
                                @elseif(in_array($transaction->type, ['sell', 'sell_return']))
                                    @lang('contact.customer')
                                @elseif(in_array($transaction->type, ['expense']))
                                    {{ __('tax_rate.vendor') }}
                            </strong>:
                            @endif
                            <br>{{ $transaction->contact->full_name_with_business }}<br>
                            {{--  <strong>@lang('business.business'): </strong>{{ $transaction->contact->supplier_business_name }} --}}
                        </div>
                    </div>
                @endif
                <div class="col-md-4">
                    <div class="well">
                        @if (in_array($transaction->type, ['sell', 'sell_return']))
                            <strong>@lang('sale.invoice_no'): </strong>{{ $transaction->invoice_no }}
                        @else
                            <strong>@lang('purchase.ref_no'): </strong>{{ $transaction->ref_no }}
                        @endif
                        @if (!empty($transaction->location))
                            <br>
                            <strong>@lang('purchase.location'): </strong>{{ $transaction->location->name }}
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="well">
                        <strong>@lang('sale.total_amount'): </strong><span class="display_currency"
                                                                           data-currency_symbol="true">{{ $transaction->final_total }}</span><br>
                        <strong>@lang('purchase.payment_note'): </strong>
                        @if (!empty($transaction->additional_notes))
                            {{ $transaction->additional_notes }}
                        @else
                            --
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    @if (!empty($transaction->contact))
                        <strong>@lang('lang_v1.advance_balance'):</strong> <span class="display_currency"
                                                                                 data-currency_symbol="true">{{ $transaction->contact->balance }}</span>

                        {!! Form::hidden('advance_balance', $transaction->contact->balance, [
                            'id' => 'advance_balance',
                            'data-error-msg' => __('lang_v1.required_advance_balance_not_available'),
                        ]) !!}
                    @endif
                </div>
            </div>
            <div class="row mt-10">
                <div class="col-md-6">
                    @if (!empty($transaction->contact))
                        <div class="well">
                            <strong>Bank Detail 1 </strong><br>
                            <span>Account : {{ $transaction->contact->custom_field1 }}</span> <br>
                            <span>Name : {{ $transaction->contact->custom_field2 }} </span> <br>
                            <span>Holder Name : {{ $transaction->contact->custom_field3 }}</span> <br>
                            <span>Address : {{ $transaction->contact->custom_field4 }}</span> <br>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    @if (!empty($transaction->contact))
                        <div class="well">
                            <strong>Bank Detail 2 </strong><br>
                            <span>Account : {{ $transaction->contact->custom_field5 }}</span> <br>
                            <span>Name : {{ $transaction->contact->custom_field6 }} </span> <br>
                            <span>Holder Name : {{ $transaction->contact->custom_field7 }}</span> <br>
                            <span>Address : {{ $transaction->contact->custom_field8 }}</span> <br>
                        </div>
                    @endif
                </div>
            </div>
            <div class="row payment_row">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('method', __('purchase.payment_method') . ':*') !!}

                        {!! Form::select('method', $payment_types, $payment_line->method, [
                            'class' => 'form-control select2 payment_types_dropdown',
                            'required',
                            'style' => 'width:100%;',
                        ]) !!}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('paid_on', __('lang_v1.paid_on') . ':*') !!}

                        {!! Form::text('paid_on', @format_datetime($payment_line->paid_on), [
                            'class' => 'form-control',
                            'readonly',
                            'required',
                        ]) !!}
                    </div>
                </div>
                {{-- <input type="text" name="" id="" value="{{ $payment_line }}"> --}}
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('amount', __('sale.amount') . ':*') !!}
                        {!! Form::text('amount', @num_format($payment_line->amount), [
                            'class' => 'form-control input_number payment_amount',
                            'required',
                            'placeholder' => 'Amount',
                            'data-rule-max-value' => @num_format($payment_line->amount),
                            'data-msg-max-value' => __('lang_v1.max_amount_to_be_paid_is', ['amount' => $amount_formated]),
                        ]) !!}
                    </div>
                </div>

                @php
                    $pos_settings = !empty(session()->get('business.pos_settings'))
                        ? json_decode(session()->get('business.pos_settings'), true)
                        : [];
                    $enable_cash_denomination_for_payment_methods = !empty(
                        $pos_settings['enable_cash_denomination_for_payment_methods']
                    )
                        ? $pos_settings['enable_cash_denomination_for_payment_methods']
                        : [];
                @endphp

                @if (
                    !empty($pos_settings['enable_cash_denomination_on']) &&
                        $pos_settings['enable_cash_denomination_on'] == 'all_screens')
                    <input type="hidden" class="enable_cash_denomination_for_payment_methods"
                           value="{{ json_encode($pos_settings['enable_cash_denomination_for_payment_methods']) }}">
                    <div class="clearfix"></div>
                    <div class="col-md-12 cash_denomination_div @if (!in_array($payment_line->method, $enable_cash_denomination_for_payment_methods)) hide @endif">
                        <hr>
                        <strong>@lang('lang_v1.cash_denominations')</strong>
                        @if (!empty($pos_settings['cash_denominations']))
                            <table class="table table-slim">
                                <thead>
                                <tr>
                                    <th width="20%" class="text-right">@lang('lang_v1.denomination')</th>
                                    <th width="20%">&nbsp;</th>
                                    <th width="20%" class="text-center">@lang('lang_v1.count')</th>
                                    <th width="20%">&nbsp;</th>
                                    <th width="20%" class="text-left">@lang('sale.subtotal')</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach (explode(',', $pos_settings['cash_denominations']) as $dnm)
                                    <tr>
                                        <td class="text-right">{{ $dnm }}</td>
                                        <td class="text-center">X</td>
                                        <td>{!! Form::number("denominations[$dnm]", null, [
                                        'class' => 'form-control cash_denomination input-sm',
                                        'min' => 0,
                                        'data-denomination' => $dnm,
                                        'style' => 'width: 100px; margin:auto;',
                                    ]) !!}</td>
                                        <td class="text-center">=</td>
                                        <td class="text-left">
                                            <span class="denomination_subtotal">0</span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th colspan="4" class="text-center">@lang('sale.total')</th>
                                    <td>
                                        <span class="denomination_total">0</span>
                                        <input type="hidden" class="denomination_total_amount" value="0">
                                        <input type="hidden" class="is_strict"
                                               value="{{ $pos_settings['cash_denomination_strict_check'] ?? '' }}">
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                            <p class="cash_denomination_error error hide">@lang('lang_v1.cash_denomination_error')</p>
                        @else
                            <p class="help-block">@lang('lang_v1.denomination_add_help_text')</p>
                        @endif
                    </div>
                    <div class="clearfix"></div>
                @endif
                @if (!empty($accounts))
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('account_id', __('lang_v1.payment_account') . ':') !!}
                            <div class="fa-w-14 fs-16">
                                {!! Form::select('account_id', $accounts, !empty($payment_line->account_id) ? $payment_line->account_id : '', [
                                    'class' => 'form-control select2',
                                    'id' => 'account_id',
                                    'style' => 'width:100%;',
                                    'placeholder' => __('Bank Accounts'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                @endif
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('document', __('purchase.attach_document') . ':') !!}
                        {!! Form::file('document', [
                            'accept' => implode(',', array_keys(config('constants.document_upload_mimes_types'))),
                        ]) !!}
                        <p class="help-block">
                            @includeIf('components.document_help_text')</p>
                    </div>
                </div>
                @if (!empty($coa))
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('coa', 'Chart Of Accounts' . ':') !!}
                            <div class="fa-w-14 fs-16">
                                {!! Form::select('coa', [], '', [
                                    'class' => 'form-control select2',
                                    'style' => 'width: 100%',
                                    'placeholder' => __('Charts Of Accounts'),
                                ]) !!}
                            </div>
                        </div>
                    </div>
                @endif

                @if (!empty($transaction->contact))
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('vendor_bank', 'Vendor Bank:') !!}
                            <div class="fa-w-14 fs-16">
                                <select name="vendor_bank" id="vendor_bank" class="form-control select2" style="width:100%;">
                                    <option value="">{{ __('Select Bank Account') }}</option>

                                    @if (!empty($transaction->contact->custom_field1))
                                        <optgroup label="Bank Account 1">
                                            <option value="bank1_{{ $transaction->contact->custom_field1 }}"
                                                    data-account="{{ $transaction->contact->custom_field1 }}"
                                                    data-name="{{ $transaction->contact->custom_field2 }}"
                                                    data-holder="{{ $transaction->contact->custom_field3 }}"
                                                    data-address="{{ $transaction->contact->custom_field4 }}">
                                                Account: {{ $transaction->contact->custom_field1 }} - {{ $transaction->contact->custom_field2 }}
                                            </option>
                                        </optgroup>
                                    @endif

                                    @if (!empty($transaction->contact->custom_field5))
                                        <optgroup label="Bank Account 2">
                                            <option value="bank2_{{ $transaction->contact->custom_field5 }}"
                                                    data-account="{{ $transaction->contact->custom_field5 }}"
                                                    data-name="{{ $transaction->contact->custom_field6 }}"
                                                    data-holder="{{ $transaction->contact->custom_field7 }}"
                                                    data-address="{{ $transaction->contact->custom_field8 }}">
                                                Account: {{ $transaction->contact->custom_field5 }} - {{ $transaction->contact->custom_field6 }}
                                            </option>
                                        </optgroup>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <!-- Bank Details Display Section -->
                        <div id="selected_bank_details" class="well" style="display: none;">
                            <strong>Selected Bank Details</strong><br>
                            <span id="selected_account">Account: </span><br>
                            <span id="selected_name">Name: </span><br>
                            <span id="selected_holder">Holder Name: </span><br>
                            <span id="selected_address">Address: </span><br>
                        </div>
                    </div>


                @endif

                <div class="clearfix"></div>
                @include('transaction_payment.payment_type_details')
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('note', __('lang_v1.payment_note') . ':') !!}
                        {!! Form::textarea('note', $payment_line->note, ['class' => 'form-control', 'rows' => 3]) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary submit_add_payment">@lang('messages.save')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
    <script>
        // Bank aliases dalam format yang lebih ringkas
        const BANK_ALIASES = {
            bca: 'bank central asia',
            bni: 'bank negara indonesia',
            bri: 'bank rakyat indonesia',
            btn: 'bank tabungan negara',
            mandiri: 'bank mandiri',
            cimb: 'bank cimb niaga',
            bsi: 'bank syariah indonesia',
            btpn: 'bank tabungan pensiunan nasional',
            ocbc: 'overseas chinese banking corporation',
            dbs: 'development bank of singapore',
            danamon: 'bank danamon',
            permata: 'bank permata',
            mega: 'bank mega',
            maybank: 'malayan banking berhad',
            uob: 'united overseas bank',
            panin: 'bank panin',
            bii: 'bank internasional indonesia',
            muamalat: 'bank muamalat indonesia',
            bjb: 'bank jabar banten',
            hsbc: 'hongkong and shanghai banking corporation'
        };

        // Inisialisasi dan event handling
        $(document).ready(() => {
            $('#account_id, #coa, #method').select2();
            $('#account_id').on('change', updateCoaOptions);
        });

        function updateCoaOptions() {
            const selectedAccount = $('#account_id').find('option:selected').text().toLowerCase().trim();
            const $coa = $('#coa');

            // Reset COA dropdown
            $coa.empty().prop('disabled', true)
                .append(new Option('Select Chart of Account', '', true, true));

            try {
                const coaOptions = JSON.parse('{!! json_encode($coa) !!}');
                const bankInfo = findBankInfo(selectedAccount);

                if (bankInfo) {
                    populateCoaOptions($coa, coaOptions, bankInfo);
                }

                $coa.prop('disabled', $coa.find('option').length <= 1);
            } catch (error) {
                console.error('Error processing COA options:', error);
            }
        }

        function findBankInfo(accountName) {
            // Cari match di BANK_ALIASES
            const bankMatch = Object.entries(BANK_ALIASES)
                .find(([short, full]) => accountName.includes(short) || accountName.includes(full));

            if (bankMatch) {
                return { shortName: bankMatch[0], fullName: bankMatch[1] };
            }

            // Fallback untuk bank yang tidak terdaftar
            const bankWords = accountName.match(/bank\s+([^\s]+)/i);
            return bankWords ? {
                shortName: bankWords[1].toLowerCase(),
                fullName: `bank ${bankWords[1].toLowerCase()}`
            } : null;
        }

        function populateCoaOptions($coa, coaOptions, bankInfo) {
            Object.entries(coaOptions)
                .filter(([_, value]) => {
                    const coaName = value.toLowerCase();
                    return coaName.includes('bank') && (
                        coaName.includes(bankInfo.shortName) ||
                        coaName.includes(bankInfo.fullName) ||
                        (BANK_ALIASES[bankInfo.shortName] && coaName.includes(BANK_ALIASES[bankInfo.shortName]))
                    );
                })
                .forEach(([key, value]) => $coa.append(new Option(value, key)));
        }

        $(document).on('submit', 'form#transaction_payment_add_form', function(e) {
            e.preventDefault();
            var form = $(this);
            var data = form.serialize();

            const accountId = $('#account_id').val();
            if (!accountId) {
                toastr.error('bank account number cannot be  empty');
            }

            const coa = $('#coa').val();
            if (!coa) {
                toastr.error('coa cannot be empty');
            }

            if (!accountId || !coa) {
                return false;
            }
            // $.ajax({
            //     method: 'POST',
            //     url: $(this).attr('action'),
            //     dataType: 'json',
            //     data: data,
            //     beforeSend: function(xhr) {
            //         __disable_submit_button(form.find('button[type="submit"]'));
            //     },
            //     success: function(result) {
            //         if (result.success == true) {
            //             $('div.brands_modal').modal('hide');
            //             toastr.success(result.msg);
            //             brands_table.ajax.reload();
            //         } else {
            //             toastr.error(result.msg);
            //         }
            //     },
            // });
        });
    </script>
</div><!-- /.modal-dialog -->
