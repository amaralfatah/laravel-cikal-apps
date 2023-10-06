@inject('request', 'Illuminate\Http\Request')

@if($request->segment(1) == 'pos' && ($request->segment(2) == 'create' || $request->segment(3) == 'edit'
 || $request->segment(2) == 'payment'))
@php
    $pos_layout = true;
@endphp
@else
@php
    $pos_layout = false;
@endphp
@endif

@php
    $whitelist = ['127.0.0.1', '::1'];
@endphp


<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{in_array(session()->get('user.language', config('app.locale')), config('constants.langs_rtl')) ? 'rtl' : 'ltr'}}">
    <head>
	    <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        @include('layouts.qlok.partials.css.qlok_css')
        @include('layouts.qlok.partials.css.qlok_css_app')
        <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title') - {{ Session::get('business.name') }}</title>
        @yield('css')
    </head>
    <body id="body">
    <script type="text/javascript">
        if (localStorage.getItem('qlok_sidebar_collapse') === 'true') {
            var body = document.getElementsByTagName('body')[0];
            body.className += 'enlarge-menu';
        }
    </script>
    @include('layouts/qlok/partials/leftbar_menu')
    @include('layouts.qlok.partials.topbar_menu')
    <div class="page-wrapper">
        <div id="app">
            @yield('vue')
        </div>
        <input type="hidden" id="__code" value="{{session('currency')['code']}}">
        <input type="hidden" id="__symbol" value="{{session('currency')['symbol']}}">
        <input type="hidden" id="__thousand" value="{{session('currency')['thousand_separator']}}">
        <input type="hidden" id="__decimal" value="{{session('currency')['decimal_separator']}}">
        <input type="hidden" id="__symbol_placement" value="{{session('business.currency_symbol_placement')}}">
        <input type="hidden" id="__precision" value="{{session('business.currency_precision', 2)}}">
        <input type="hidden" id="__quantity_precision" value="{{session('business.quantity_precision', 2)}}">
        <!-- End of currency related field-->
        @can('view_export_buttons')
            <input type="hidden" id="view_export_buttons">
        @endcan
        @if(isMobile())
            <input type="hidden" id="__is_mobile">
        @endif
        @if (session('status'))
            <input type="hidden" id="status_span" data-status="{{ session('status.success') }}" data-msg="{{ session('status.msg') }}">
        @endif

        @yield('content')

        @if(config('constants.iraqi_selling_price_adjustment'))
            <input type="hidden" id="iraqi_selling_price_adjustment">
        @endif

        <!-- This will be printed -->
        <section class="invoice print_section" id="receipt_section">
        </section>
    </div>
       <audio id="success-audio">
              <source src="{{ asset('/audio/success.ogg?v=' . $asset_v) }}" type="audio/ogg">
              <source src="{{ asset('/audio/success.mp3?v=' . $asset_v) }}" type="audio/mpeg">
            </audio>
            <audio id="error-audio">
              <source src="{{ asset('/audio/error.ogg?v=' . $asset_v) }}" type="audio/ogg">
              <source src="{{ asset('/audio/error.mp3?v=' . $asset_v) }}" type="audio/mpeg">
            </audio>
            <audio id="warning-audio">
              <source src="{{ asset('/audio/warning.ogg?v=' . $asset_v) }}" type="audio/ogg">
              <source src="{{ asset('/audio/warning.mp3?v=' . $asset_v) }}" type="audio/mpeg">
            </audio>
     <!-- Javascript  -->
    <!-- vendor js -->
        @if(!empty($__additional_html))
            {!! $__additional_html !!}
        @endif

    @include('layouts.partials.javascripts')

        <div class="modal fade view_modal" tabindex="-1" role="dialog"
        aria-labelledby="gridSystemModalLabel"></div>

        @if(!empty($__additional_views) && is_array($__additional_views))
            @foreach($__additional_views as $additional_view)
                @includeIf($additional_view)
            @endforeach
        @endif
    </body>
    <!--end body-->
</html>