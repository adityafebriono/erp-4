@extends('admin.default')

@section('page-header')
    Inventory <small>{{ trans('app.update_item') }}</small>
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
@endsection


@section('content')
<div class="row mB-40">


	<div class="col-sm-12">
        <div class="bgc-white p-30 bd">
            <h6><a class="float-left" href="{{ route('logistic.inventory.index') }}"><i class="ti-arrow-left mR-10"></i></a> Inventory</h6>
            <hr class="mB-30">
            {!! Form::model($inventory, [
                    'route' => ['logistic.inventory.update', $inventory->id],
					'method' => 'put'
				])
			!!}
                <div class="row">
                    <label class="col-sm-3 text-right">Produk Name </label>
                    <div class="col-sm-6">: {{ $inventory->productCode }} - {{ $inventory->productName }}
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-3 text-right">Part Number </label>
                    <div class="col-sm-4">: {{ $inventory->productPartNumber }}</div>
                </div>
                <div class="row">
                    <label class="col-sm-3 text-right">Lokasi Warehouse </label>
                    <div class="col-sm-4">: {{ $inventory->location }}  </div>
                </div>
                <div class="row">
                    <label class="col-sm-3 text-right">Stock </label>
                    <div class="col-sm-2">: {{ $inventory->stock_onhand }} {{ $inventory->unit }}</div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Rak</label>
                    <div class="col-sm-4">
                        <input type="text" value="{{ $inventory->code_rack }}" name="code_rack"  class="form-control">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Setting Stock</label>
                    <div class="col-sm-2">
                         <label>Min</label>
                        <input type="number" value="{{ $inventory->stock_min }}" name="stock_min"  class="form-control">
                    </div>
                    <div class="col-sm-2">
                        <label>Max</label>
                        <input type="number" value="{{ $inventory->stock_max }}" name="stock_max"  class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Tipe Inventory</label>
                    <div class="col-sm-4">
                        {!! Form::select('kind', $kind, old('kind'), ['class' => 'form-control select2', 'required' => '','id'=>'kind']) !!}
                        @if($inventory->kind == 'Dead Stock')
                            <textarea name="notes" class="form-control" id="notes" placeholder="Deskripsi Dead stock">{{ $inventory->notes }}</textarea>
                        @else
                            <textarea name="notes" class="form-control" id="notes" style="display:none" placeholder="Deskripsi Dead stock"></textarea>
                        @endif
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Harga Satuan <br>
                    <small>Berdasarkan PO </small></label>
                    <div class="col-sm-4">
                        <input type="text" value="{{ $inventory->price }}" name="price"  class="form-control currency">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Status <span class="text-danger">*</span></label>
                    <div class="col-sm-6">
                        <input type="checkbox" name="status" class="switch switch-info" id="status" value="{{ $inventory->status or '0'}}">
                        <p class="help-block"></p>
                        @if($errors->has('status'))
                            <p class="help-block">
                                {{ $errors->first('status') }}
                            </p>
                        @endif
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
            if($('#status').val()=='1'){
                $('#status').attr('checked','checked').iCheck('update');
            }
            $('#status').on('ifChecked', function(){
                $("#status" ).attr('value', '1');
            });
            $('#status').on('ifUnchecked', function(){
                $("#status" ).attr('value', '0');
            });

            $('#kind').select2().on('change', function() {
                if($('#kind').val() == 'Dead Stock'){
                    $("#notes").show();
                }else{
                    $("#notes").hide();
                }
            });

            var $item = $('.item');
            var $category = $(".category");

            $item.select2().on('change', function() {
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

         $('.currency').inputmask({ 'alias': 'decimal', 'groupSeparator': ',', 'autoGroup': true, 'digits': 2, 'digitsOptional': false, 'placeholder': '0.00'});

        });
    </script>
@stop