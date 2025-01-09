<nav class="navbar navbar-in-content">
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
            <a href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@index') }}">
                {{ __('e-Budgeting') }}
            </a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.view_dashboard'))
                    <li @if (request()->segment(1) == 'budget' && (empty(request()->segment(2)) || request()->segment(2) == 'dashboard')) class="active" @endif><a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@index') }}">{{ __('Dashboard') }}</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.create'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == 'requests') class="active" @endif><a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@owner') }}">{{ __('List Budget Requests') }}</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.create'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == 'create-budget-request') class="active" @endif>
                        <a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@createBudgetRequest') }}">{{ __('Create Budget Request') }}</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.view_budget_plan'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == 'listBudgetPlan') class="active" @endif><a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@listBudgetPlan') }}">{{ __('List Budget Plans') }}</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.view_budget_plan'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == 'plans') class="active" @endif><a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@plan') }}">{{ __('Create Budget Plan') }}</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.data_verification'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == 'dataVerification') class="active" @endif>
                        <a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@dataVerification') }}">{{ __('Data Verification') }}
                        </a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.settings'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == 'settings') class="active" @endif><a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingSettingsController@index') }}">{{ __('Settings') }}</a>
                    </li>
                @endif
            </ul>

        </div><!-- /.navbar-collapse -->
    </div>
</nav>