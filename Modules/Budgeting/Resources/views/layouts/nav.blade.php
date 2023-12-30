<section class="no-print">
    {{-- <nav class="navbar navbar-default bg-white m-4"> --}}
    {{-- <nav class="navbar"> --}}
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
               style="color: black;font-size: 25px"><i></i>
                {{ __('e-Budgeting') }}</a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.view'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == null) class="active" @endif><a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@index') }}">Dashboard</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.create'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == 'requests') class="active" @endif><a
                            href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@owner') }}">{{ __('Budget Requests') }}</a>
                    </li>
                @endif
            </ul>

            <ul class="nav navbar-nav">
                @if (auth()->user()->can('budgeting.create_budget_plan'))
                    <li @if (request()->segment(1) == 'budget' && request()->segment(2) == 'plans') class="active" @endif><a
                                href="{{ action('\Modules\Budgeting\Http\Controllers\BudgetingController@plan') }}">{{ __('Create Budget') }}</a>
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
</section>

<style>
    @media (min-width: 768px)

    .navbar-nav > li > a {
        padding-top: 15px;
        padding-bottom: 15px;
        text-transform: capitalize;
        font-size: 18px;
        color: #888;
        font-weight: bold;
        margin-left: 5px !important;
    }

    .container-fluid .nav > li > a {
        float: left;
        padding-left: 12px; /* Adjust the padding value */
        padding-right: 12px; /* Adjust the padding value */
        padding-bottom: 10px;
        position: relative;
    }


    .container-fluid {
        padding-right: 15px;
        padding-left: 15px;

    }

    .navbar-nav > li > a {
        padding-top: 15px;
        padding-bottom: 15px;
        transition: background-color 0.3s ease, color 0.3s ease; /* Smooth transition */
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
