@extends('layout.app')
@section('page_name')
Home
@endsection
@section('css')
<style>
    .banner{
        width: 100%;
    }
    .banner img{
        width: 100%;
    }
    footer{
        background: #23282b;
    }
    .sub_content{
        text-align: center;
        font-family: ''
    }
    .sub_content p{
        font-family: sans-serif;
    }
</style>
@endsection
@section('content')
    <div class="about_main_div">
        <div class="banner">
            <img src="{{asset('frontend/images/about-us.jpg')}}" alt="About Us">
        </div>
        <div class="content mt-5">
            <div class="container">
                <div class="sub_content">
                    <h1>Unlock Your Investment Potential with EquityX</h1>
                    <p>
                        We invest in the U.S. and Dubai. For now. EquityX focuses on investing in emerging real estate markets worldwide.
                        These markets offer unique opportunities for growth and return on investment. 
                        While specific investment locations may vary based on market conditions and opportunities
                    </p>
                </div>
                <div class="sub_content">
                    <h1>Our mission</h1>
                    <p>
                        EquityX's vision is to democratize real estate investment. We believe that everyone should have the chance to 
                        benefit from the income-generating potential of real estate. By offering accessible investment opportunities in 
                        emerging markets, we aim to empower individuals, regardless of their financial background, to participate in the world of 
                        real estate investing. Our platform provides a pathway for everyone to diversify their portfolios, generate passive 
                        income, and build wealth through the global real estate market.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection