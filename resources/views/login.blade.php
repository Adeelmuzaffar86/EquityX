@extends('layout.app')
@section('page_name')
Login
@endsection
@section('css')
<style>
    .topBar{
        display: none !important;
    }
    .login_form_div{
        background:white;
        max-width: 500px;
        margin: 0 auto;
        /* box-shadow: 1px 1px 20px #dddddd; */
        padding: 40px 20px;
        border: 1px solid #efefef;
        /* border-radius: 10px; */
    }
    .input-group-text {
        cursor: pointer;
    }
    #togglePassword{
        height: 50px;
    }
    #togglePassword:hover {
        color: #007bff; /* Change the color on hover */
    }
    .btn{
        background: #aa4528;
        border: none;
        float: right;
    }
    .btn:hover{
        background: #aa4528;
        opacity: 0.9;
    }
    .page_heading h2{
        font-family: '';
        font-size: 50px;
    }
    .sub_footer {
        border-top: 1px solid #d9d9d9 !important;
    }
    .login_btns_div,.nav-bar{
        display: none !important;
    }
</style>
@endsection
@section('content')
    <div class="row mt-3 text-center page_heading">
        <h2>Log in</h2>
    </div>
    <div class="row container login_form_div mt-3 mb-3">
        @if (Auth::check())
        @if(Auth()->user()->email == config('services.admin.email'))
            <h2>Already Login As Master Admin</h2>
        @else
            <h2>Already Login As {{ Auth()->user()->user_info->first_name }}</h2>
        @endif
            @else
            <form action="{{route('login_post')}}" method="POST">
                @csrf
                <div class="form-group mb-4">
                    <input type="email" name="email" value="{{old('email')}}" class="form-control" placeholder="Email">
                </div>
                <input type="hidden" name="previousUrl" value="{{$previousUrl}}">
                {{-- <div class="form-group mb-4 input-group">
                    <input type="password" name="password" value="{{ old('password') }}" class="form-control" placeholder="Password" id="passwordInput">
                    <div class="input-group-append">
                        <span class="input-group-text" id="togglePassword">
                            <i class="fa fa-eye"></i>
                        </span>
                    </div>
                </div> --}}
                
                <div class="form-group mb-4">
                    <input type="password" name="password" value="{{old('password')}}" class="form-control" placeholder="Password">
                </div>
                <div class="form-group">
                    <label class="form-text">Forgot Password <a href="{{route('forgot_password_form')}}">Click Here</a></label>
                    <button type="submit" class="btn_submit_login btn btn-primary">Login</button>
                </div>
            </form>
            
            {{-- <div class="form-label mt-3">
                <label class="form-text">Forgot password. <a href="{{route('password_reset')}}">Reset Here</a></label>
            </div> --}}
        @endif
    </div>
    <div class="form-label mt-3 text-center mb-5">
        <label class="form-text">Not a member of EquityX. <a href="{{route('registration_form')}}">Start investing now→</a></label>
    </div>

@endsection
@section('js')
<script>
    $(document).ready(function() {
        // Toggle password visibility when the eye icon is clicked
        $("#togglePassword").click(function() {
            const passwordInput = $("#passwordInput");
            const icon = $("#togglePassword i");

            if (passwordInput.attr("type") === "password") {
                passwordInput.attr("type", "text");
                icon.removeClass("fa-eye");
                icon.addClass("fa-eye-slash");
            } else {
                passwordInput.attr("type", "password");
                icon.removeClass("fa-eye-slash");
                icon.addClass("fa-eye");
            }
        });
    });
</script>
@endsection