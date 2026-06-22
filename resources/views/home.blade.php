@extends('layout.app')
@section('page_name')
Home
@endsection
@section('css')
<style>
    header{
        background: #f7f7f7;
    }
    body{
        background:#f7f7f7;
    }
    .welcome_div .heading{
        font-family: 'Font Awesome';
        font-weight: 600;
    }
    .welcome_div .para{
        color: grey;
        font-family: sans-serif;
    }
    .investment_box{
        padding: 15px 20px;
        background: #ffffffb8;
        height: 185px;
    }
    .investment_box .heading{
        font-family: 'Font Awesome';
        font-size: 30px;
        margin: 0;
    }
    .investment_btn{
        color: white;
        background: #aa4528;
        padding: 10px;
        text-align: center;
        text-decoration: none;
        font-weight: 500;
        font-size: 18px;
        border-radius: 3px;
    }
    .investment_btn:hover{
        color: white;
    }
    .btn_home_page{
        padding: 20px 40px;
        border-radius: 5px;
        background: #aa4528;
        color: white;
        text-decoration: none;
    }
    .btn_home_page:hover{
        color: white;
    }
    .welcome_div_without_login .heading{
        font-size: 55px;
        font-family: 'Font Awesome';
        font-weight: 500;
    }
    .welcome_div_without_login .para{
        font-weight: lighter;
        font-size: 19px;
    }
    .welcome_div_without_login .label{
        font-size: 13px;
        font-weight: lighter;
    }
    .home_sec_2{
        background: #23282b;
        color: white;
        padding: 20px 40px; 
    }
    .home_sec_2 .container{
        margin: 0px auto;
        padding: 0px;
    }
    .home_sec_2_bg_img img{
        width: 100%;
    }
    .home_sec_2_sub_div p {
        font-size: 12px;
        color: #c9c8c8;
        letter-spacing: 2px;
    }
    .home_sec_2_sub_div h1{
        font-size: 65px;
        font-family: '';
    }
    .home_sec_2_sub_div h3{
        font-family: '';
        font-size: 35px;
    }
    .home_sec_3 h1{
        font-family: '';
        font-size: 50px;
    }
    .home_sec_3 .container{
        margin:0px auto;
        padding: 0px;
    }
    .home_sec_3 p{
        font-size: 20px;
        font-family: sans-serif;
        font-weight: lighter;
    }
    .home_sec_4{
        background: #23282b;
        color: white;
        padding: 100px 0px;
    }
    .home_sec_4 .container,.home_sec_5 .container{
        margin: 0px auto;
        padding: 0px;
        align-items: center;
    }
    .home_sec_4 .sec_1 p:nth-child(1){
        letter-spacing: 2px;
        font-size: 13px;
        color: #c9c8c8;
    }
    .home_sec_4 .sec_1 h1{
        font-family: '';
        font-size: 45px;
        margin-bottom:35px;
    }
    .home_sec_4 .sec_1 p:nth-child(2){
        font-family: sans-serif;
    }
    .home_sec_4 .sec_2 img{
        width: 100%;
    }
    .home_sec_5 .sec_1 h1{
        font-family: '';
        font-size: 50px;
    }
    .home_sec_5 .sec_1 p{
        font-family: sans-serif;
        font-size: 25px;
        font-weight: lighter;
    }
    .home_sec_5 .sec_1 i{
        margin-right: 10px;
        font-weight: lighter;
    }
    .home_sec_1_img img{
        width: 100%;
    }
    .home_sec_5 .sec_2 img{
        width: 100%;
    } 
    .investment_box i{
        font-size: 50px;
    }
    .investment_box_sub_1,.investment_box_sub_2{
        /* width: 50%; */
        text-align: center;
    }
    .investment_box_sub_1{
        border-right: 1px solid #e1e1e1;
    }
    .investment_box_sub_2 img{
        width: 30%;
    }
    footer{
        background: #23282b;
    }
    @media only screen and (max-width: 600px) {
        .investment_box {
            height: initial;;
        }
        .home_sec_1_img{
            display: none;
        }
        .investment_box_sub_1{
            border-right: none;
            border-bottom: 1px solid #e1e1e1;
            padding-bottom:10px; 
        }
        .investment_box_sub_2{
            padding-top: 10px;
        }
        .home_sec_2 .d-flex{
            justify-content: center;
            text-align: center;
        }
        .home_sec_4{
            padding-top: 50px; 
            padding-bottom: 50px; 
        }
        .home_sec_4 .sec_1{
            text-align: center;
        }
        .home_sec_4 .sec_1 h1{
            font-size: 35px;
        }
        .home_sec_5 .sec_1 h1{
            font-size: 35px;
        }
        .home_sec_5 .sec_1 p{
            font-size: 15px;
            font-weight: initial;
        }
    }

</style>
@endsection
@section('content')
{{-- <form action="{{route('mark_as_read')}}" method="POST">
    @method("PUT")
     @csrf
    <input type="submit" value="Submit">
</form> --}}
    <div class="mt-5 mb-5 home_div">
        @if (Auth::check() && Auth()->user()->email != config('services.admin.email'))
            
        <div class="col-lg-12 container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row welcome_div">
                        <h1 class="heading">Welcome {{Auth::check() && Auth()->user()->email != config('services.admin.email') ? Auth()->user()->user_info->first_name : ''}} <span style='font-size:12px' class='badge bg-danger'>{{ Auth::check() && Auth()->user()->status == 'Inactive' ? 'Account Deactive' : '' }}</span></h1>
                        {{-- <p class="para">You're on your way to becoming an investor.</p> --}}
                    </div>
                    <div class="row investment_box">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="investment_box_sub_1 col-lg-6 col-md-6 col-sm-12">
                                    <h2 class="heading mb-3"><strong>Investing Plan</strong></h2>
                                    @if (Auth()->user()->user_info->income_plan == 'Supplemental income')
                                        <i class="fa fa-dollar"></i>
                                    @endif
                                    @if (Auth()->user()->user_info->income_plan == 'Balanced investing')
                                    <i class="fa fa-balance-scale"></i>
        
                                    @endif
                                    @if (Auth()->user()->user_info->income_plan == 'Long-term growth')
                                    <i class="fa fa-tree"></i>
                                    @endif
                                    @if (Auth()->user()->user_info->income_plan == 'Venture capital')
                                    <i class="fa fa-dashcube"></i>
                                    @endif
                                    <h4 class="mt-3">{{ Auth()->user()->user_info->income_plan }}</h4>
                                </div>
                                <div class="investment_box_sub_2 col-lg-6 col-md-6 col-sm-12">
                                    <h2 class="heading mb-3"><strong>Bank Account</strong></h2>
                                    @if (Auth()->user()->account_info->name_bank == 'JPMorgan Chase & Co.')
                                    <img src="{{asset('frontend/images/JPMorgan-Chase-&-Co..jpg')}}" alt="">
                                    @endif
                                    @if (Auth()->user()->account_info->name_bank == 'Bank of America')
                                    <img src="{{asset('frontend/images/Bank-of-America.jpg')}}" alt="">
                                    @endif
                                    @if (Auth()->user()->account_info->name_bank == 'Wells Fargo & Co.')
                                    <img src="{{asset('frontend/images/Wells-Fargo-&-Co..jpg')}}" alt="">
                                    @endif
                                    @if (Auth()->user()->account_info->name_bank == 'Citibank (Citigroup)')
                                    <img src="{{asset('frontend/images/Citibank-(Citigroup).jpg')}}" alt="">
        
                                    @endif
                                    @if (Auth()->user()->account_info->name_bank == 'Goldman Sachs Group, Inc.')
                                    <img src="{{asset('frontend/images/Goldman-Sachs-Group,-Inc..jpg')}}" alt="">
                                    @endif
                                    @if (Auth()->user()->account_info->name_bank == 'Morgan Stanley')
                                    <img src="{{asset('frontend/images/Morgan Stanley.jpg')}}" alt="">
                                    @endif
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 home_sec_1_img">
                    <img src="{{asset('frontend/images/home_sec_1_bg_img.jpg')}}" alt="EquityX">
                    
                </div>
            </div>
        </div>
        @else
        <div class="col-lg-12 container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="row welcome_div_without_login">
                        <h1 class="heading">Invest in a better<br> alternative</h1>
                        <p class="para">Build a portfolio of private assets like real estate, private credit, and venture capital.</p>
                        <div class="form-group mt-4">
                            <a href="{{route('registration_form')}}" class="btn_home_page">Next</a>
                        </div>
                        <div>
                            <p class="label mt-4">
                                Start investing in less than 5 minutes and with as little as $5000.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 home_sec_1_img">
                    <img src="{{asset('frontend/images/home_sec_1_bg_img.jpg')}}" alt="EquityX">
                </div>
            </div>
        </div>
        <div class="col-lg-12 home_sec_2 mt-5">
            <div class="container row">
                <div class="d-flex align-items-center col-lg-6 col-md-6 col-sm-12">
                    <div class="home_sec_2_sub_div">
                        <p>POWERING NEXT-GENERATION PORTFOLIOS</p>
                        <h1>1,945,239</h1>
                        {{-- <h3>people are using  EquityX to start  investing smarter</h3> --}}
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 home_sec_2_bg_img">
                    <img src="{{asset('frontend/images/home_sec_2_bg_img.jpg')}}" alt="EquityX">
                </div>
            </div>
        </div>
        <div class="col-lg-12 home_sec_3 mt-5 mb-5">
            <div class="row container">
                <div class="col-lg-5">&nbsp</div>
                <div class="col-lg-7">
                    <h1>Taking off roadblocks to the best investments</h1>
                    <p>
                        For nearly a century, regulatory hurdles made it impossible for people to engage in private markets, favoring billion-dollar organizations.
                         As a result, most investors are restricted to public markets and are barred from private transactions ranging from real estate to 
                         venture capital. This established quo is finally being challenged by technology.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-12 home_sec_4">
            <div class="row container">
                <div class="col-lg-6 col-md-6 col-sm-12 sec_1">
                    <p>OUR HISTORICAL CLIENT RETURNS</p>
                    <h1>Invest without reservation</h1>
                    <p>Our $2 billion+ investment portfolio* seeks to capitalize on the most powerful long-term economic forces in the 
                        United States. We believe the portfolio is as well-positioned as any in the world to produce stable, 
                        market-beating returns in today's macroeconomic climate.</p>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 sec_2">
                    {{-- <img src="{{asset('frontend/images/home_sec_4_img.jpg')}}" alt="Client Returns"> --}}
                </div>
            </div>
        </div>
        <div class="col-lg-12 home_sec_5 mt-5">
            <div class="row container">
                <div class="col-lg-6 col-md-6 col-sm-12 sec_1">
                    <h1>Make your move</h1>
                    <p><i class="fa fa-check"></i>Low fees</p>
                    <p><i class="fa fa-check"></i>Flexible minimums</p>
                    <p><i class="fa fa-check"></i>Quarterly liquidity</p>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 sec_2">
                    <img src="{{asset('frontend/images/home_sec_1_bg_img.jpg')}}" alt="EquityX">
                </div>
            </div>
        </div>
        @endif
    </div>
@endsection