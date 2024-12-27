<section class="no-print">
    <nav class="header-wrapper">
        <nav class="navbar ">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>

                <div class="collapse navbar-collapse" id="navbar-collapse">
                    <ul class="nav navbar-nav">
                        @if (auth()->user()->can('accounting.dashboard'))
                            <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'dashboard') class="active text-center" @endif>
                                <a href="{{ url('accounting/dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                        @endif

                        <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'chart_of_account') class="active" @endif>
                            <a href="{{ url('accounting/chart_of_account') }}">@lang('accounting::lang.view_charts_of_accounts')</a>
                        </li>

                        <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'sub-coa') class="active" @endif>
                            <a href="{{ url('accounting/sub-coa/show-all/0') }}">@lang('COA Sub')</a>
                        </li>

                        <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'journal_entry') class="active" @endif>
                            <a href="{{ action([\Modules\Accounting\Http\Controllers\JournalEntryController::class, 'index']) }}">@lang('accounting::lang.journal_of_entries')</a>
                        </li>

                        <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'transfers') class="active" @endif>
                            <a href="{{ url('accounting/transfers') }}">{{ trans_choice('accounting::lang.transfer', 2) }}</a>
                        </li>

                        <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'transactions') class="active" @endif>
                            <a href="{{ url('accounting/transactions/sales?type=invoice') }}">@lang('accounting::lang.transactions')</a>
                        </li>

                        <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'reconcile') class="active" @endif>
                            <a href="{{ url('accounting/reconcile') }}">@lang('accounting::lang.reconcile')</a>
                        </li>

                        @if (auth()->user()->can('brand.view') || auth()->user()->can('accounting.view'))
                            <li @if (request()->segment(1) == 'report') class="active" @endif>
                                <a href="{{ url('report/accounting') }}">@lang('accounting::lang.reports')</a>
                            </li>
                        @endif

                        <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'settings') class="active" @endif>
                            <a href="{{ url('accounting/settings') }}">@lang('accounting::lang.settings')</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </nav>
</section>

<style>
    .navbar {
        margin-bottom: 0;
        border-radius: 0;
    }

    .navbar-brand {
        font-size: 18px;
        font-weight: bold;
    }

    .navbar-nav > li > a {
        padding: 10px 15px;
    }

    .navbar-toggle {
        margin-top: 8px;
        margin-bottom: 8px;
    }

    @media (max-width: 768px) {
        .navbar-nav {
            text-align: center;
        }

        .navbar-nav > li {
            float: none;
            display: inline-block;
            width: 100%;
        }
    }

    @media (min-width: 768px) {
        .navbar-collapse {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-nav > li {
            display: inline-block;
            float: none;
        }
    }
</style>
