@extends('layout.app')
@section('page_name')
    Profile
@endsection
@section('css')
    <style>
        .profile_div{
            box-shadow: 1px 1px 20px #dddddd; 
            padding: 20px;
        }
        .heading{
            font-family: 'Font Awesome';
        }
        .btn-info{
            color: white !important;
            border: none !important;
        }
        label{
            margin-top:0.5rem;
        }
        .profile_div_sub{
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .profile_div_sub .form-group{
            width: 49%;
        }
        .funds_group{
            width: 32% !important;
        }
        @media only screen and (max-width: 550px) {
            .profile_div_sub .form-group{
                width: 100%;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container profile_div mt-5 mb-5">
        {{-- <div class="row mb-2">
            <div class="form-group">
                <a href="{{route('home')}}" class="btn btn-info">Home</a>    
            </div>
        </div>   --}}
        
        @if (Auth::check())
        <div class="row">
            <h1 class="heading">Bank Information</h1>
        </div>
        <div class="profile_div_sub mb-3">
            <div class="form-group funds_group">
                <label class="form-label">Funds</label>
                <input disabled type="text" class="form-control" value="${{Auth()->user()->funds}}">
            </div>
            <div class="form-group funds_group">
                <label class="form-label">Pending</label>
                <input disabled type="text" class="form-control" value="${{$pending_funds_amount}}">
            </div>
            <div class="form-group funds_group">
                <label class="form-label">Profit</label>
                <input disabled type="text" class="form-control" value="${{$profit_amount}}">
            </div>
            <div class="form-group funds_group">
                <label class="form-label">Account Number</label>
                <input disabled type="text" class="form-control" value="{!! Str::limit(Auth()->user()->account_info->account_number,2,'********',false) !!}">
            </div>
            <div class="form-group funds_group">
                <label class="form-label">Bank Code</label>
                <input disabled type="text" class="form-control" value="{!! Str::limit(Auth()->user()->account_info->bank_code,2,'*******',false) !!}">
            </div>
            <div class="form-group funds_group">
                <label class="form-label">Account Type</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->account_info->account_type}}">
            </div>
        </div>
        <div class="row">
            <h1 class="heading">Personal Information</h1>
        </div>
        <div class="profile_div_sub">
            <div class="form-group">
                <label class="form-label">First Name</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->first_name}}">
            </div>
            <div class="form-group">
                <label class="form-label">Last name</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->last_name}}">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->email}}">
            </div>
            <div class="form-group">
                <label class="form-label">Account status</label>
                <input disabled style="color:{{Auth()->user()->status == 'Active' ? 'green' : 'red'}}" type="text" class="form-control" value="{{Auth()->user()->status}}">
            </div>
            <div class="form-group">
                <label class="form-label">Account Type</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->account}}">
            </div>
            <div class="form-group">
                <label class="form-label">Primary reason you're interested in investing with EquityX</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->primary_reason_interested_in_equityx}}">
            </div>
            <div class="form-group">
                <label class="form-label">Invest Per Year</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->invest_per_year}}">
            </div>
            <div class="form-group">
                <label class="form-label">How long hold your EquityX investment</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->how_long_invest}}">
            </div>
            <div class="form-group">
                <label class="form-label">Investing Style</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->investing_style}}">
            </div>
            <div class="form-group">
                <label class="form-label">Income plan</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->income_plan}}">
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->phone_number}}">
            </div>
            <div class="form-group">
                <label class="form-label">Social security numer (SSN)</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->ssn}}">
            </div>
            <div class="form-group">
                <label class="form-label">Date of birth</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->date_birth}}">
            </div>

        </div>
        <div class="row mt-3">
            <h1 class="heading">Address</h1>
        </div>
        <div class="profile_div_sub">
            <div class="form-group">
                <label class="form-label">Country of citizenship</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->country_citizenship}}">
            </div>
            <div class="form-group">
                <label class="form-label">Country of residence</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->country_residence}}">
            </div>
            <div class="form-group">
                <label class="form-label">Address Line 1</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->address_line_one}}">
            </div>
            <div class="form-group">
                <label class="form-label">City</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->city}}">
            </div>
            <div class="form-group">
                <label class="form-label">State</label>
                <input disabled type="text" class="form-control" value="{{Auth()->user()->user_info->state}}">
            </div>
        </div>
        @else
            <h1 class="heading">
                Please Login To See Your Profile
            </h1>
            <div class="form-label mt-3">
                <label class="form-text"><a href="{{route('login')}}">Login</a></label>
            </div>
        @endif
    </div>
@endsection