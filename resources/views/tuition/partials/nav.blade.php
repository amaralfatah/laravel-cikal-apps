<section class="no-print">

    <div class="container-fluid">

        <!-- Mobile view -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a href="{{ action([\App\Http\Controllers\Tuition\TuitionController::class, 'index']) }}"
               style="color: #1d1d1f; text-transform: capitalize;font-size: 25px"><i></i>
                {{ __('lang_v1.tuition_dashboard') }}</a>
        </div>

        <!-- Menu list -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">

                <li @if (request()->segment(1) == 'enrollment' && request()->segment(2) == 'requests') class="active" @endif>
                    <a href="{{ action([\App\Http\Controllers\Tuition\TuitionController::class, 'index']) }}">{{ __('Dashboard') }}</a>
                </li>

            </ul>

            <ul class="nav navbar-nav">

                <li @if (request()->segment(1) == 'import') class="active" @endif><a
                            href="{{ action([\App\Http\Controllers\Tuition\ImportController::class, 'index']) }}">{{ __('Import') }}</a>
                </li>

            </ul>

            <ul class="nav navbar-nav">

                <li @if (request()->segment(1) == 'other-payments') class="active" @endif><a
                            href="{{ route('tuition.other-payments') }}">{{ __('lang_v1.other_payments') }}</a>
                </li>

            </ul>

        </div>
    </div>
</section>

<style>
    .container-fluid .nav > li > a {
        float: left;
        padding-left: 20px;
        /* padding: 10px 50px; */
        padding-bottom: 10px;
        position: relative;
        /* margin-left: -100px; */

    }

    div .container-fluid .nav > li > a {
        padding-left: 0px;
        margin-left: 20px;
        margin-top: 10px;
    }

    @media (min-width: 768px) {
        .container-fluid > .navbar-collapse, .container-fluid > .navbar-header, .container > .navbar-collapse, .container > .navbar-header {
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
