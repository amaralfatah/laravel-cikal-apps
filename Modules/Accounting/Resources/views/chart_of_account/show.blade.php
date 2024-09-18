@extends('accounting::layouts.app')
@section('title')
    {{ $chart_of_account->name }}
@endsection

@section('content')
    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::general.accounting', 1) }}
        @endslot
        @slot('subtitle')
            {{ trans_choice('accounting::lang.account', 1) }} {{ trans_choice('accounting::lang.detail', 2) }}
        @endslot
    @endcomponent
    <!-- ! Content Header (Page header) -->

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.chart_of_accounts.index'))
        <section class="content no-print">
            <div class="row">
                <div class="col-md-12" style="margin-bottom: 24px">
                    <div class="card-box">
                        <div class="card-box-header">
                            <h3 class="card-box-title" style="margin: 0; color: #000000;">{{ $chart_of_account->name }}</h3>
                        </div>
                        <div class="card-box-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-lg-6 col-xs-6">
                                            <div class="small-box bg-green">
                                                <div class="inner">
                                                    <h4>
                                                        <strong style="color: white">
                                                            <span>&nbsp;</span>
                                                            {{ format_currency($chart_of_account->opening_balance) }}
                                                        </strong>
                                                    </h4>
                                                    <p style="color: white">
                                                        {{ trans('account.opening_balance') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-xs-6">
                                            <div class="small-box bg-green">
                                                <div class="inner">
                                                    <h4>
                                                        <strong style="color: white">
                                                            <span>&nbsp;</span>
                                                            {{ format_currency($chart_of_account->current_balance) }}
                                                        </strong>
                                                    </h4>
                                                    <p style="color: white">
                                                        {{ trans('accounting::lang.current') }}
                                                        {{ trans('accounting::lang.balance') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <table class="table">
                                        {{-- <tr>
											<td>{{ trans_choice('accounting::lang.currency', 1) }}</td>
											<td>{{ $chart_of_account->currency->name }}</td>
										</tr> --}}
                                        <tr>
                                            <td>{{ trans_choice('accounting::general.gl_code', 2) }}</td>
                                            <td>{{ $chart_of_account->gl_code }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.parent', 1) }}
                                                {{ trans_choice('accounting::lang.account', 1) }}</td>
                                            <td>{{ $chart_of_account->parent->name }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.account', 1) }}
                                                {{ trans_choice('accounting::lang.type', 1) }}</td>
                                            <td>
                                                @if ($chart_of_account->account_type == 'asset')
                                                    {{ trans_choice('accounting::general.asset', 1) }}
                                                @elseif ($chart_of_account->account_type == 'expense')
                                                    {{ trans_choice('accounting::general.expense', 1) }}
                                                @elseif ($chart_of_account->account_type == 'equity')
                                                    {{ trans_choice('accounting::general.equity', 1) }}
                                                @elseif ($chart_of_account->account_type == 'liability')
                                                    {{ trans_choice('accounting::general.liability', 1) }}
                                                @elseif ($chart_of_account->account_type == 'income')
                                                    {{ trans_choice('accounting::general.income', 1) }}
                                                @elseif ($chart_of_account->account_type == 'revenue')
                                                    <span>{{ trans_choice('accounting::general.revenue', 1) }}</span>
                                                @elseif ($chart_of_account->account_type == 'other_income')
                                                    <span>{{ trans_choice('accounting::general.other_income', 1) }}</span>
                                                @elseif ($chart_of_account->account_type == 'other_expense')
                                                    <span>{{ trans_choice('accounting::general.other_expense', 1) }}</span>
                                                @elseif ($chart_of_account->account_type == 'cost_of_revenue')
                                                    <span>{{ trans_choice('accounting::general.cost_of_revenue', 1) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::general.manual_entries_allowed', 1) }}</td>
                                            <td>
                                                @if ($chart_of_account->allow_manual == 1)
                                                    {{ trans_choice('accounting::lang.yes', 1) }}
                                                @else
                                                    {{ trans_choice('accounting::lang.no', 1) }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.active', 1) }} </td>
                                            <td>
                                                @if ($chart_of_account->active == 1)
                                                    {{ trans_choice('accounting::lang.yes', 1) }}
                                                @else
                                                    {{ trans_choice('accounting::lang.no', 1) }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.note', 2) }} </td>
                                            <td>{!! $chart_of_account->notes !!}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card-box">
                        <div class="card-box-header">
                            <h3 class="card-box-title" style="margin: 0; color: #000000;">
                                {{ trans_choice('accounting::general.journal', 1) }}
                                {{ trans_choice('accounting::lang.entry', 2) }}
                            </h3>
                        </div>
                        <div class="card-box-body">
                            <table id="journal_entries_table" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ trans_choice('accounting::general.gl_code', 1) }}</th>
                                        <th style="text-align:right">
                                            {{ trans_choice('accounting::general.debit', 1) }}</th>
                                        <th style="text-align:right">
                                            {{ trans_choice('accounting::general.credit', 1) }}</th>
                                        <th style="text-align:right">
                                            {{ trans_choice('accounting::general.balance', 1) }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        //group the results
                                        $total_debit = 0;
                                        $total_credit = 0;
                                    @endphp
                                    @foreach ($chart_of_account->journal_entries as $key)
                                        @php
                                            //group the results
                                            $total_debit = $total_debit + $key->debit;
                                            $total_credit = $total_credit + $key->credit;
                                        @endphp
                                        <tr>
                                            <td>{{ $chart_of_account->gl_code }}</td>
                                            <td style="text-align:right">
                                                {{ format_currency($key->debit) }}
                                            </td>
                                            <td style="text-align:right">
                                                {{ format_currency($key->credit) }}
                                            </td>
                                            <td style="text-align:right">
                                                {{ format_currency($total_credit - $total_debit) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td><b>{{ trans_choice('accounting::lang.total', 1) }}</b></td>
                                        <td style="text-align:right">
                                            <b>{{ format_currency($total_debit) }}</b>
                                        </td>
                                        <td style="text-align:right">
                                            <b>{{ format_currency($total_credit) }}</b>
                                        </td>
                                        <td style="text-align:right">
                                            <b>{{ format_currency($total_credit - $total_debit) }}</b>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection

@section('javascript')
    <script>
        $('#journal_entries_table').DataTable({
            'ordering': false,
        });
    </script>
@endsection
