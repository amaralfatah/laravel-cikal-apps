@extends('layouts.app')

@section('title')
    {{ $chart_of_account->name }}
@endsection

@section('content')
    <!-- Content Header (Page header) -->
{{--    @component('accounting::components.section_header')--}}
{{--        @slot('title')--}}
{{--            {{ trans_choice('accounting::general.accounting', 1) }}--}}
{{--        @endslot--}}
{{--        @slot('subtitle')--}}
{{--            {{ trans_choice('accounting::lang.account', 1) }} {{ trans_choice('accounting::lang.detail', 2) }}--}}
{{--        @endslot--}}
{{--    @endcomponent--}}
    <!-- ! Content Header (Page header) -->

    <!-- Page Navigation -->
    @include('accounting::layouts.nav')
    <!-- ! Page Navigation -->

    @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.chart_of_accounts.index'))
        <section class="content no-print" style="margin-top: 24px;">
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
                                        <tr>
                                            <td>{{ trans_choice('accounting::general.accounting_code', 1) }}</td>
                                            <td>{{ $chart_of_account->accounting_code ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::general.gl_code', 1) }}</td>
                                            <td>{{ $chart_of_account->gl_code ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.group', 1) }}</td>
                                            <td>
                                                {{ $chart_of_account->group ?? '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.account_type', 1) }}</td>
                                            <td>
                                                {{ $chart_of_account->account_type_label ?? '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.account_subtype', 1) }}</td>
                                            <td>{{ $chart_of_account->accountSubtype ? $chart_of_account->accountSubtype->name_with_accounting_code : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.account_detail_type', 1) }}</td>
                                            <td>{{ $chart_of_account->accountDetailType ? $chart_of_account->accountDetailType->name_with_accounting_code : '-' }}
                                            </td>
                                        </tr>
                                        {{-- <tr>
											<td>{{ trans_choice('accounting::lang.currency', 1) }}</td>
											<td>{{ $chart_of_account->currency->name }}</td>
										</tr> --}}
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
                                            <td>{!! $chart_of_account->notes ?? '-' !!}</td>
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
                            <table id="journal_entries_table" class="table table-bordered table-hover" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>{{ trans_choice('accounting::general.account_code', 1) }}</th>
                                        <th class="text-right">
                                            {{ trans_choice('accounting::general.debit', 1) }}</th>
                                        <th class="text-right">
                                            {{ trans_choice('accounting::general.credit', 1) }}</th>
                                        <th class="text-right">
                                            {{ trans_choice('accounting::general.balance', 1) }}</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <td><b>{{ trans_choice('accounting::lang.total', 1) }}</b></td>
                                        <td class="text-right">
                                            <b>{{ format_currency($total_journal_entries_debit) }}</b>
                                        </td>
                                        <td class="text-right">
                                            <b>{{ format_currency($total_journal_entries_credit) }}</b>
                                        </td>
                                        <td class="text-right">
                                            <b>{{ format_currency($total_journal_entries_credit - $total_journal_entries_debit) }}</b>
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
        function initJournalEntriesDataTable() {
            const coaId = "{{ $chart_of_account->id }}";
            const journalEntriesTable = $(`#journal_entries_table`).DataTable({
                width: '100%',
                processing: true,
                serverSide: true,
                paging: true,
                autoWidth: false,
                scrollX: true,
                pageLength: 10,
                order: [
                    [1, 'asc']
                ],
                ajax: {
                    url: ('/accounting/chart_of_account/:id/journal-entries-table').replace(':id', coaId),
                    method: 'GET',
                },
                columns: [{
                        data: 'accounting_code',
                        name: 'accounting_code'
                    },
                    {
                        data: 'debit',
                        name: 'debit',
                        defaultContent: '-',
                        className: 'text-right',
                    },
                    {
                        data: 'credit',
                        name: 'credit',
                        defaultContent: '-',
                        className: 'text-right',
                    },
                    {
                        data: 'balance',
                        name: 'balance',
                        className: 'text-right',
                        defaultContent: '-'
                    },
                ],
            });
        }

        $(function() {
            initJournalEntriesDataTable();
        });
    </script>
@endsection
