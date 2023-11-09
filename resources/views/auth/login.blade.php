<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
   <link rel="stylesheet" href="{{asset('css/style-login.css')}}">
</head>
<body>
<div class="wrapper fadeInDown">
  <div id="formContent">
  
    <!-- Icon -->
    <div class="fadeIn first">
      <img src="{{ asset( 'uploads/business_logos/1693758125_qlok-logo-lg.png' . Session::get('business.logo') ) }}" alt="QLOK Apps" class="qlok-logo">
    </div>
    
     <!-- Tabs Titles -->
   
    <div style="color:#fea431; margin: 30px 0">Silahkan Login</div>
    
        <form method="POST" action="{{ route('login') }}">
         {{ csrf_field() }}
            <div class="form-group has-feedback {{ $errors->has('username') ? ' has-error' : '' }}">
                @php
                    $username = old('username');
                    $password = null;
                 @endphp
                            <input class="form-control" type="text" name="username" required autofocus placeholder="@lang('lang_v1.username')">
                            @if ($errors->has('username'))
                    <span class="help-block">
                        <strong>{{ $errors->first('username') }}</strong>
                    </span>
                @endif
           </div>
           <div>
                <input class="form-control" type="password" name="password" placeholder="Password" required>
            </div>
            <div><p class="fadeIn third"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Ingat Saya</p></div>
            <div>
                <input type="submit" class="fadeIn fourth" value="MASUK">
            </div>
            <div id="formFooter">
                <a href="{{ route('password.request') }}">Lupa password?</a></div>
                        </form>
               
   </div>
</div>
    <script type="text/javascript">
    $(document).ready(function(){
        $('#change_lang').change( function(){
            window.location = "{{ route('login') }}?lang=" + $(this).val();
        });

        $('a.demo-login').click( function (e) {
           e.preventDefault();
           $('#username').val($(this).data('admin'));
           $('#password').val("{{$password}}");
           $('form#login-form').submit();
        });
    })
</script>
</body>
</html>



  