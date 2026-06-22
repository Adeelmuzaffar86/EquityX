@extends('admin.layout.app')
@section('css')
<link rel="stylesheet" href="{{ asset('admin/vendor/bootstrap/css/bootstrap.min.css')}}">
    <link href="{{ asset('admin/vendor/fonts/circular-std/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/libs/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/fontawesome/css/fontawesome-all.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/datepicker/tempusdominus-bootstrap-4.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/inputmask/css/inputmask.css')}}">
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
        <div class="col-xl-12">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="page-header" id="top">
                        <h2 class="pageheader-title">Edit Property </h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{route('edit_property_post',['id' => $property->id])}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method("PUT")
                                <div class="form-group">
                                    <label for="inputText3" class="col-form-label">Name</label>
                                    <input id="inputText3" type="text" name="name" value="{{$property->name}}" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="inputText3" class="col-form-label">Description</label>
                                    <textarea name="description" class="form-control" cols="30" rows="2">{{ $property->description }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="inputText3" class="col-form-label">Price</label>
                                    <input id="inputText3" type="number" name="price" id="price" value="{{$property->price}}" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="inputText3" class="col-form-label">Image</label>
                                    <input id="inputText3" type="file" name="image" class="form-control">
                                </div>
                                <div class="imageOutput mb-3">
                                    <img src="{{ asset($property->image)}}" width="50" alt="{{$property->name}}">
                                </div>
                                
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Update</button>
                                </div>
                            </form>
                        </div>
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
    <script src="{{ asset('admin/libs/js/main-js.js')}}"></script>
    <script src="{{ asset('admin/vendor/inputmask/js/jquery.inputmask.bundle.js')}}"></script>
    <script>
        // Get a reference to the input element
        var priceInput = document.getElementById("price");
    
        // Add an event listener for the input event
        priceInput.addEventListener("input", function() {
            var value = parseFloat(priceInput.value);
    
            if (isNaN(value) || value < 0) {
                // If the value is not a number or is negative, set the input value to an empty string
                priceInput.value = "";
            }
        });
    </script>
@endsection