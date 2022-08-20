@extends('admin.default')

@section('page-header')
   Inventory
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item active" aria-current="page">Create</li>
    </ol>
@endsection


@section('content')
<div class="row mB-40">


	<div class="col-sm-12">
        <div class="bgc-white p-30 bd">
            <h6><a class="float-left" href="{{ route('logistic.inventory.index') }}"><i class="ti-arrow-left mR-10"></i></a> Inventory</h6>
            <hr class="mB-30">
                {!! Form::open(['method' => 'POST', 'route' => ['logistic.inventory.store'], 'files' => true]) !!}
                
   

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Nama Produk<span class="text-danger">*</span></label>
                    <div class="col-sm-6">
                        <small>Nama Produk [Part Number] [Kode] [Tipe]</small>
                        <select name="product_id"  class="form-control select2 product mB-5" id="product_id"></select>
                        <span class="masteritem"></span><span class="mastercategory"></span>
                        <p><span class="text-info mb-2" id="filter">Filter</span></p>
                        <div id="filter-form" style="display:none">
                            <span class="text-default float-right mb-2" id="filter-hide"><i class="ti-close"></i></span>
                            {!! Form::select('pid', $item, null , ['class' => 'form-control select2 item mB-5', 'id'=>'item_id']) !!}
                            <select name="category_id" class="form-control select2 category mB-5" id="category_id"></select>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Location Warehouse<span class="text-danger">*</span></label>
                    <div class="col-sm-4">

                        @if(isAdministrator() || isAdministratorCompany() || isLocationAdministrator() ||  isEmployeeAdministrator() )
                            {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2', 'required' => '','id'=>'location_id']) !!}
                        @elseif(isAdministratorLocation())
                            <input type="text" readonly class="form-control" value="{{ getDataByID('locations',Auth::user()->location_id )->name }}">
                            <input type="hidden" name="location_id" id="location_id" value="{{ Auth::user()->location_id }}">
                        @else
                            <input type="text" readonly class="form-control" value="{{ getDataByID('locations',Auth::user()->location_id)->name }}">
                            <input type="hidden" name="location_id" id="location_id" value="{{Auth::user()->location_id}}">
                        @endif
                        <p class="help-block"></p>
                        @if($errors->has('location_id'))
                            <p class="help-block">
                                {{ $errors->first('location_id') }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Rak</label>
                    <div class="col-sm-4">
                        <input type="text" value="{{ old('code_rack') }}" name="code_rack"  class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Setting Stock</label>
                    <div class="col-sm-2">
                         <label>Stock Onhand (Awal)<span class="text-danger">*</span></label>
                         <input type="number" value="{{ old('stock_onhand') }}" name="stock_onhand"  class="form-control" required>
                    </div>
                    <div class="col-sm-2">
                         <label>Min</label>
                        <input type="number" value="{{ old('stock_min') }}" name="stock_min"  class="form-control">
                    </div>
                    <div class="col-sm-2">
                        <label>Max</label>
                        <input type="number" value="{{ old('stock_max') }}" name="stock_max"  class="form-control">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Tipe Inventory</label>
                    <div class="col-sm-4">
                        {!! Form::select('kind', $kind, old('kind'), ['class' => 'form-control select2', 'required' => '','id'=>'kind']) !!}
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Harga Satuan <br>
                    <small>Berdasarkan PO </small></label>
                    <div class="col-sm-4">
                        <input type="text" value="0" name="price"  class="form-control  currency">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Catatan <br>
                    <small>Catatan akan dimasukan ke dalam history Mutasi</small></label>
                    <div class="col-sm-4">
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                </div>


                <hr class="mt-5">
                
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right"></label>
                    <div class="col-sm-8">
                        <a href="{{ route('logistic.inventory.index') }}" class="btn btn-light text-uppercase fsz-sm fw-600">{{ trans('app.cancel_button') }}</a>
                        {!! Form::submit(trans('global.app_save'), ['class' => 'btn btn-danger text-uppercase fsz-sm fw-600']) !!}
                    </div>
                </div>
				
			{!! Form::close() !!}
		</div>  
	</div>
</div>
	
@stop

@section('js')
    <script>
        $(document).ready(function() {
            
        var $item   = $('.item');
        var $category = $(".category");
        var $product = $(".product");
        var $type   = $(".type");
        $type.next(".select2-container").hide();


        $('#filter').click(function() {
            $('#filter-form').show();
        });

        $('#filter-hide').click(function() {
            $('#filter-form').hide();
            $category.empty();
            $category.select2({placeholder: "Silahkan Pilih Kategori...",});
            $item.val('').trigger('change');
        });

        $('.currency').inputmask({ 'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0.00'});

        $item.select2({
            placeholder: "Silahkan Pilih Master Item...",
            allowClear: true
        }).on('change', function() {
            $('#input_qty').val('');
            $('#preview_qty').text('');
            $.ajax({
                url:"/master/get_category/" + $item.val(), // if you say $(this) here it will refer to the ajax call not $('.item')
                type:'GET',
                success:function(data) {
                    $category.empty();
					$category.append($("<option></option>").attr("value", "").text("Silahkan pilih...")); 
                    $.each(data, function(value, key) {
                        $category.append($("<option></option>").attr("value", value).text(key)); // name refers to the objects value when you do you ->lists('name', 'id') in laravel
                    });
                    $category.select2(); //reload the list and select the first option
                }
            });
        });



        $category.select2({
            placeholder: "Silahkan Pilih Kategori...",
            allowClear: true
        }).on('change', function() {
            $('#input_qty').val('');
            $('#preview_qty').text('');
            $('.mastercategory').html("");
            $('.masteritem').html("");
            $product.empty();
            $type.next(".select2-container").hide();
            $product.select2({
                placeholder: 'Cari produk dengan mengetik Nama Produk/Part Number...',
                ajax: {
                    url:"/master/get_product/" + $category.val(),
                    dataType: 'json',
                    delay: 250,
                    processResults: function (data) {
                        return {
                                results:  $.map(data, function (item) {
                                    if(item.part_number === '' || item.part_number == null){
                                        var part_number = "";
                                }else{
                                    var part_number = " [" + item.part_number + "]";
                                }

                                if(item.type === '' || item.type == null){
                                        var type = "";
                                }else{
                                    var type = " [" + item.type + "]";
                                }

                                return {
                                    text: item.name + part_number + " [" + item.code + "]"  + type ,
                                    id: item.id,
                                    category: item.category_id,
                                    type: item.type,
                                    measure: item.measure,
                                    code: item.code,
                                    item: item.item_id
                                }
                            })
                        };
                    },
                    cache: true
                }
            }); 
        });

        $product.select2({
            placeholder: 'Cari produk dengan mengetik Nama Produk/Part Number...',
            minimumInputLength: 3,
            ajax: {
                url:"/master/get_product/" + $category.val(),
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results:  $.map(data, function (item) {
                            if(item.part_number === '' || item.part_number == null){
                                var part_number = "";
                            }else{
                                var part_number = " [" + item.part_number + "]";
                            }

                            if(item.type === '' || item.type == null){
                                var type = "";
                            }else{
                                var type = " [" + item.type + "]";
                            }

                            return {
                                text: item.name + part_number + " [" + item.code + "]"  + type ,
                                id: item.id,
                                category: item.category_id,
                                type: item.type,
                                measure: item.measure,
                                code: item.code,
                                item: item.item_id
                            }
                        })
                    };
                },
                cache: false
            }
        }).on('change', function() {
            $type.next(".select2-container").hide();
            $('.mastercategory').html("");
            $('.masteritem').html("");

            var category = $('.product').select2('data')[0].category;
            var item = $('.product').select2('data')[0].item;
            var code = $('.product').select2('data')[0].code;
            var type = $('.product').select2('data')[0].type;
           
            $.ajax({
                url:"/master/get_item_detail/"+item,
                method: "GET",
                dataType: 'json',
                success:function(data){
                    $('.masteritem').append(data.name);
                }
            });

            $.ajax({
                url:"/master/get_category_detail/"+ category,
                method: "GET",
                dataType: 'json',
                success:function(data){
                    $('.mastercategory').append(" / " + data.name);
                }
            });
          

        });

            

        });
    </script>
@stop