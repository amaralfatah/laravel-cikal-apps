@extends('accounting::layouts.app')
@section('title')
    {{ trans_choice('accounting::lang.view', 1) }} {{ trans_choice('accounting::lang.transaction', 1) }}
@endsection

@section('content')

    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::general.accounting', 1) }}
        @endslot
        @slot('subtitle')
            {{ trans_choice('accounting::lang.view', 1) }} {{ trans_choice('accounting::lang.transaction', 1) }}
        @endslot
    @endcomponent
    @include('accounting::layouts.nav')


    <!-- Main content -->
    <section class="content no-print" id="vue-app">
        @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.journal_entries.create'))
            <div class="row">

                @component('accounting::components.box')
                    @slot('title')
                        {{ trans_choice('accounting::lang.transaction', 1) }} # {{ $data->first()->transaction_number }}
                    @endslot

                    @slot('header')
                        <div class="box-tools">
                            @if ($data->first()->reversed == 0 && $data->first()->reversible == 1)
                                @can('accounting.journal_entries.reverse')
                                    <a href="{{ url('accounting/journal-entry/' . $data->first()->transaction_number . '/reverse') }}"
                                        class="btn btn-danger confirm">
                                        <i class="fa fa-undo"></i> {{ trans_choice('accounting::general.reverse', 1) }}
                                    </a>
                                @endcan
                            @else
                                <span class="text-danger">
                                    {{ trans_choice('accounting::lang.transaction', 1) }}
                                    {{ trans_choice('accounting::general.reversed', 1) }}
                                </span>
                            @endif
                        </div>
                    @endslot

                    @slot('body')
                        <section class="content">
                            <div class="card">
                                <div class="card-header with-border">

                                    <div class="card-tools">

                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table">
                                        <tr>
                                            <td>{{ trans_choice('business.business_entities', 1) }}</td>
                                            <td> :
                                                @if (!empty($data->first()->business_location))
                                                    {{ $data->first()->business_location->name }}
                                                @endif
                                            </td>
                                            <td>{{ trans_choice('accounting::lang.transaction', 1) }}
                                                {{ trans_choice('accounting::lang.date', 1) }}
                                            </td>
                                            <td> :
                                                {{ $data->first()->date }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('business.business_locations', 1) }}</td>
                                            <td> :
                                                @if (!empty($data->first()->entities))
                                                    {{ $data->first()->entities->name }}
                                                @endif
                                            </td>
                                            <td>{{ __('Ref No') }}</td>
                                            <td> :
                                                {{ $data->first()->transactions->ref_no ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('business.business_units', 1) }}</td>
                                            <td> :
                                                @if (!empty($data->first()->units))
                                                    {{ $data->first()->units->name }}
                                                @endif
                                            </td>
                                            <td>{{ trans_choice('accounting::lang.created_on', 1) }}</td>
                                            <td> :
                                                {{ $data->first()->created_at }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.created_by', 1) }}</td>
                                            <td> :
                                                @if (!empty($data->first()->created_by))
                                                    {{ $data->first()->created_by->first_name }}
                                                    {{ $data->first()->created_by->last_name }}
                                                @else
                                                    {{ trans_choice('accounting::lang.system', 1) }}
                                                @endif
                                            </td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </table>
                                    <table class="table table-bordered table-striped" id="data-table">
                                        <thead>
                                            <tr>
                                                <th> {{ trans_choice('accounting::lang.type', 1) }}</th>
                                                <th> {{ trans_choice('accounting::lang.gl_code', 1) }}</th>
                                                <th> {{ trans_choice('accounting::lang.account', 1) }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th> {{ trans_choice('accounting::general.debit', 1) }}</th>
                                                <th> {{ trans_choice('accounting::general.credit', 1) }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $key)
                                                <tr>
                                                    <td>
                                                        @if (!empty($key->chart_of_account))
                                                            @if ($key->chart_of_account->account_type == 'asset')
                                                                <span>{{ trans_choice('accounting::general.asset', 1) }}</span>
                                                            @elseif ($key->chart_of_account->account_type == 'expense')
                                                                <span>{{ trans_choice('accounting::general.expense', 1) }}</span>
                                                            @elseif ($key->chart_of_account->account_type == 'equity')
                                                                <span>{{ trans_choice('accounting::general.equity', 1) }}</span>
                                                            @elseif ($key->chart_of_account->account_type == 'liability')
                                                                <span>{{ trans_choice('accounting::general.liability', 1) }}</span>
                                                            @elseif ($key->chart_of_account->account_type == 'income')
                                                                <span>{{ trans_choice('accounting::general.income', 1) }}</span>
                                                            @elseif ($key->chart_of_account->account_type == 'revenue')
                                                                <span>{{ trans_choice('Revenue', 1) }}</span>
                                                            @elseif ($key->chart_of_account->account_type == 'cost_of_revenue')
                                                                <span>{{ trans_choice('Cost of Revenue', 1) }}</span>
                                                            @elseif ($key->chart_of_account->account_type == 'other_incomes')
                                                                <span>{{ trans_choice('Other Income', 1) }}</span>
                                                            @elseif ($key->chart_of_account->account_type == 'other_expense')
                                                                <span>{{ trans_choice('Other Expenses', 1) }}</span>
                                                            @endif
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{-- {{ $key->chart_of_account->gl_code }} --}}
                                                        {{ $key->chart_of_account->accounting_code }}
                                                    </td>
                                                    <td>
                                                        @if (!empty($key->chart_of_account))
                                                            {{ $key->chart_of_account->name }}
                                                        @endif
                                                    </td>

                                                    <td>
                                                        {{ $key->notes }}
                                                    </td>
                                                    <td>
                                                        @if (!empty($key->debit))
                                                            <span class='text-red'>{{ number_format($key->debit, 2) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (!empty($key->credit))
                                                            {{ number_format($key->credit, 2) }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>

                                </div>
                                <!-- /.box-body -->
                            </div>
                        </section>
                    @endslot
                @endcomponent

            </div>
        @endif
    </section>

@stop
@section('javascript')
    <script>
        $(document).ready(function() {
            $('#data-table').DataTable();
        });
    </script>
@endsection

@section('css')
    <style>
        .btn {
            padding: 15px 10px !important;
            margin: 5px;
            font-size: 10px;
        }
    </style>
@endsection
