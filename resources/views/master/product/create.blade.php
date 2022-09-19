@extends('admin.default')

@section('page-header')
    Produk 
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('master.item_products.index') }}">Master Produk</a></li>
        <li class="breadcrumb-item active" aria-current="page">Create</li>
    </ol>
@endsection

@section('content')

	<div class="row mB-40">

        <div class="col-sm-12">
            <div class="bgc-white p-20 bd">
                @include('master.menulogistik')
                <h6><a class="float-left" href="{{ route('master.item_products.index') }}"><i class="ti-arrow-left mR-10"></i></a> Produks</h6>
                <hr class="mB-30">
                <div class="alert alert-info mb-5">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <strong>INFORMASI</strong> Mohon perhatikan pada saat Pembuatan Master Produk, sistem akan memberikan informasi Master product dengan nama yang mirip. <br>
                </div>

                {!! Form::open(['method' => 'POST', 'route' => ['master.item_products.store']]) !!}

                    <div class="form-group row">
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-right">Nama Produk <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            {!! Form::text('name', old('name'), ['class' => 'form-control', 'placeholder' => '', 'required' => '', 'id'=>'productName']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('name'))
                                <p class="help-block">
                                    {{ $errors->first('name') }}
                                </p>
                            @endif
                            <div class="productList" style="display:none">
                                <div id="productList"> </div>
                            </div>
                        </div>
                    </div>
               
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-right">  </label>
                        <div class="col-sm-4">
                            <label>Kategori<span class="text-danger">*</span></label>
                            {!! Form::select('item_id', $item, old('item_id'), ['class' => 'form-control select2 item', 'required' => '']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('item_id'))
                                <p class="help-block">
                                    {{ $errors->first('item_id') }}
                                </p>
                            @endif
                        </div>
                        <div class="col-sm-4">
                            <label>Part Number<span class="text-danger">*</span></label>
                            {!! Form::text('part_number', old('part_number'), ['class' => 'form-control', 'placeholder' => '']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('part_number'))
                                <p class="help-block">
                                    {{ $errors->first('part_number') }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-right"></label>
                        <div class="col-sm-4">
                            <label> Brand </label>
                            {!! Form::select('brand_id', $brand, old('brand_id'), ['class' => 'form-control select2','id' => 'merk']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('brand_id'))
                            <p class="help-block">
                                {{ $errors->first('brand_id') }}
                            </p>
                            @endif
                        </div>
                        <div class="col-sm-4">
                            <label> Satuan <span class="text-danger">*</span> </label>
                            {!! Form::select('measure_id', $measure, old('measure_id'), ['class' => 'form-control select2 measure', 'required' => '']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('measure_id'))
                            <p class="help-block">
                                {{ $errors->first('measure_id') }}
                            </p>
                            @endif
                        </div>
                    </div>


                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-right">Deskripsi</label>
                        <div class="col-sm-8">
                            {!! Form::textarea('description', old('description'), ['class' => 'form-control', 'rows' => 3, 'placeholder' => '']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('description'))
                                <p class="help-block">
                                    {{ $errors->first('description') }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-right"></label>
                        <div class="col-sm-8">
	                        <a href="{{ route('master.item_products.index') }}" class="btn btn-light text-uppercase fsz-sm fw-600">{{ trans('app.cancel_button') }}</a>
                            {!! Form::submit(trans('global.app_save'), ['class' => 'btn btn-danger text-uppercase fsz-sm fw-600']) !!}
                        </div>
                    </div>

                {!! Form::close() !!}       
            </div>  
        </div>
    </div>
        
@endsection

@section('js')
    <script>
        $(document).ready(function() {

            $('#merk').select2({
                allowClear: true,
                placeholder: "Silahkan pilih"
            });

            $('.measure').select2({
                allowClear: true,
                placeholder: "Silahkan pilih"
            });

            var $item = $('.item');
            var $category = $(".category");

            $item.select2({
                placeholder: "Silahkan pilih..."
            }).on('change', function() {
                $.ajax({
                    url:"/master/get_category/" + $item.val(), // if you say $(this) here it will refer to the ajax call not $('.item')
                    type:'GET',
                    success:function(data) {
                        $category.empty();
                        $.each(data, function(value, key) {
                            $category.append($("<option></option>").attr("value", value).text(key)); // name refers to the objects value when you do you ->lists('name', 'id') in laravel
                        });
                        $category.select2(); //reload the list and select the first option
                    }
                });
            });

            var wrapper = $(".advancedWrapper");
            var i = 0;
            $(document).on("click", ".add", function(e) {
                e.preventDefault();
                i++;
                $(wrapper).append('<tr>' + 
                '<td>' +
                '<div class="input-group"> <input class="form-control" name="type[]"> <div class="input-group-append"><button class="btn btn-danger remove float-right" ><i class="ti-trash"></i></button></div>' +
                ' </div></td>' + 
                '</tr>'); 
            });


            $(document).on("click", ".remove", function() {
                $(this).parents("tr").remove();
            });

            $('#productName').on('keyup', function(){
                var productName  = $('#productName').val();

                $.ajax({
                    url: "{{ route('master.get_product') }}_name?q=" + productName, 
                    type: 'GET',
                    cache: false,
                    success: function(data){ 
                        if(data != 'null'){
                            $('.productList').show();
                            $('#productList').html(data);
                        }else{
                            $('.productList').hide();
                            $('#productList').html('');
                        }
                    }
                });
            });


        });
    </script>
@stop
