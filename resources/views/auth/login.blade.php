<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Masuk | {{ env('APP_NAME') }}</title>
    <link rel='stylesheet' href="{{ asset('css/style-login.css') }}">
</head>
<style>
    @import url('https://fonts.googleapis.com/css?family=Roboto');
    @import url("https://fonts.googleapis.com/css?family=Raleway:400,700");
    /* BASIC */

    *,
    *:before,
    *:after {
        box-sizing: border-box;
    }

    .container {
        margin-top: -9px;
        margin-left: -9px;
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;

        &:hover,
        &:active {

            .top,
            .bottom {

                &:before,
                &:after {
                    margin-left: 348px;
                    transform-origin: -350px 50%;
                    transition-delay: 0s;
                }
            }

            .center {
                opacity: 1;
                transition-delay: 0.2s;
            }
        }
    }

    .top,
    .bottom {

        &:before,
        &:after {
            content: "";
            display: block;
            position: absolute;
            width: 200vmax;
            height: 200vmax;
            top: 50%;
            left: 50%;
            margin-top: -100vmax;
            transform-origin: 0 50%;
            transition: all 0.5s cubic-bezier(0.445, 0.05, 0, 1);
            z-index: 10;
            opacity: 0.65;
            transition-delay: 0.2s;
        }
    }

    .top {
        &:before {
            transform: rotate(45deg);
            background: #fea431;
        }

        &:after {
            transform: rotate(135deg);
            background: white;
        }
    }

    .bottom {
        &:before {
            transform: rotate(-45deg);
            background: white;
        }

        &:after {
            transform: rotate(-135deg);
            background: #fea431;
        }
    }

    .center {
        position: absolute;
        width: 400px;
        height: 400px;
        top: 50%;
        left: 50%;
        margin-left: -200px;
        margin-top: -200px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 30px;
        opacity: 0;
        transition: all 0.5s cubic-bezier(0.445, 0.05, 0, 1);
        transition-delay: 0s;
        color: #333;

        input {
            width: 100%;
            padding: 15px;
            margin: 5px;
            border-radius: 1px;
            border: 1px solid #ccc;
            font-family: inherit;
        }
    }

    html {
        background-color: #ffc640;
    }

    body {
        overflow: hidden;
        font-family: "Roboto", sans-serif;
        height: 100vh;
    }

    a {
        color: #f54f37;
        display: inline-block;
        text-decoration: none;
        font-weight: 400;
    }

    h2 {
        text-align: center;
        font-size: 15px;
        font-weight: 500;
        text-transform: uppercase;
        display: inline-block;
        margin: 40px 8px 30px 8px;
        color: #1d1d1f;
    }

    p {
        text-align: center;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
        display: inline-block;
        margin: 5px 8px 30px 8px;
        color: #1d1d1f;
    }

    /* STRUCTURE */

    .wrapper {
        display: flex;
        align-items: center;
        flex-direction: column;
        justify-content: center;
        width: 100%;
        min-height: 100%;
        padding: 20px;
    }

    #formContent {

        border-radius: 40px;
        background: #fff;
        padding: 40px;
        width: 90%;
        max-width: 450px;
        position: relative;
        padding: 0px;
        -webkit-box-shadow: 0 30px 60px 0 rgba(0, 0, 0, 0.1);
        box-shadow: 0 30px 60px 0 rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    #formFooter {
        background-color: #f6f6f6;
        border-top: 1px solid #dce8f1;
        padding: 25px;
        text-align: center;
        border-radius: 0 0 40px 40px;
    }


    /* TABS */

    h2.inactive {
        color: #cccccc;
    }

    h2.active {
        color: #0d0d0d;
        border-bottom: 2px solid #ffc640;
    }


    /* FORM TYPOGRAPHY*/

    input[type=button],
    input[type=submit],
    input[type=reset] {
        background-color: #fea431;
        border: none;
        color: white;
        padding: 15px 80px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        text-transform: uppercase;
        font-size: 13px;
        -webkit-box-shadow: 0 10px 30px 0 rgba(95, 186, 233, 0.4);
        box-shadow: 0 10px 30px 0 rgba(95, 186, 233, 0.4);
        -webkit-border-radius: 10px 10px 10px 10px;
        border-radius: 10px 10px 10px 10px;
        margin: 5px 20px 40px 20px;
        -webkit-transition: all 0.3s ease-in-out;
        -moz-transition: all 0.3s ease-in-out;
        -ms-transition: all 0.3s ease-in-out;
        -o-transition: all 0.3s ease-in-out;
        transition: all 0.3s ease-in-out;
    }

    input[type=button]:hover,
    input[type=submit]:hover,
    input[type=reset]:hover {
        background-color: #ffc640;
    }

    input[type=button]:active,
    input[type=submit]:active,
    input[type=reset]:active {
        -moz-transform: scale(0.95);
        -webkit-transform: scale(0.95);
        -o-transform: scale(0.95);
        -ms-transform: scale(0.95);
        transform: scale(0.95);
    }

    input[type=text] {
        background-color: #f6f6f6;
        border: none;
        color: #1d1d1f;
        padding: 15px 22px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
        margin: 10px;
        width: 75%;
        border: 2px solid #f6f6f6;
        -webkit-transition: all 0.5s ease-in-out;
        -moz-transition: all 0.5s ease-in-out;
        -ms-transition: all 0.5s ease-in-out;
        -o-transition: all 0.5s ease-in-out;
        transition: all 0.5s ease-in-out;
        -webkit-border-radius: 8px;
        border-radius: 8px;
    }

    input[type=text]:focus {
        background-color: #fff;
        border-bottom: none;
        border-bottom: 2px solid #fea431;
    }

    input[type=text]:placeholder {
        color: #cccccc;
    }

    input[type=password] {
        background-color: #f6f6f6;
        border: none;
        color: #1d1d1f;
        padding: 15px 22px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
        margin: 10px;
        width: 75%;
        border: 2px solid #f6f6f6;
        -webkit-transition: all 0.5s ease-in-out;
        -moz-transition: all 0.5s ease-in-out;
        -ms-transition: all 0.5s ease-in-out;
        -o-transition: all 0.5s ease-in-out;
        transition: all 0.5s ease-in-out;
        -webkit-border-radius: 8px;
        border-radius: 8px;
    }

    input[type=password]:focus {
        background-color: #fff;
        border-bottom: 2px solid #fea431;
    }

    input[type=password]:placeholder {
        color: #cccccc;
    }


    /* ANIMATIONS */

    /* Simple CSS3 Fade-in-down Animation */
    .fadeInDown {
        -webkit-animation-name: fadeInDown;
        animation-name: fadeInDown;
        -webkit-animation-duration: 1s;
        animation-duration: 1s;
        -webkit-animation-fill-mode: both;
        animation-fill-mode: both;
    }

    @-webkit-keyframes fadeInDown {
        0% {
            opacity: 0;
            -webkit-transform: translate3d(0, -100%, 0);
            transform: translate3d(0, -100%, 0);
        }

        100% {
            opacity: 1;
            -webkit-transform: none;
            transform: none;
        }
    }

    @keyframes fadeInDown {
        0% {
            opacity: 0;
            -webkit-transform: translate3d(0, -100%, 0);
            transform: translate3d(0, -100%, 0);
        }

        100% {
            opacity: 1;
            -webkit-transform: none;
            transform: none;
        }
    }

    /* Simple CSS3 Fade-in Animation */
    @-webkit-keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @-moz-keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .fadeIn {
        opacity: 0;
        -webkit-animation: fadeIn ease-in 1;
        -moz-animation: fadeIn ease-in 1;
        animation: fadeIn ease-in 1;

        -webkit-animation-fill-mode: forwards;
        -moz-animation-fill-mode: forwards;
        animation-fill-mode: forwards;

        -webkit-animation-duration: 1s;
        -moz-animation-duration: 1s;
        animation-duration: 1s;
    }

    .fadeIn.first {
        -webkit-animation-delay: 0.4s;
        -moz-animation-delay: 0.4s;
        animation-delay: 0.4s;
    }

    .fadeIn.second {
        -webkit-animation-delay: 0.6s;
        -moz-animation-delay: 0.6s;
        animation-delay: 0.6s;
    }

    .fadeIn.third {
        -webkit-animation-delay: 0.8s;
        -moz-animation-delay: 0.8s;
        animation-delay: 0.8s;
    }

    .fadeIn.fourth {
        -webkit-animation-delay: 1s;
        -moz-animation-delay: 1s;
        animation-delay: 1s;
    }

    /* Simple CSS3 Fade-in Animation */
    .underlineHover:after {
        display: block;
        left: 0;
        bottom: -10px;
        width: 0;
        height: 2px;
        background-color: #fea431;
        content: "";
        transition: width 0.2s;
    }

    .underlineHover:hover {
        color: #0d0d0d;
    }

    .underlineHover:hover:after {
        width: 100%;
    }

    .qlok-logo {
        width: 80px !important;
        margin: 0 auto;
        margin-top: 50px;
    }


    /* OTHERS */

    *:focus {
        outline: none;
    }

    #icon {
        height: 100px;
        margin-top: 50px;
    }

    * {
        box-sizing: border-box;
    }

    .help-block {
        display: block;
        color: red;
        padding: 0;
        font-size: 11px;
    }

    .has-error input {
        border: 1px solid red;
    }
</style>

<body>
    <div class="container" onclick="onclick">
        <div class='wrapper fadeInDown'>
            <div id='formContent'>

                <!-- Icon
    <div class="fadeIn first">
      <img src="{{ asset('uploads/business_logos/1693758125_qlok-logo-lg.png' . Session::get('business.logo')) }}" alt="QLOK Apps" class="qlok-logo">
    </div> -->


                <div class='fadeIn first'>
                    @if (!empty($user->media))
                        <img src="{{ $user->media->thumbnail([150, 150], 'img-circle') }}" alt='Avatar Pengguna'
                            class='qlok-logo'>
                    @else
                        <img src="{{ asset('img/icons/default.png') }}" alt='Avatar Default' class='qlok-logo'>
                    @endif
                </div>

                <!-- Tabs Titles -->
                <div class="top"></div>
                <div class="bottom"></div>
                <div style='color:#fea431; margin: 30px 0'>Silahkan Login</div>


                <form method='POST' action="{{ route('login') }}">
                    {{ csrf_field() }}

                    <div class="form-group has-feedback {{ $errors->has('username') ? ' has-error' : '' }}">
                        @php
                            $username = old('username');
                            $password = null;
                        @endphp
                        <input class='form-control' type='text' name='username' required autofocus
                            placeholder="@lang('lang_v1.username')">
                        @if ($errors->has('username'))
                            <span class='help-block'>
                                <strong>{{ $errors->first('username') }}</strong>
                            </span>
                        @endif
                    </div>
                    <div>
                        <input class='form-control' type='password' name='password' placeholder='Password' required>
                    </div>
                    <div>
                        <p class='fadeIn third'><input type='checkbox' name='remember'
                                {{ old('remember') ? 'checked' : '' }}>
                            Ingat Saya</p>
                    </div>
                    <div>
                        <input type='submit' class='fadeIn fourth' value='MASUK'>
                    </div>
                    <div id='formFooter'>

                    </div>
                </form>

            </div>
        </div>
    </div>
    <script type='text/javascript'>
        $(document).ready(function() {
            $('#change_lang').change(function() {
                window.location = "{{ route('login') }}?lang=" + $(this).val();
            });

            $('a.demo-login').click(function(e) {
                e.preventDefault();
                $('#username').val($(this).data('admin'));
                $('#password').val("{{ $password }}");
                $('form#login-form').submit();
            });
        });
    </script>


</body>

</html>
