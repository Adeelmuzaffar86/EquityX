@extends('layout.app')
@section('page_name')
Properties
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
        font-family: 'Font Awesome';
    }
    .property_div .description{
        font-family: sans-serif;
        font-size: 18px;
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
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
    }
    .property_div_redirect{
        text-decoration: none;
        color: black;
    }
    .property_div_redirect:hover{
        color: black;
    }
    .properties_div_main .card{
        border: 1px solid #cbcbcb !important;
    }
   .btn-primary{
        background: #aa4528;
        border: #aa4528;
   }
   .btn-primary:hover{
        background: #aa4528;
        border: #aa4528;
        outline: none;
   }
   .btn-primary:focus{
        background: #aa4528;
        box-shadow: none !important;
        border: #aa4528;
   }
</style>
@endsection
@section('content')
    <div class="container properties_div_main">
        <div class="col-lg-12 mt-5 mb-5">
            <div class="row">
                @if (count($properties) > 0)
                    @foreach ($properties as $property)
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12 mb-3">
                            <div class="card">
                                <img class="card-img-top img-fluid" src="{{asset($property->image)}}" alt="{{$property->name}}">
                                <div class="card-body">
                                    <h3 class="card-title">{{$property->name}}</h3>
                                    <p class="card-text">{!! Str::limit($property->description, 50) !!}</p>
                                </div>
                                <div class="invest_btn" style="margin: 10px">
                                    @if (Auth::check())
                                        @php
                                            $alreadyInvested = false;
                                        @endphp
    
                                        @foreach($property->investment as $ins)
                                            @if ($ins->user_id == Auth()->user()->id)
                                                @php
                                                    $alreadyInvested = true;
                                                @endphp
                                                @break
                                            @endif
                                        @endforeach
    
                                        @if ($alreadyInvested)
                                        <p>Already invested <strong>${{$ins->amount}}</strong> in this property.</p>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#investMoreModal{{ $property->id }}">
                                            Want to invest more 
                                        </button>
                                        @else
                                            @if (Auth()->user()->email != config('services.admin.email'))
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $property->id }}">
                                                    Invest
                                                </button>
                                            @endif
                                        @endif
                                        @else
                                        {{-- <a href="{{route('login')}}?custom_data={{url()->current()}}">Login</a> --}}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="exampleModal{{$property->id}}" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Do you want to invest in {{$property->name}}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{route('invest_property')}}" method="post">
                                        @csrf
                                    <div class="modal-body">
                                        <p>
                                            {{$property->description}}
                                        </p>
                                        <div class="form-group input-group">
                                            <input type="number" class="form-control amount invest_amount" name="amount" placeholder="Enter Amount">
                                            <div class="input-group-append">
                                                <span class="input-group-text">$</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Quit</button>
                                        <!-- <button type="button" class="btn btn-primary">Yes, exit</button> -->
                                        
                                            <input type="hidden" name="property_id" value="{{$property->id}}">
                                            <button type="submit" class="btn btn-primary invest_btn_popup" disabled>Invest</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="investMoreModal{{$property->id}}" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Do you want to invest in {{$property->name}} more</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{route('invest_property_more')}}" method="post">
                                        @csrf
                                        @method("PUT")
                                        <input type="hidden" name="user_id" value="{{Auth::check() ? Auth()->user()->id : ''}}">
                                        <input type="hidden" name="property_id" value="{{$property->id}}">
                                    <div class="modal-body">
                                        <p>
                                            {{$property->description}}
                                        </p>
                                        <div class="form-group input-group">
                                            <input type="number" class="form-control amount invest_amount_more" name="amount" placeholder="Enter Amount">
                                            <div class="input-group-append">
                                                <span class="input-group-text">$</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Quit</button>
                                        <button type="submit" class="btn btn-primary invest_btn_popup_more">Invest</button>
                                    </div>
                                </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <h2>No properties!</h2>
                @endif
            </div>
        </div>
    </div>
    
@endsection
@section('js')
<script>
    // Get a reference to the input element
    var amountInputs = document.querySelectorAll(".amount");

    // Add an event listener for the input event
    amountInputs.forEach(function(amountInput) {
        amountInput.addEventListener("input", function() {
            var value = parseFloat(amountInput.value);

            if (isNaN(value) || value < 0) {
                // If the value is not a number or is negative, set the input value to an empty string
                amountInput.value = "";
            }
        });
    })

    const investAmount = document.querySelector('.invest_amount');
    const investBtn = document.querySelector('.invest_btn_popup');
    const investAmountMore = document.querySelector('.invest_amount_more');
    const investBtnMore = document.querySelector('.invest_btn_popup_more');
    investAmount.onkeyup = () => {
        if (investAmount.value < 5000) {
            investBtn.setAttribute('disabled',true);
        } else {
            investBtn.removeAttribute('disabled');
        }
    }
</script>
@endsection