@extends('accounting::layouts.app')
@section('title')
    {{ trans_choice('accounting::report.accounts_payable_ageing_detail', 1) }}
@endsection

@section('css')
    @include('accounting::report.partials.report_css')
@endsection

@section('content')

    @include('accounting::layouts.nav')
    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::general.accounting', 1) }} {{ trans_choice('accounting::lang.report', 2) }}
        @endslot
        @slot('subtitle')
            {{ trans_choice('accounting::report.accounts_payable_ageing_detail', 1) }}
        @endslot
    @endcomponent

    <!-- Main content -->
    <section class="content no-print" id="vue-app">
        <div class="row">

            @component('accounting::components.box')
                @slot('title')
                    {{ trans_choice('accounting::report.accounts_payable_ageing_detail', 1) }}
                    @if (!empty($start_date))
                        {{ trans('accounting::lang.for_period') }}: <b>{{ readable_date($start_date) }}
                            {{ trans('accounting::lang.to') }}
                            {{ readable_date($end_date) }}</b>
                    @endif
                @endslot
                @slot('header')
                    <div class="box-tools">
                        @component('accounting::components.download_action_button', [
                            'url' => 'report/accounting/accounts_payable_ageing_detail',
                            'filters' => 'start_date=' . $start_date . '&end_date=' . $end_date . '&location_id=' . $location_id,
                            ])
                        @endcomponent
                    </div>
                @endslot

                @slot('body')
                    <section class="row">
                        <form method="get" action="{{ Request::url() }}">
                            <div class="row">
                                @if(empty($only) || in_array('apad_list_filter_location_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('apad_list_filter_location_id', __('Business Entities') . ':') !!}
                                            {!! Form::select('apad_list_filter_location_id', $business_locations, $location_id, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('lang_v1.all')
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if(empty($only) || in_array('apad_list_filter_site_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('apad_list_filter_site_id', __('Business Sites') . ':') !!}
                                            {!! Form::select('apad_list_filter_site_id', $businessSites, $business_sites_id, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('lang_v1.all')
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                @if(empty($only) || in_array('apad_list_filter_unit_id', $only))
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            {!! Form::label('apad_list_filter_unit_id', __('Business Units') . ':') !!}
                                            {!! Form::select('apad_list_filter_unit_id', $businessUnits, $business_units_id, [
                                                'class' => 'form-control select2',
                                                'style' => 'width:100%',
                                                'placeholder' => __('lang_v1.all')
                                            ]) !!}
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label"
                                               for="start_date">{{ trans_choice('accounting::lang.start_date', 1) }}</label>
                                        <input type="text" value="{{ $start_date }}"
                                               class="form-control datepicker @error('start_date') is-invalid @enderror"
                                               name="start_date" id="start_date" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label"
                                               for="end_date">{{ trans_choice('accounting::lang.end_date', 1) }}</label>
                                        <input type="text" value="{{ $end_date }}"
                                               class="form-control datepicker @error('end_date') is-invalid @enderror"
                                               name="end_date" id="end_date" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="btn-group float-right">
                                    <button type="submit" class="btn bg-olive btn-flat">
                                        {{ trans_choice('accounting::lang.submit', 1) }}
                                    </button>
                                    <a href="{{ Request::url() }}"
                                       class="btn btn-danger btn-flat pull-right">
                                        {{ trans_choice('accounting::lang.clear', 1) }}!
                                    </a>
                                </div>
                            </div>
                        </form>
                    </section>
                @endslot
            @endcomponent

            @component('accounting::components.box')

                @slot('body')
                    <!-- Main content -->
                    <section class="content no-print">

                        <h3 class="text-center"
                            style="margin-bottom: 24px;">{{ trans_choice('accounting::report.accounts_payable_ageing_detail', 1) }}</h3>
                        @component('accounting::components.tree_view_table', ['table_responsive' => true])
                            <thead>
                            <tr>
                                <th>{{ trans_choice('accounting::lang.account', 1) }}</th>
                                <th>
                                    {{ trans_choice('accounting::lang.account', 1) }}
                                    {{ trans_choice('accounting::general.detail_type', 1) }}
                                </th>
                                <th>{{ trans_choice('accounting::lang.date', 1) }}</th>
                                <th>{{ trans_choice('accounting::lang.transaction', 1) }} {{ trans_choice('accounting::lang.type', 1) }}</th>
                                <th>{{ trans_choice('accounting::general.reference', 1) }} {{ trans_choice('accounting::lang.no', 1) }}</th>
                                <th style="text-align:right">{{ trans_choice('accounting::lang.amount', 1) }}</th>
                            </tr>
                            </thead>

                            <tbody>
                            @php
                                $row_counter = 1;
                                $grand_total = 0;
                            @endphp

                            @foreach ($days_passed_options as $days_passed => $days_passed_label)
                                @php
                                    $parent1_index = $row_counter;
                                    $days_data = $data->where('days_passed', $days_passed);
                                    $days_total = $days_data->sum('amount_due');
                                    $grand_total += $days_total;
                                @endphp

                                <tr class="treegrid-{{ $row_counter }}">
                                    <td>{{ ucfirst($days_passed_label) }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align:right">{{ number_format($days_total, 2) }}</td>
                                </tr>

                                @php
                                    $row_counter++;
                                    $filtered_account_subtypes = $days_data->groupBy('account_subtype_id');
                                @endphp

                                @foreach ($filtered_account_subtypes as $account_subtype_id => $subtype_transactions)
                                    @php
                                        $parent2_index = $row_counter;
                                        $subtype_name = $subtype_transactions->first()->account_subtype;
                                        $subtype_total = $subtype_transactions->sum('amount_due');
                                    @endphp

                                    <tr class="treegrid-{{ $row_counter }} treegrid-parent-{{ $parent1_index }}">
                                        <td>{{ ucfirst($subtype_name) }}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td style="text-align:right">{{ number_format($subtype_total, 2) }}</td>
                                    </tr>

                                    @php
                                        $row_counter++;
                                    @endphp

                                    @foreach ($subtype_transactions as $transaction)
                                        <tr class="treegrid-{{ $row_counter }} treegrid-parent-{{ $parent2_index }}">
                                            <td style="min-width: 200px">{{ $transaction->chart_of_account }}</td>
                                            <td>{{ $transaction->account_detail_type }}</td>
                                            <td>{{ readable_date($transaction->transaction_date) }}</td>
                                            <td>{{ $transaction->transaction_type }}</td>
                                            <td>{{ $transaction->ref_no }}</td>
                                            <td style="text-align:right">{{ number_format($transaction->amount_due, 2) }}</td>
                                        </tr>
                                        @php
                                            $row_counter++;
                                        @endphp
                                    @endforeach
                                @endforeach

                                <tr class="font-weight-bold bg-subtotal">
                                    <td>{{ trans('accounting::lang.total_for') }} {{ $days_passed_label }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align:right">{{ number_format($days_total, 2) }}</td>
                                </tr>
                            @endforeach

                            <tr class="font-weight-bold bg-grand-total">
                                <td>{{ trans_choice('accounting::lang.total', 1) }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="text-align:right">{{ number_format($grand_total, 2) }}</td>
                            </tr>
                            </tbody>
                        @endcomponent

                    </section>
                @endslot
            @endcomponent

        </div>
    </section>
@stop

@section('javascript')
    @include('accounting::report.partials.report_js')
    <script>
        $(document).on('change', '#apad_list_filter_location_id', function() {
            getSites();
        });

        $(document).on('change', '#apad_list_filter_site_id', function() {
            getUnits();
            getUnits('_checkbox');
        });

        function getSites() {
            var data = {
                entities_id: $('#apad_list_filter_location_id').val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-entities/get-entities',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#apad_list_filter_site_id').html(result);
                },
            });
        }

        function getUnits(formType = null) {
            var data = {
                sites_id: $('#apad_list_filter_site_id').val(),
                entities_id: $('#apad_list_filter_location_id').val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-units',
                dataType: 'html',
                data: data,
                success: function(result) {
                    $('select#apad_list_filter_unit_id').html(result);
                },
            });
        }
    </script>
@endsection
