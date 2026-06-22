@extends('admin.layout.app')
@section('css')
<link rel="stylesheet" href="{{ asset('admin/vendor/bootstrap/css/bootstrap.min.css')}}">
    <link href="{{ asset('admin/vendor/fonts/circular-std/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/libs/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/fontawesome/css/fontawesome-all.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css')}}">
@endsection
@section('content')
<div class="container-fluid dashboard-content">
    <div class="row">
        <div class="col-xl-10">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="card">
                    <img class="img-fluid" src="{{ asset($property->image)}}" alt="{{$property->name}}">
                    <div class="card-body">
                        <h3 class="card-title">{{$property->name}}</h3>
                        <p class="card-text">{{$property->description}}</p>
                        <p class="text-muted">Last updated {{$property->updated_at->diffForHumans()}}</p>
                    </div>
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
    <script src='{{ asset('admin/libs/js/main-js.js')}}'></script>
@endsection