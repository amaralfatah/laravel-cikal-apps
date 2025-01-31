@php
    $user = auth()->user();
    dd($user->getAllPermissions()->pluck('name'));
@endphp

<nav class="navbar navbar-in-content">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a href="{{ url('accounting/dashboard') }}">{{ __('accounting') }}</a>
        </div>

        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            @can('accounting.dashboard')
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/dashboard')) class="active" @endif>
                        <a href="{{ url('accounting/dashboard') }}">{{ __('Dashboard') }}</a>
                    </li>
                </ul>
            @endcan

            @can('accounting.chart_of_accounts.index')
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/chart_of_account')) class="active" @endif>
                        <a href="{{ url('accounting/chart_of_account') }}">@lang('accounting::lang.view_charts_of_accounts')</a>
                    </li>
                </ul>
            @endcan

            @can('accounting.view')
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/sub-coa')) class="active" @endif>
                        <a href="{{ url('accounting/sub-coa/show-all/0') }}">@lang('COA Sub')</a>
                    </li>
                </ul>
            @endcan

            @can('accounting.journal_entries.index')
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/journal-entry')) class="active" @endif>
                        <a href="{{ action([\Modules\Accounting\Http\Controllers\JournalEntryController::class, 'index']) }}">@lang('accounting::lang.journal_of_entries')</a>
                    </li>
                </ul>
            @endcan

            @can('accounting.transfers.index')
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/transfers')) class="active" @endif>
                        <a href="{{ url('accounting/transfers') }}">{{ trans_choice('accounting::lang.transfer', 2) }}</a>
                    </li>
                </ul>
            @endcan

            @can('accounting.transaction.expense')
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/transactions')) class="active" @endif>
                        <a href="{{ url('accounting/transactions/sales?type=invoice') }}">@lang('accounting::lang.transactions')</a>
                    </li>
                </ul>
            @endcan

            @can('accounting.view')
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/reconcile')) class="active" @endif>
                        <a href="{{ url('accounting/reconcile') }}">@lang('accounting::lang.reconcile')</a>
                    </li>
                </ul>

                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/debit-note')) class="active" @endif>
                        <a href="{{ url('accounting/debit-note') }}">@lang('accounting::lang.debit_note')</a>
                    </li>
                </ul>
            @endcan

            @canany(['accounting.reports.balance_sheet', 'accounting.reports.trial_balance', 'accounting.reports.income_statement', 'accounting.reports.ledger'])
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'report')) class="active" @endif>
                        <a href="{{ url('report/accounting') }}">@lang('accounting::lang.reports')</a>
                    </li>
                </ul>
            @endcanany

            @can('accounting.view')
                <ul class="nav navbar-nav">
                    <li @if (str_starts_with(request()->path(), 'accounting/settings')) class="active" @endif>
                        <a href="{{ url('accounting/settings') }}">@lang('accounting::lang.settings')</a>
                    </li>
                </ul>
            @endcan
        </div>
    </div>
</nav>