@extends('layout.app')
@section('page_name')
Investments
@endsection
@section('css')
<style>
    .property_div{
        box-shadow: 1px 1px 20px #dddddd;
        padding: 10px;
    }
    .property_div .image{
        width: 100%;
    }
    .property_div .image img{
        width: 100%;
    }
    .property_div .heading{
        /* font-family: 'Font Awesome'; */
    }
    .property_div .amount{
        font-family: sans-serif;
    }
    .property_div .description{
        font-family: sans-serif;
        font-size: 18px;
        color:dimgrey;
    }
    .btn-primary{
        color: white !important;
        border: none !important;
    }
    .input-group-text{
        width: 100%;
        padding: 10px;
        display: block;
    }
    .input-group-append{
        width: 10%;
        align-self: center;
        text-align: center;
    }
   
    .property_div_redirect{
        text-decoration: none;
        color: black;
    }
    .property_div_redirect:hover{
        color: black;
    }
</style>
@endsection
@section('content')
    <div class="container properties_div_main">
        <div class="col-lg-12 mt-5 mb-5">
            <div class="row">
                @if (count($investments) > 0)
                    @foreach ($investments as $investment)
                    <div class="col-lg-4 col-md-6 mt-3">
                        <a class="property_div_redirect" href="{{route('property_description',['id' => $investment->property->id])}}">
                            <div class="property_div">
                                <div class="image">
                                    <img src="{{asset($investment->property->image)}}" alt="{{$investment->property->name}}">
                                </div>
                                <div class="content">
                                    <div class="heading mt-2">
                                        <h4>{{$investment->property->name}}</h4>
                                    </div>
                                    <div class="heading mt-2">
                                        <h5>Current Price: ${{ $investment->property->price}}</h5>
                                    </div>
                                    <div class="description">
                                        <p>{!! Str::limit($investment->property->description, 50) !!}</p>
                                    </div>
                                    <div class="amount">
                                        <h5>Amount invest: ${{ $investment->amount}}</h5>
                                        @foreach($investment->profit as $profit)
                                            <h6>Profit: ${{$profit->amount}}  <span>Date:{{$profit->created_at->format('d-m-Y')}}</span></h6>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                            @endforeach
                            @else
                            <h2>No investments</h2>
                            @endif
                </div>
            </div>
        </div>
    </div>
    
@endsection