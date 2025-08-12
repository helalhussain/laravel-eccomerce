<x-admin.modal
    :title="isset($stock) ? 'Update stock' : 'Add New stock'"
    :action="isset($stock) ? route('admin.stock.update', $stock->id) : route('admin.stock.store')"
    :button="isset($stock) ? 'Update' : 'Submit'"
>
    @isset($stock)
        @method('PUT')
    @endisset

    <x-admin.form-group label="name" id="searchProductStock" placeholder="Search product name..." :value="$stock->name ?? ''" />
    <x-admin.form-group label="quantity" placeholder="Enter quantity code" :value="$stock->quantity ?? ''" />

</x-admin.modal>

{{-- <script src="https://code.jquery.com/jquery-3.7.0.min.js"
integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    </script>
@push('js')
<script>
            $(document).ready(function(){
                $('#btnSubmit').prop("disabled",true);
                $("#searchProductStock").on('keyup',function(){
                    var value = $('#searchProductStock').val();
                    alert('Ok');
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
@endpush --}}
