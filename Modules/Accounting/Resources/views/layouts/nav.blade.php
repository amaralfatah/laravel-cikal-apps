<section class="no-print">
    <div class="container-fluid">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a href="{{ url('accounting/dashboard') }}"
               style="color: #1d1d1f; text-transform: capitalize;font-size: 25px"><i></i>
                {{ __('accounting') }}</a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
                @if (auth()->user()->can('accounting.dashboard'))
                    <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'dashboard') class="active" @endif>
                        <a href="{{ url('accounting/dashboard') }}">{{ __('Dashboard') }}</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'chart_of_account') class="active" @endif>
                    <a href="{{ url('accounting/chart_of_account') }}">@lang('accounting::lang.view_charts_of_accounts')</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'sub-coa') class="active" @endif>
                    <a href="{{ url('accounting/sub-coa/show-all/0') }}">@lang('COA Sub')</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'journal_entry') class="active" @endif>
                    <a href="{{ action([\Modules\Accounting\Http\Controllers\JournalEntryController::class, 'index']) }}">@lang('accounting::lang.journal_of_entries')</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'transfers') class="active" @endif>
                    <a href="{{ url('accounting/transfers') }}">{{ trans_choice('accounting::lang.transfer', 2) }}</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'transactions') class="active" @endif>
                    <a href="{{ url('accounting/transactions/sales?type=invoice') }}">@lang('accounting::lang.transactions')</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'reconcile') class="active" @endif>
                    <a href="{{ url('accounting/reconcile') }}">@lang('accounting::lang.reconcile')</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('brand.view') || auth()->user()->can('accounting.view'))
                    <li @if (request()->segment(1) == 'report') class="active" @endif>
                        <a href="{{ url('report/accounting') }}">@lang('accounting::lang.reports')</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'accounting' && request()->segment(2) == 'settings') class="active" @endif>
                    <a href="{{ url('accounting/settings') }}">@lang('accounting::lang.settings')</a>
                </li>
            </ul>

        </div><!-- /.navbar-collapse -->
    </div><!-- /.container-fluid -->
</section>

<style>
    .container-fluid .nav > li > a {
        float: left;
        padding-left: 20px;
        padding-bottom: 10px;
        position: relative;
    }

    div .container-fluid .nav > li > a {
        padding-left: 0px;
        margin-left: 20px;
        margin-top: 10px;
    }

    @media (min-width: 768px) {
        .container-fluid > .navbar-collapse,
        .container-fluid > .navbar-header,
        .container > .navbar-collapse,
        .container > .navbar-header {
            margin-right: 0;
            padding-top: 20px;
            margin-left: -29px;
            display: contents;
        }
    }

    .container-fluid {
        padding-right: 15px;
        padding-left: 15px;
        margin-right: auto;
        margin-left: auto;
        margin-top: 0px;
        margin-bottom: -22px;
    }

    .box,
    .info-box {
        margin-top: 20px;
        margin-bottom: 20px;
        border: 1px solid #eee !important;
        border-radius: 18px;
    }
</style>