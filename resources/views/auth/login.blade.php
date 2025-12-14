@extends('layouts.auth')

@section('content')
<div class="login-box" style="width:450px;">
    <!-- <div class="login-logo">
        <img src="{{url('public/images/ico.png')}}" alt="Image" width="200px"
            style="padding: 15px; margin:0 auto; display:block" />
    </div> -->
    <!-- /.login-logo -->
    <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>
        <div class="login-logo">
            <img src="{{url('public/images/ico.png')}}" alt="Image" width="150px"
                style="padding: 15px; margin:0 auto; display:block" />
        </div>

        <form class="form-horizontal" method="POST" action="{{ route('login') }}">
            {{ csrf_field() }}

            <div class="form-group{{ $errors->has('username') ? ' has-error' : '' }}">
                <label for="email" class="col-md-4 control-label">Username</label>

                <div class="col-md-8">
                    <input id="username" type="text" class="form-control" name="login" value="{{ old('username') }}"
                        required autofocus>

                    @if ($errors->has('username'))
                    <span class="help-block">
                        <strong>{{ $errors->first('username') }}</strong>
                    </span>
                    @endif
                </div>
            </div>

            <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                <label for="password" class="col-md-4 control-label">Password</label>

                <div class="col-md-8">
                    <input id="password" type="password" class="form-control" name="password" required>

                    @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <div class="col-md-6 col-md-offset-4">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <div class="col-md-8 col-md-offset-4">
                    <button type="submit" class="btn btn-primary">
                        Login
                    </button>

                </div>
            </div>
        </form>

        <!-- /.social-auth-links -->
        <a href="{{ route('password.request') }}">I forgot my password</a><br>
        <a href="{{ route('register') }}" class="text-center">Register a new student</a>

    </div>
    <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
@endsection

@section('scripts')
@if (session('status'))
<script>
toastr.success("Successfully registered, an email sent with all the required information!");
</script>
@endif
@if (session('warning'))
<script>
toastr.error("Your account is not activated yet!");
</script>
@endif
@endsection