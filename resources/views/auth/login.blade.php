<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
    <meta charset="utf-8" />
    <title>{{ __('Masuk') }} - {{ config('app.name', 'POS') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">
     <!-- App css -->
     <link href=" {{ asset('qlok/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
     <link href=" {{ asset('qlok/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
     <link href=" {{ asset('qlok/css/app.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body id="body" class="auth-page" style="background-image: url({{ asset('qlok/images/p-1.png') }}); background-size: cover; background-position: center center;">
   <!-- Log In page -->
    <div class="container-md">
        <div class="row vh-100 d-flex justify-content-center">
            <div class="col-12 align-self-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 mx-auto">
                            <div class="card">
                                <div class="card-body p-0 auth-header-box">
                                    <div class="text-center p-3">
                                        <a href="/" class="logo logo-admin">
                                            <img src="{{ asset('images/logo.png') }}" height="50" alt="logo" class="auth-logo">
                                        </a>
                                        <h4 class="mt-3 mb-1 fw-semibold text-white font-18">Let's Get Started {{ env('APP_NAME', 'Cikal Apps') }}</h4>   
                                        <p class="text-muted  mb-0">Sign in to continue to {{ env('APP_NAME', 'Cikal Apps') }}.</p>
                                    </div>
                                </div>
                                <div class="card-body pt-0">                                    
                                    <form class="my-4" method="POST" action="{{ route('login') }}">
                                         {{ csrf_field() }}
                                        @php
                                                $username = old('username');
                                                $password = null;
                                            @endphp
                                        <div class="form-group mb-2">
                                            <label class="form-label" for="username">@lang('lang_v1.username')</label>
                                            <input type="text" class="form-control" value='{{ $username }}' id="username" name="username" placeholder="Enter username">
                                             @if ($errors->has('username'))
                                            <span class="help-block text-danger">
                                                <strong>{{ $errors->first('username') }}</strong>
                                            </span>
                                             @endif
                                        </div><!--end form-group--> 
            
                                        <div class="form-group">
                                            <label class="form-label" for="userpassword">@lang('lang_v1.password')</label>
                                            <input type="password" class="form-control" name="password" id="userpassword" placeholder="Enter password">
                                            @if ($errors->has('password'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('password') }}</strong>
                                            </span>
                                        @endif
                                        </div>
                                        <!--end form-group-->
                                        <div class="form-group row mt-3">
                                            <div class="col-sm-6">
                                                <div class="form-check form-switch form-switch-warning">
                                                    <input class="form-check-input" name='remember' type="checkbox" id="customSwitchSuccess">
                                                    <label class="form-check-label" for="customSwitchSuccess">Remember me</label>
                                                </div>
                                            </div><!--end col--> 
                                          <!--end col-->
                                        </div><!--end form-group--> 
            
                                        <div class="form-group mb-0 row">
                                            <div class="col-12">
                                                <div class="d-grid mt-3">
                                                    <button class="btn btn-warning" type="submit">@lang('lang_v1.login')
                                                        <i class="fas fa-sign-in-alt ms-1"></i></button>
                                                </div>
                                            </div><!--end col--> 
                                        </div> <!--end form-group-->                           
                                    </form><!--end form-->
                                </div><!--end card-body-->
                            </div><!--end card-->
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end card-body-->
            </div><!--end col-->
        </div><!--end row-->
    </div><!--end container-->
    <!-- vendor js -->
    
    <script src="{{ asset('qlok/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('qlok/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('qlok/libs/feather-icons/feather.min.js') }}"></script>
    <!-- App js -->
    <script src=" {{ asset('qlokapp.js') }} "></script>
</body>

</html>