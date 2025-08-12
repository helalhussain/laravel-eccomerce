
@extends('layouts.admin.app')
@section('content')

 <x-admin.top pageName="Stock">
    {{-- <a href="{{ route('admin.stock.create') }}" class="btn btn-success">Add Stock</a> --}}
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#myModal">Add Stock</button>
    <!-- sample modal content -->
    <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mt-0" id="myModalLabel">Add Stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                        <div class="modal-body">
                        <form id="updateForm">
                            <div class="mb-3">
                                <h5 for="name" class="col-form-label">Search product</h5>
                                <input type="text" id="searchProductStock" value="{{ old('name') }}" 
                                name="name" class="form-control @error('name')
                                    is-invalid @enderror" placeholder="Search..."/>
                                    <span class="text-danger nameError"></span>
                                <div id="product_list"></div>
                            </div>

                            <div class="mb-3">
                                <h5 for="recipient-name" class="col-form-label">Quantity</h5>
                                <input type="text" class="form-control" name="quantity" id="quantity" placeholder="Quantity">
                                <span class="text-danger quantityError"></span>
                            </div>
                        </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                            <button type="submit" onclick="addStock()" class="btn btn-primary">Save</button>
                        </div>
                       
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal --> 
  
 </x-admin.top>

        <x-admin.table pageTitle="Stock" :headers="['No','Product name','Quantity','Action']">

            @foreach ($stocks as $key=>$stock)
            <tr>
                <x-admin.td>{{ $key+1 }}</x-admin.td>
                <x-admin.td>{{ $stock->product->title }}</x-admin.td>
                <x-admin.td>{{ $stock->quantity }}</x-admin.td>       
                <x-admin.td>
                    <a onclick="confirmation(event)" href="{{ route('admin.deleteStock',$stock->id) }}" class="btn btn-outline-danger btn-sm edit" title="Edit">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </x-admin.td>
            </tr>
            @endforeach
        </x-admin.table>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"
integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
     <!----Search product start------------>
        <script>
            $(document).ready(function(){
                // $('#btnSubmit').prop("disabled",true);
                $("#searchProductStock").on('keyup',function(){
                    var value = $(this).val();
                    $.ajax({
                        url:"{{ route('admin.stock.index') }}",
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
  <!----Search product end------------>
  <!----Store stock start------------>
  <script>
    function clearStockData(){
                   $('#name').val('');
                   $('#quantity').val('');
                   $('.nameError').text('');
                   $('.quantityError').text('');
                     $('#myModal').modal('hide');
                     $('tbody').html("");
                   //  $('#updateForm')[0].reset();
                    $('.table').load(location.href+' .table');
    }
   
    function addStock(){
         var name=  $('#name').val();
          var quantity = $('#quantity').val();
         
         
           $.ajax({
               type:"POST",
               dataType:"json",
               data:{
                   "_token":"{{ csrf_token() }}",
                   name:name,
                   quantity:quantity
               },
               url:"{{ route('admin.stock.store') }}",
               success:function(data){
                   clearStockData();
               }
               ,error:function(error){
                    $('.nameError').text(error.responseJSON.errors.name);
                    $('.quantityError').text(error.responseJSON.errors.quantity);
   
               }
           });
       }
   </script>
  <!----Store stock end------------>

 <x-admin.confirmation />
@endsection