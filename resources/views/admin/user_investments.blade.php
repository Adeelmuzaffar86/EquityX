@extends('admin.layout.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('admin/vendor/bootstrap/css/bootstrap.min.css')}}">
    <link href="{{ asset('admin/vendor/fonts/circular-std/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/libs/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/fontawesome/css/fontawesome-all.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css')}}">
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
@endsection
@section('content')
            <div class="container-fluid dashboard-content">
                <div class="row">
                    <div class="d-flex justify-content-between col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="col-lg-3">
                            <div class="page-header" id="top">
                                <h2 class="pageheader-title">User Investments</h2>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="page-header" id="top">
                                <h2 class="pageheader-title">{{$user_detail->user_info->first_name}} {{$user_detail->user_info->last_name}}</h2>
                                <a href="{{route('registration_detail',['id' => $user_detail->id])}}">User Profile</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-10">
                        
                        <div class="row">
                            @if ( count($user_detail->investments) > 0)
                                @foreach ($user_detail->investments as $investment)
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="card">
                                        <img class="card-img-top img-fluid p-2" src="{{ asset($investment->property->image)}}" alt="Card image cap">
                                        <div class="card-body">
                                            <h3 class="card-title">{{ $investment->property->name}}</h3>
                                            <p class="card-text">{!! Str::limit($investment->property->description, 50) !!}</p>
                                            <p class="card-text">Invested Amount ${{ $investment->amount }}</p>
                                            <a href="#" id="{{$investment->id}}" class="profit_history_btn card-text">Profit History.</a>
                                            <div class="profit_history_{{$investment->id}}" style="display: none">
                                                <ul>
                                                    @if (count($investment->profit) > 0)
                                                        @foreach ($investment->profit as $profit)
                                                        <li>{{$profit->percent}}%(${{$profit->amount}}) of ${{($profit->amount * 100) / $profit->percent}} on {{ $profit->created_at->format("d-m-Y") }}</li>
                                                            
                                                        @endforeach
                                                    @else
                                                    <li>No Profit</li>
                                                    @endif
                                                </ul>
                                            </div>
                                            <form action="{{route('user_profit')}}" method="POST">
                                                @csrf
                                                <input type="hidden" name="property_id" value="{{$investment->property->id}}">
                                                <input type="hidden" name="user_id" value="{{$user_detail->id}}">
                                                <input type="hidden" name="investment_id" value="{{$investment->id}}">
                                                <input type="hidden" name="invest_amount" value="{{$investment->amount}}">
                                                <div class="form-group">
                                                    <label>Profit In %</label>
                                                    <input type="number" name="percent" value="{{old('percent')}}" class="form-control" placeholder="Enter Profit in %">
                                                </div>
                                                <div class="form-group">
                                                    <button class="btn btn-primary">Submit</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                    
                                @endforeach
                                @else
                                <div class="page-header">
                                    <h2 class="pageheader-title">No Investments</h2>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
@endsection
@section('js')
    <script src="{{ asset('admin/vendor/jquery/jquery-3.3.1.min.js')}}"></script>
    <script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.js')}}"></script>
    <script src="{{ asset('admin/vendor/slimscroll/jquery.slimscroll.js')}}"></script>
    <script src='{{ asset('admin/libs/js/main-js.js')}}'></script>
    <script>
        const profitHistoryBtn = document.querySelectorAll('.profit_history_btn');
        profitHistoryBtn.forEach(function(btn) {
            btn.onclick = (e) => {
                e.preventDefault();
                var profitHistory = document.querySelector('.profit_history_'+btn.id);
                if (profitHistory.style.display == 'block') {
                    profitHistory.style.display = 'none';
                } else {
                    profitHistory.style.display = 'block';
                }
            }
        })
    </script>
    @endsection