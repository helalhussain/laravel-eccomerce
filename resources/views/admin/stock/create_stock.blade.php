<!doctype html>
<html lang="en">

<head>

    
    <meta charset="utf-8" />
    <title>Dashboard | Morvin - Admin & Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesdesign" name="author" />
    <!--Ajax-------->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin/assets/images/favicon.ico') }}">

    <!-- plugin css -->
    <link href="{{ asset('admin/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css') }}" rel="stylesheet" type="text/css" />

    <!-- Bootstrap Css -->
    <link href="{{ asset('admin/assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('admin/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('admin/assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />

    <link href="{{ asset('admin/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css') }}" />
    <link href="{{ asset('admin/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css') }}" />
    <!-- Responsive datatable examples -->
    <link href="{{ asset('admin/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css') }}" /> 

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>

    @extends('layouts.admin.app')
    @section('content')

     <x-admin.top pageName="Stock">
        <a href="{{ route('admin.stock.index') }}" class="btn btn-success">Stock</a>
     </x-admin.top>
    
      <div class="row">
        <div class="col-xl-6 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Add a new Stock</h4>
                    <x-admin.error />
                    <form class="custom-validation" action="{{ route('admin.stock.store') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label>Search product</label>
                            <input type="text" id="searchProductStock" value="{{ old('name') }}" 
                            name="name" class="form-control @error('name')
                                is-invalid @enderror" placeholder="Search product ..."/>
                                @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <div id="product_list">
                              
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Quantity</label>
                            <input type="text" value="{{ old('quantity') }}" name="quantity" class="form-control @error('quantity')
                                is-invalid @enderror" placeholder="Quantity"/>
                                @error('quantity')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            
                        </div>

                        <div class="mb-0">
                            <div>
                                <button id="btnSubmit" type="submit" class="btn btn-primary waves-effect waves-light me-1">
                                    Add
                                </button>
                                <a href="{{ route('admin.stock.index') }}"  class="btn btn-secondary waves-effect">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                    <!-- end form -->
                </div>
            </div>
        </div> <!-- end col -->


    </div> <!-- end row -->

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"
    integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <script>
        $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    </script>

    <script>
        $(document).ready(function(){
            // $('#btnSubmit').prop("disabled",true);
            $("#searchProductStock").on('keyup',function(){
                var value = $(this).val();
                $.ajax({
                    url:"{{ route('admin.stock.create') }}",
                    type:'GET',
                    data:{'name':value},
                    success:function(data){   
                        $("#product_list").html(data);
                    }
                });
            });
            $(document).on('click','#select_product',function(){
                var value = $(this).text();
                $('#searchProductStock').val(value);
                $("#product_list").html("");
            })
        });
    </script>

    @endsection

    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/node-waves/waves.min.js') }}"></script>

    <!-- apexcharts -->
    <script src="{{ asset('admin/assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Plugins js-->
    <script src="{{ asset('assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js') }}"></script>

    <script src="{{ asset('admin/assets/js/pages/dashboard.init.js') }}"></script>

   
    <script src="{{ asset('admin/assets/js/app.js') }}"></script>



        <!-- JAVASCRIPT use for table-page -->
        <script src="{{ asset('admin/assets/libs/jquery/jquery.min.js')}}"></script>
        <script src="{{ asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{ asset('admin/assets/libs/metismenu/metisMenu.min.js')}}"></script>
        <script src="{{ asset('admin/assets/libs/simplebar/simplebar.min.js')}}"></script>
        <script src="{{ asset('admin/assets/libs/node-waves/waves.min.js')}}"></script>

         <!-- Required datatable js -->
         <script src="{{ asset('admin/assets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
         <!-- Buttons examples -->
         <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/jszip/jszip.min.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/pdfmake/build/pdfmake.min.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/pdfmake/build/vfs_fonts.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/buttons.html5.min.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/buttons.print.min.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js')}}"></script>
         <!-- Responsive examples -->
         <script src="{{ asset('admin/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
         <script src="{{ asset('admin/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js')}}"></script>
          <!-- Datatable init js -->
        <script src="{{ asset('admin/assets/js/pages/datatables.init.js')}}"></script>   

<!----UiModel page-------------->
        {{-- <script src="{{ asset('admin/assets/libs/jquery/jquery.min.js') }}"></script> --}}
        <script src="{{ asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('admin/assets/libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('admin/assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('admin/assets/libs/node-waves/waves.min.js') }}"></script>

  <!-----Sweet alert CDN---->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
 crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>

</html>

