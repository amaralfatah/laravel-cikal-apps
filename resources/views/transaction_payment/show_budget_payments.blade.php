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
