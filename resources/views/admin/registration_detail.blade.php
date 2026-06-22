@extends('admin.layout.app')
@section('css')
<link rel="stylesheet" href="{{ asset('admin/vendor/bootstrap/css/bootstrap.min.css')}}">
    <link href="{{ asset('admin/vendor/fonts/circular-std/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/libs/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/fontawesome/css/fontawesome-all.css')}}">
    <style>
        td{
            width: 50%;
        }
        tr td:nth-child(1){
            color:black;
        }
    </style>
@endsection
@section('content')
            <div class="container-fluid  dashboard-content">
                <!-- ============================================================== -->
                <!-- pageheader -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="page-header">
                            <h2 class="pageheader-title">Details </h2>
                        </div>
                    </div>
                </div>
                    <div class="row">
                        <!-- ============================================================== -->
                        <!-- bordered table -->
                        <!-- ============================================================== -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        {{-- <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">First</th>
                                                <th scope="col">Last</th>
                                                <th scope="col">Handle</th>
                                            </tr>
                                        </thead> --}}
                                        <tbody>
                                            @if($user_detail)
                                                <tr>
                                                    <td>First Name</td>
                                                    <td>{{$user_detail->user_info->first_name}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Last Name</td>
                                                    <td>{{$user_detail->user_info->last_name}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Email</td>
                                                    <td>{{$user_detail->user_info->user->email}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Kind Of Account</td>
                                                    <td>{{$user_detail->user_info->account}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Primary Reason To Invest In EquityX</td>
                                                    <td>{{$user_detail->user_info->primary_reason_interested_in_equityx}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Invest Per Year</td>
                                                    <td>{{$user_detail->user_info->invest_per_year}}</td>
                                                </tr>
                                                <tr>
                                                    <td>How long do you plan to hold your EquityX investment?</td>
                                                    <td>{{$user_detail->user_info->how_long_invest}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Which best describes your investing style?</td>
                                                    <td>{{$user_detail->user_info->investing_style}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Based on your answers, we recommend the supplemental income plan for you.</td>
                                                    <td>{{$user_detail->user_info->income_plan}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Country Of Citizenship</td>
                                                    <td>{{$user_detail->user_info->country_citizenship}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Country Of Residence</td>
                                                    <td>{{$user_detail->user_info->country_residence}}</td>
                                                </tr>
                                                <tr>
                                                    <td>What type of account would you like to open?</td>
                                                    <td>{{$user_detail->user_info->account_type}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Address Line 1</td>
                                                    <td>{{$user_detail->user_info->address_line_one}}</td>
                                                </tr>
                                                {{-- <tr>
                                                    <td>Address Line 2</td>
                                                    <td>{{$user_detail->user_info->address_line_two}}</td>
                                                </tr> --}}
                                                <tr>
                                                    <td>City</td>
                                                    <td>{{$user_detail->user_info->city}}</td>
                                                </tr>
                                                <tr>
                                                    <td>State</td>
                                                    <td>{{$user_detail->user_info->state}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Zip Code</td>
                                                    <td>{{$user_detail->user_info->zip_code}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Phone Number</td>
                                                    <td>{{$user_detail->user_info->phone_number}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Social Security Number</td>
                                                    <td>{{$user_detail->user_info->ssn}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Date Of Birth</td>
                                                    <td>{{$user_detail->user_info->date_birth}}</td>
                                                </tr>
                                                <tr>
                                                    <td>How much would you like to invest?</td>
                                                    <td>{{$user_detail->user_info->amount_invest}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Investment Days</td>
                                                    <td>{{$user_detail->user_info->investment_days}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Start Date</td>
                                                    <td>{{$user_detail->user_info->start_date ? $user_detail->user_info->start_date : '---'}}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
               
            </div>
            @endsection
            @section('js')
    <script src="{{ asset('admin/vendor/jquery/jquery-3.3.1.min.js')}}"></script>
    <script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.js')}}"></script>
    <script src="{{ asset('admin/vendor/slimscroll/jquery.slimscroll.js')}}"></script>
    <script src="{{ asset('admin/vendor/custom-js/jquery.multi-select.html')}}"></script>
    <script src="{{ asset('admin/libs/js/main-js.js')}}"></script>
    @endsection