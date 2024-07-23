<div class="modal-dialog" role="document" style="width: 50%; margin: 0 auto">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title no-print">
                @lang('Select payment')
                (
                @lang('purchase.ref_no'): #{{ $budgetRequest->budget_no }}
                )
            </h4>
            <h4 class="modal-title visible-print-block">
                {{--                @if (in_array($transaction->type, ['purchase', 'expense', 'purchase_return', 'payroll'])) --}}
                {{--                    @lang('purchase.ref_no'): {{ $transaction->ref_no }} --}}
                {{--                @elseif($transaction->type == 'sell') --}}
                {{--                    @lang('sale.invoice_no'): {{ $transaction->invoice_no }} --}}
                {{--                @endif --}}
            </h4>
        </div>


        {{--        <div class="modal-body"> --}}
        {{--            @if (in_array($transaction->type, ['purchase', 'purchase_return'])) --}}
        {{--                <div class="row invoice-info"> --}}
        {{--                    <div class="col-sm-4 invoice-col"> --}}
        {{--                        @include('transaction_payment.transaction_supplier_details') --}}
        {{--                    </div> --}}
        {{--                    <div class="col-md-4 invoice-col"> --}}
        {{--                        @include('transaction_payment.payment_business_details') --}}
        {{--                    </div> --}}

        {{--                    <div class="col-sm-4 invoice-col"> --}}
        {{--                        <b>@lang('purchase.ref_no'):</b> #{{ $transaction->ref_no }}<br/> --}}
        {{--                        <b>@lang('messages.date'):</b> {{ @format_date($transaction->transaction_date) }}<br/> --}}
        {{--                        <b>@lang('purchase.purchase_status'):</b> {{ __('lang_v1.' . $transaction->status) }}<br> --}}
        {{--                        <b>@lang('purchase.payment_status'):</b> {{ __('lang_v1.' . $transaction->payment_status) }}<br> --}}
        {{--                    </div> --}}
        {{--                </div> --}}
        {{--            @elseif(in_array($transaction->type, ['expense', 'expense_refund'])) --}}
        {{--                <div class="row invoice-info"> --}}
        {{--                    @if (!empty($transaction->contact)) --}}
        {{--                        <div class="col-sm-4 invoice-col"> --}}
        {{--                            @lang('expense.expense_for'): --}}
        {{--                            <address> --}}
        {{--                                <strong>{{ $transaction->contact->supplier_business_name }}</strong> --}}
        {{--                                {{ $transaction->contact->name }} --}}
        {{--                                {!! $transaction->contact->contact_address !!} --}}
        {{--                                @if (!empty($transaction->contact->tax_number)) --}}
        {{--                                    <br>@lang('contact.tax_no'): {{$transaction->contact->tax_number}} --}}
        {{--                                @endif --}}
        {{--                                @if (!empty($transaction->contact->mobile)) --}}
        {{--                                    <br>@lang('contact.mobile'): {{$transaction->contact->mobile}} --}}
        {{--                                @endif --}}
        {{--                                @if (!empty($transaction->contact->email)) --}}
        {{--                                    <br>@lang('business.email'): {{$transaction->contact->email}} --}}
        {{--                                @endif --}}
        {{--                            </address> --}}
        {{--                        </div> --}}
        {{--                    @endif --}}
        {{--                    <div class="col-md-4 invoice-col"> --}}
        {{--                        @include('transaction_payment.payment_business_details') --}}
        {{--                    </div> --}}

        {{--                    <div class="col-sm-4 invoice-col"> --}}
        {{--                        <b>@lang('purchase.ref_no'):</b> #{{ $transaction->ref_no }}<br/> --}}
        {{--                        <b>@lang('messages.date'):</b> {{ @format_date($transaction->transaction_date) }}<br/> --}}
        {{--                        <b>@lang('purchase.payment_status'):</b> {{ __('lang_v1.' . $transaction->payment_status) }}<br> --}}
        {{--                    </div> --}}
        {{--                </div> --}}
        {{--            @elseif($transaction->type == 'payroll') --}}
        {{--                <div class="row invoice-info"> --}}
        {{--                    <div class="col-sm-4 invoice-col"> --}}
        {{--                        @lang('essentials::lang.payroll_for'): --}}
        {{--                        <address> --}}
        {{--                            <strong>{{ $transaction->transaction_for->user_full_name }}</strong> --}}
        {{--                            @if (!empty($transaction->transaction_for->address)) --}}
        {{--                                <br>{{$transaction->transaction_for->address}} --}}
        {{--                            @endif --}}
        {{--                            @if (!empty($transaction->transaction_for->contact_number)) --}}
        {{--                                <br>@lang('contact.mobile'): {{$transaction->transaction_for->contact_number}} --}}
        {{--                            @endif --}}
        {{--                            @if (!empty($transaction->transaction_for->email)) --}}
        {{--                                <br>@lang('business.email'): {{$transaction->transaction_for->email}} --}}
        {{--                            @endif --}}
        {{--                        </address> --}}
        {{--                    </div> --}}
        {{--                    <div class="col-md-4 invoice-col"> --}}
        {{--                        @include('transaction_payment.payment_business_details') --}}
        {{--                    </div> --}}
        {{--                    <div class="col-sm-4 invoice-col"> --}}
        {{--                        <b>@lang('purchase.ref_no'):</b> #{{ $transaction->ref_no }}<br/> --}}
        {{--                        @php --}}
        {{--                            $transaction_date = \Carbon::parse($transaction->transaction_date); --}}
        {{--                        @endphp --}}
        {{--                        <b>@lang( 'essentials::lang.month_year' ):</b> {{ $transaction_date->format('F') }} {{ $transaction_date->format('Y') }}<br/> --}}
        {{--                        <b>@lang('purchase.payment_status'):</b> {{ __('lang_v1.' . $transaction->payment_status) }}<br> --}}
        {{--                    </div> --}}
        {{--                </div> --}}
        {{--            @else --}}
        {{--                <div class="row invoice-info"> --}}
        {{--                    <div class="col-sm-4 invoice-col"> --}}
        {{--                        @lang('contact.customer'): --}}
        {{--                        <address> --}}
        {{--                            <strong>{{ $transaction->contact->name }}</strong> --}}

        {{--                            {!! $transaction->contact->contact_address !!} --}}
        {{--                            @if (!empty($transaction->contact->tax_number)) --}}
        {{--                                <br>@lang('contact.tax_no'): {{$transaction->contact->tax_number}} --}}
        {{--                            @endif --}}
        {{--                            @if (!empty($transaction->contact->mobile)) --}}
        {{--                                <br>@lang('contact.mobile'): {{$transaction->contact->mobile}} --}}
        {{--                            @endif --}}
        {{--                            @if (!empty($transaction->contact->email)) --}}
        {{--                                <br>@lang('business.email'): {{$transaction->contact->email}} --}}
        {{--                            @endif --}}
        {{--                        </address> --}}
        {{--                    </div> --}}
        {{--                    <div class="col-md-4 invoice-col"> --}}
        {{--                        @include('transaction_payment.payment_business_details') --}}
        {{--                    </div> --}}
        {{--                    <div class="col-sm-4 invoice-col"> --}}
        {{--                        <b>@lang('sale.invoice_no'):</b> #{{ $transaction->invoice_no }}<br/> --}}
        {{--                        <b>@lang('messages.date'):</b> {{ @format_date($transaction->transaction_date) }}<br/> --}}
        {{--                        <b>@lang('purchase.payment_status'):</b> {{ __('lang_v1.' . $transaction->payment_status) }}<br> --}}
        {{--                    </div> --}}
        {{--                </div> --}}
        {{--            @endif --}}

        {{--            @can('send_notification') --}}
        {{--                @if ($transaction->type == 'purchase') --}}
        {{--                    <div class="row no-print"> --}}
        {{--                        <div class="col-md-12 text-right"> --}}
        {{--                            <button type="button" class="btn btn-info btn-modal btn-xs" --}}
        {{--                            data-href="{{action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $transaction->id,'template_for' => 'payment_paid'])}}" data-container=".view_modal"><i class="fa fa-envelope"></i> @lang('lang_v1.payment_paid_notification')</button> --}}
        {{--                        </div> --}}
        {{--                    </div> --}}
        {{--                    <br> --}}
        {{--                @endif --}}
        {{--                @if ($transaction->type == 'sell') --}}
        {{--                    <div class="row no-print"> --}}
        {{--                        <div class="col-md-12 text-right"> --}}
        {{--                            <button type="button" class="btn btn-info btn-modal btn-xs" --}}
        {{--                            data-href="{{action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $transaction->id,'template_for' => 'payment_received'])}}" data-container=".view_modal"><i class="fa fa-envelope"></i> @lang('lang_v1.payment_received_notification')</button> --}}
        {{--                          --}}
        {{--                            @if ($transaction->payment_status != 'paid') --}}
        {{--                                &nbsp; --}}
        {{--                                <button type="button" class="btn btn-warning btn-modal btn-xs" data-href="{{action([\App\Http\Controllers\NotificationController::class, 'getTemplate'], ['transaction_id' => $transaction->id,'template_for' => 'payment_reminder'])}}" data-container=".view_modal"><i class="fa fa-envelope"></i> @lang('lang_v1.send_payment_reminder')</button> --}}
        {{--                            @endif --}}
        {{--                        </div> --}}
        {{--                    </div> --}}
        {{--                    <br> --}}
        {{--                @endif --}}
        {{--            @endcan --}}
        <!-- Table -->

        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th>@lang('messages.date')</th>
                            <th>Business Unit</th>
                            <th>Department</th>
                            <th>Amount</th>
                            <th>Payment status</th>
                            <th>Action</th>
                        </tr>

                        @forelse ($budgetRequest->transactions??[] as $transaction)
                            <tr>
                                <td>{{ @format_datetime($budgetRequest->created_at) }}</td>
                                <td>{{ optional($transaction->businessUnit)->name ?? 'Multiple Units' }}</td>
                                <td>{{ $budgetRequest->category->name }}</td>
                                <td><span class="display_currency"
                                        data-currency_symbol="true">{{ @num_format($transaction->final_total) }}</span>
                                </td>
                                <td>{{ $transaction->payment_status }}</td>
                                <td>
                                    <a href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$transaction->id]) }}"
                                        class="btn btn-primary btn-xs pull-right view_payment_modal no-print"><i
                                            class="fa fa-plus" aria-hidden="true"></i> Payment </a>
                                </td>
                            </tr>
                        @empty
                            <tr class="text-center">
                                <td colspan="6">@lang('purchase.no_records_found')</td>
                            </tr>
                        @endforelse
                    </table>
                </div>
            </div>
            {{-- <div class="col-md-6">
                <div class="form-group">
                    {!! Form::label('coa', __('Coa') . ':') !!}
                    <div>
                        {!! Form::select('coa', $coa, '', [
                            'class' => 'form-control select2',
                            'style' => 'width: 100%;',
                            'placeholder' => __('Charts Of Accounts'),
                        ]) !!}
                    </div>
                </div>
            </div> --}}

        </div>
    </div>

    {{-- <script src="{{ asset('js/functions.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/common.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/app.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/help-tour.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/documents_and_note.js?v=' . $asset_v) }}"></script> --}}


    {{--        <div class="modal-footer"> --}}
    {{--            <button type="button" class="btn btn-primary no-print" --}}
    {{--              aria-label="Print" --}}
    {{--                onclick="$(this).closest('div.modal').printThis();"> --}}
    {{--                <i class="fa fa-print"></i> @lang( 'messages.print' ) --}}
    {{--            </button> --}}
    {{--            <button type="button" class="btn btn-default no-print" data-dismiss="modal">@lang( 'messages.close' )</button> --}}
    {{--        </div> --}}
</div><!-- /.modal-content -->
<!-- /.modal-dialog -->
