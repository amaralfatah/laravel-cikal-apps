<nav class="navbar navbar-in-content">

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
            <a href="{{route('tuition.index')}}">{{ __('lang_v1.tuition_dashboard') }}</a>
        </div>

        <!-- Menu list -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'enrollment' && request()->segment(2) == 'requests') class="active" @endif>
                    <a href="{{route('tuition.index')}}">{{ __('Dashboard') }}</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'other-payments') class="active" @endif>
                    <a href="{{ route('tuition.other-payments') }}">{{ __('lang_v1.other_payments') }}</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'import') class="active" @endif>
                    <a href="{{ route('tuition.import') }}">{{ __('Import') }}</a>
                </li>
            </ul>

            <ul class="nav navbar-nav">
                <li @if (request()->segment(1) == 'settings') class="active" @endif>
                    <a href="{{ route('tuition.settings') }}">Setting</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
