@extends('layout.app')
@section('page_name')
    Property Detail
@endsection
@section('css')
    <style>
        .property_detail_div{
            box-shadow: 1px 1px 20px #dddddd; 
            padding: 20px;
            max-width: 800px;
        }
        .heading{
            font-family: 'Font Awesome';
        }
        .btn-info{
            color: white !important;
            border: none !important;
        }
        .image img{
            width: 100%;
        }
        .heading,.price{
            font-family: 'Font Awesome';
        }
        .description{
            font-family: sans-serif;
        }
    </style>
@endsection
@section('content')
    <div class="container property_detail_div mt-5 mb-5">
        <div class="row">
            <div class="image">
                <img src="{{ asset($property->image)}}" alt="{{$property->name}}">
            </div>
            <div class="heading mt-3">
                <h2>{{$property->name}}</h2>
            </div>
            <div class="description">
                <p>{{$property->description}}</p>
            </div>
            <div class="price">
                <h4>Current Price: ${{$property->price}}</h4>
            </div>
            <div class="edited_time">
                <p>Last updated {{$property->updated_at->diffForHumans()}}</p>
            </div>
        </div>
    </div>
@endsection