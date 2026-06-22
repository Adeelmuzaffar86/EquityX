@extends('admin.layout.app')
@section('css')
<link rel="stylesheet" href="{{ asset('admin/vendor/bootstrap/css/bootstrap.min.css')}}">
    <link href="{{ asset('admin/vendor/fonts/circular-std/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/libs/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/fonts/fontawesome/css/fontawesome-all.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/vector-map/jqvmap.css')}}">
    <link href="{{ asset('admin/vendor/jvectormap/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/vendor/charts/chartist-bundle/chartist.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/charts/c3charts/c3.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/vendor/charts/morris-bundle/morris.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/vendor/daterangepicker/daterangepicker.css')}}" />
@endsection
@section('content')
<div class="container-fluid dashboard-content">
<!-- ============================================================== -->
<!-- pageheader  -->
<!-- ============================================================== -->
<div class="row">
<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
<div class="page-header">
<h3 class="mb-2">Admin Dashboard </h3>
</div>
<canvas id="myChart"></canvas>
</div>
</div>
</div>
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('admin/vendor/jquery/jquery-3.3.1.min.js')}}"></script>
<!-- bootstap bundle js -->
<script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.js')}}"></script>
<!-- slimscroll js -->
<script src="{{ asset('admin/vendor/slimscroll/jquery.slimscroll.js')}}"></script>
<!-- sparkline js -->
<script src="{{ asset('admin/vendor/charts/sparkline/jquery.sparkline.js')}}"></script>
<!-- dashboard finance js -->
<script src="{{ asset('admin/libs/js/dashboard-finance.js')}}"></script>
<!-- main js -->
<script src="{{ asset('admin/libs/js/main-js.js')}}"></script>
<!-- gauge js -->
<script src="{{ asset('admin/vendor/gauge/gauge.min.js')}}"></script>
<!-- morris js -->
<script src="{{ asset('admin/vendor/charts/morris-bundle/raphael.min.js')}}"></script>
<script src="{{ asset('admin/vendor/charts/morris-bundle/morris.js')}}"></script>
<script src="{{ asset('admin/vendor/charts/morris-bundle/morrisjs.html')}}"></script>
<script>
$(function() {
    $('input[name="daterange"]').daterangepicker({
        opens: 'left'
    }, function(start, end, label) {
        console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
    });
});
const labels = ['January', 'February', 'March', 'April', 'May', 'June', 'July','August','September','October','November','December'];

const data = {
//   labels: labels,
  datasets: [
    {
      label: 'Registrations',
    //   data: [65, 59, 80, 81, 56, 55, 40],
    data: [{{$user_count}}],
      fill: false,
      borderColor: 'rgb(75, 192, 192)',
      tension: 0.1
    },
    {
      label: 'Investments',
    data: [{{$ins_count}}],
    //   data: [45, 10, 60, 70, 40, 35, 55],
      fill: false,
      borderColor: 'rgb(255, 99, 132)',
      tension: 0.1
    }
    // Add more datasets as needed
  ]
};

const config = {
  type: 'line',
  data: data,
};

// Assuming you have a canvas element with id "myChart" in your HTML
const ctx = document.getElementById('myChart').getContext('2d');

// Now you can use this 'config' object to create a Chart.js chart
const myChart = new Chart(ctx, config);
</script>

@endsection