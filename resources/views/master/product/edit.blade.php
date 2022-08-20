@extends('admin.default')

@section('page-header')
    Produk
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('master.item_products.index') }}">Product</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
@endsection


@section('content')
<div class="row mB-40">
	<div class="col-sm-12">
        <div class="bgc-white p-30 bd">
            @include('master.menulogistik')
            <h6><a class="float-left" href="{{ route('master.item_products.index') }}"><i class="ti-arrow-left mR-10"></i></a> Produk</h6>
            <hr class="mB-30">
            {!! Form::model($product, [
                    'route' => ['master.item_products.update', $product->id],
					'method' => 'put', 
					'files' => true
				])
			!!}
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Kode Produk</label>
                    <div class="col-sm-3">
                        <input value="{{ $product->code }}" readonly class="form-control">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label text-right">Nama Produk<span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                        {!! Form::text('name', old('name'), ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
                        <p class="help-block"></p>
                        @if($errors->has('name'))
                            <p class="help-block">
                                {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-right"> </label>
                        <div class="col-sm-4">
                            <label>Kategori<span class="text-danger">*</span></label>
                            {!! Form::select('item_id', $item, $product->item_id, ['class' => 'form-control select2 item', 'required' => '']) !!}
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
                            {!! Form::select('brand_id', $brand, old('brand_id'), ['class' => 'form-control select2','id' =>'merk']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('brand_id'))
                            <p class="help-block">
                                {{ $errors->first('brand_id') }}
                            </p>
                            @endif
                        </div>
                        <div class="col-sm-4">
                            <label> Satuan <span class="text-danger">*</span> </label>
                            {!! Form::select('measure_id', $measure, old('measure_id'), ['class' => 'form-control measure', 'required' => '']) !!}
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
                    <label class="col-sm-3 col-form-label text-right">Status <span class="text-danger">*</span></label>
                    <div class="col-sm-6">
                        <input type="checkbox" name="status" class="switch switch-info" id="status" value="{{ $product->status or '0'}}">
                        <p class="help-block"></p>
                        @if($errors->has('status'))
                            <p class="help-block">
                                {{ $errors->first('status') }}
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
	
@stop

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

            if($('#status').val()=='1'){
                $('#status').attr('checked','checked').iCheck('update');
            }
            $('#status').on('ifChecked', function(){
                $("#status" ).attr('value', '1');
            });
            $('#status').on('ifUnchecked', function(){
                $("#status" ).attr('value', '0');
            });


        });
    </script>
@stop