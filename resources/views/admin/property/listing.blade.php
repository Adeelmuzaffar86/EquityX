@extends('admin.layout.app');
@section('css')
<link rel="stylesheet" href="{{ asset('admin/vendor/bootstrap/css/bootstrap.min.css')}}">
<link href="{{ asset('admin/vendor/fonts/circular-std/style.css')}}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('admin/libs/css/style.css')}}">
<link rel="stylesheet" href="{{ asset('admin/vendor/fonts/fontawesome/css/fontawesome-all.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('admin/vendor/datatables/css/dataTables.bootstrap4.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('admin/vendor/datatables/css/buttons.bootstrap4.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('admin/vendor/datatables/css/select.bootstrap4.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('admin/vendor/datatables/css/fixedHeader.bootstrap4.css')}}">
@endsection
@section('content')
<div class="container-fluid  dashboard-content">
    <!-- ============================================================== -->
    <!-- pageheader -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <h2 class="pageheader-title">Properties</h2>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- end pageheader -->
    <!-- ============================================================== -->
    <div class="row">
        <!-- ============================================================== -->
        <!-- basic table  -->
        <!-- ============================================================== -->
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered first">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Image</th>
                                    <th>Details</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($properties) > 0)
                                    @foreach ($properties as $key => $property)
                                        <tr>
                                            <td>{{$key + 1}}</td>
                                            <td>{{$property->name}}</td>
                                            <td>{!! Str::limit($property->description, 30) !!}</td>
                                            <td>${{$property->price}}</td>
                                            <td>
                                            <img src="{{ asset($property->image)}}" width="30" alt="{{$property->name}}">
                                        </td>
                                        <td>
                                            <a href="{{route('details_property',['id' => $property->id])}}" class="btn btn-info">Details</a>
                                        </td>
                                        <td>
                                            <a href="{{route('edit_property',['id' => $property->id])}}" class="btn btn-info">Edit</a>
                                        </td>
                                        <td>
                                            <a href="{{route('delete_property',['id' => $property->id])}}" class="btn btn-danger delete-link">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- end basic table  -->
        <!-- ============================================================== -->
    </div>
</div>
@endsection
@section('js')
<script src="{{ asset('admin/vendor/jquery/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.js') }}"></script>
<script src="{{ asset('admin/vendor/slimscroll/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('admin/vendor/multi-select/js/jquery.multi-select.js') }}"></script>
<script src="{{ asset('admin/libs/js/main-js.js') }}"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('admin/vendor/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="{{ asset('admin/vendor/datatables/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin/vendor/datatables/js/data-table.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.0.4/js/dataTables.rowGroup.min.js"></script>
<script src="https://cdn.datatables.net/select/1.2.7/js/dataTables.select.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.1.5/js/dataTables.fixedHeader.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteLinks = document.querySelectorAll('.delete-link');
        
        deleteLinks.forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault(); // Prevent the default link behavior

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to the delete route when confirmed
                        window.location.href = link.getAttribute('href');
                    }
                });
            });
        });
    });
</script>
@endsection