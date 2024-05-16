@extends('accounting::layouts.transactions_layout')
@section('tab-title')
    {{ trans_choice('accounting::general.expense', 2) }}
@endsection

@section('modal-content')
    @include('accounting::transactions.partials.map_transactions_modal', [
        'map_type' => 'debit',
        'mapping_for' => 'expense',
    ])
@endsection

@section('tab-content')
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Filters -->
                @component('components.filters', ['title' => __('report.filters')])
                    <div class="row">
                        @if (auth()->user()->can('accounting.transaction.expense'))
                            <div class="col-md-4">
                                <!-- Business Location Filter -->
                                <div class="form-group">
                                    {!! Form::mylabel('location_id', __('purchase.business_location') . ':') !!}
                                    {!! Form::select('location_id', $business_locations, null, [
                                        'placeholder' => __('purchase.business_location'),
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                    ]) !!}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Business Site Filter -->
                                <div class="form-group">
                                    {!! Form::mylabel('business_sites_id', __('Business Site') . ':') !!}
                                    {!! Form::select('business_sites_id', $businessSites, null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Business Site'),
                                    ]) !!}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Business Unit Filter -->
                                <div class="form-group">
                                    {!! Form::mylabel('business_units_id', __('Business Unit') . ':') !!}
                                    {!! Form::select('business_units_id', $businessUnits, null, [
                                        'class' => 'form-control select2',
                                        'style' => 'width: 100%;',
                                        'placeholder' => __('Business Unit'),
                                    ]) !!}
                                </div>
                            </div>
                        @endif

                        @if (auth()->user()->can('all_expense.access'))
                            <div class="col-md-3">
                                <!-- Expense For Filter -->
                                <div class="form-group">
                                    {!! Form::mylabel('expense_for', __('expense.expense_for') . ':') !!}
                                    {!! Form::select('expense_for', $users, null, [
                                        'placeholder' => __('expense.expense_category'),
                                        'class' => 'form-control select2',
                                        'style' => 'width:100%',
                                    ]) !!}
                                </div>
                            </div>
                        @endif

                        <div class="col-md-3">
                            <!-- Expense Category Filter -->
                            <div class="form-group">
                                {!! Form::mylabel('expense_category_id', __('expense.expense_category') . ':') !!}
                                {!! Form::select('expense_category_id', $categories, null, [
                                    'placeholder' => __('expense.expense_category'),
                                    'class' => 'form-control select2',
                                    'style' => 'width:100%',
                                    'id' => 'expense_category_id',
                                ]) !!}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <!-- Expense Date Range Filter -->
                            <div class="form-group">
                                {!! Form::mylabel('expense_date_range', __('report.date_range') . ':') !!}
                                {!! Form::text('date_range', null, [
                                    'placeholder' => __('lang_v1.select_a_date_range'),
                                    'class' => 'form-control',
                                    'id' => 'expense_date_range',
                                    'readonly',
                                ]) !!}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <!-- Expense Payment Status Filter -->
                            <div class="form-group">
                                {!! Form::mylabel('expense_payment_status', __('purchase.payment_status') . ':') !!}
                                {!! Form::select(
                                    'expense_payment_status',
                                    ['paid' => __('lang_v1.paid'), 'due' => __('lang_v1.due'), 'partial' => __('lang_v1.partial')],
                                    null,
                                    ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('purchase.payment_status')],
                                ) !!}
                            </div>
                        </div>
                    </div>
                @endcomponent
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                @component('components.widget', ['class' => 'box-primary', 'title' => ''])
                    <div class="table-responsive" id="sales">
                        <table class="table table-bordered table-striped" id="expense_transactions_table">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all-row"
                                               data-table-id="expense_transactions_table" ty></th>
                                    <th>Status</th>
                                    <th>@lang('accounting::general.mapping')</th>
                                    <th>{{ trans_choice('accounting::general.chart_of_account', 1) }}</th>
                                    <th>@lang('messages.date')</th>
                                    <th>@lang('purchase.ref_no')</th>
                                    <th>@lang('lang_v1.recur_details')</th>
                                    <th>@lang('expense.expense_category')</th>
                                    <th>@lang('business.business_entities')</th>
                                    <th>@lang('business.business_locations')</th>
                                    <th>@lang('business.business_units')</th>
                                    <th>@lang('sale.payment_status')</th>
                                    <th class="d-none">@lang('product.tax')</th>
                                    <th>@lang('sale.total_amount')</th>
                                    <th>@lang('purchase.payment_due')
                                    <th>@lang('expense.expense_for')</th>
                                    <th>@lang('contact.contact')</th>
                                    <th>@lang('expense.expense_note')</th>
                                    <th>@lang('lang_v1.added_by')</th>
                                </tr>
                            </thead>
                            <tfoot>
                            <tr>
                                <td>
                                    <div style="display: flex; width: 100%;">
                                        @can('accounting.checked_coa')
                                            {!! Form::open(['url' => action([\Modules\Accounting\Http\Controllers\AccountingTransactionController::class, 'massCheckedCoa']), 'method' => 'post', 'id' => 'mass_update_form' ]) !!}
                                            {!! Form::hidden('selected_rows', null, ['id' => 'selected_rows']); !!}
                                            {!! Form::submit(__('Check'), array('class' => 'btn btn-xs btn-danger', 'id' => 'checked-selected')) !!}
                                            {!! Form::close() !!}
                                        @endcan

                                        @can('accounting.approved_coa')
                                            {!! Form::open(['url' => action([\Modules\Accounting\Http\Controllers\AccountingTransactionController::class, 'massCheckedApproved']), 'method' => 'post', 'id' => 'mass_approved_form' ]) !!}
                                            {!! Form::hidden('selected_rows', null, ['id' => 'selected_rows']); !!}
                                            {!! Form::submit(__('Approve'), array('class' => 'btn btn-xs btn-primary', 'id' => 'approve-selected')) !!}
                                            {!! Form::close() !!}
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                @endcomponent
            </div>
        </div>

    </section>
    <!-- /.content -->
    <!-- /.content -->
    <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

    <div class="modal fade edit_payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
@endsection

@section('tab-javascript')
    {{-- For the mapping_modal --}}
    <script src="{{ Module::asset('accounting:js/accounting_transactions.js') }}"></script>
    {{-- For Datatable --}}
    <script src="{{ Module::asset('accounting:js/expense_transactions.js') . '?v=' . rand(1, 9) }}"></script>
    <script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {

            // process here

            $(document).on('click', '#checked-selected', function(e) {
                e.preventDefault();
                var selected_rows = getSelectedRows();

                if (selected_rows.length > 0) {
                    $('input#selected_rows').val(selected_rows);
                    swal({
                        title: 'Check COA',
                        text: 'Apakah anda sudah yakin ?',
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((willDelete) => {
                        if (willDelete) {
                            $('form#mass_update_form').submit();
                        }
                    });
                } else {
                    $('input#selected_rows').val('');
                    swal('@lang('lang_v1.no_row_selected')');
                }
            });

            $(document).on('click', '#approve-selected', function(e) {
                e.preventDefault();
                var selected_rows = getSelectedRows();

                if (selected_rows.length > 0) {
                    $('input#selected_rows').val(selected_rows);
                    swal({
                        title: 'Approve COA',
                        text: 'Apakah anda sudah yakin ?',
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((willDelete) => {
                        if (willDelete) {
                            $('form#mass_approved_form').submit();
                        }
                    });
                } else {
                    $('input#selected_rows').val('');
                    swal('@lang('lang_v1.no_row_selected')');
                }
            });


            $(document).on('change', '#location_id', function() {
                console.log('clicked business_entities')

                getSites();
            });

            $(document).on('change', '#business_sites_id', function() {
                getUnits();
            });
        });

        function getSites() {
            var data = {
                entities_id: $("#location_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    console.log(result);
                    $('select#business_sites_id').html(result);
                },
                error: function(error) {
                    console.error('Error fetching sites:', error);
                }
            });
        }



        function getUnits() {
            var data = {
                sites_id: $("#business_sites_id").val()
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#business_units_id').html(result);
                }
            });
        }
    </script>
@endsection
