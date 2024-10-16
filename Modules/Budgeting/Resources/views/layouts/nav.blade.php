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
            <a href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@index') }}"
                style="color: #1d1d1f; text-transform: capitalize;font-size: 25px"><i></i>
                {{ __('e-Budgeting') }}</a>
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
    </div><!-- /.container-fluid -->
    </nav>
</section>

<style>
    .container-fluid .nav>li>a {
        float: left;
        padding-left: 20px;
        /* padding: 10px 50px; */
        padding-bottom: 10px;
        position: relative;
        /* margin-left: -100px; */

    }

    div .container-fluid .nav>li>a {
        padding-left: 0px;
        margin-left: 20px;
        margin-top: 10px;
    }

    @media (min-width:768px) {

        .container-fluid>.navbar-collapse,
        .container-fluid>.navbar-header,
        .container>.navbar-collapse,
        .container>.navbar-header {
            margin-right: 0;
            padding-top: 20px;
            /* padding: 10px 20px; */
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
        border: 1px solid #eee;
        !important;
        border-radius: 18px
    }
</style>
<script>
    /*$(document).ready(function(){
	var path = window.location.href;
	var breadcrumb = path.split('/');
	var breadcrumb_last_item = breadcrumb[breadcrumb.length-1];

	var anchor = $(".nav li a[href$='"+breadcrumb_last_item+"']");

	anchor.parent().addClass("active");
});*/
</script>
