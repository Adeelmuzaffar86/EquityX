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
        <h2>New Password</h2>
    </div>
    <div class="row container login_form_div mt-3 mb-3">
        <form action="{{route('password_reset_form_post',['email' => $email])}}" method="POST">
            @csrf
            <div class="form-group mb-4">
                <input type="password" name="password" value="{{old('password')}}" class="form-control" placeholder="Password">
            </div>
            <div class="form-group mb-4">
                <input type="password" name="password_confirmation" value="{{old('password_confirmation')}}" class="form-control" placeholder="Password Confirmed">
            </div>
            <div class="form-group">
                <button type="submit" class="btn_submit_login btn btn-primary">Reset Password</button>
            </div>
        </form>
    </div>

@endsection