@extends('layouts.app')

@section('page-header')
    Surat Pengantar Barang (SPB)
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.spb.index') }}">Surat Pengantar Barang</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
@endsection


@section('content')

<div class="mB-40">
		{!! Form::model($spb, [
				'action' => ['Logistic\SpbController@update', $spb->id],
				'method' => 'put', 
				'class' => 'form-horizontal mt-3',
				'id' => 'form-spb'
			])
		!!}
            <input type="hidden" name="location_id" value="{{ $spb->location_id }}">

            <div class="bgc-white p-30 bd">

            <h6><a class="float-left" href="{{ route('logistic.spb.index') }}"><i class="ti-arrow-left mR-10"></i></a> {{ trans('Back') }}</h6>
            <hr class='mB-30'>

            <div class="form-group row">
                <label class="col-sm-2">Tanggal SPB <span class="text-danger">*</span></label>
                <div class="col-sm-4">
                    {!! Form::date('date_transaction', $spb->date_transaction , ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
                    <p class="help-block"></p>
                    @if($errors->has('date_transaction'))
                        <p class="help-block">
                            {{ $errors->first('date_transaction') }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 ">Jenis SPB <span class="text-danger">*</span></label>
                <div class="col-sm-4">
                    {!! Form::select('tipe', $type, $spb->type , ['class' => 'form-control select2','id'=>'type', 'required' => '']) !!}
                </div>
                <div class="col-sm-4" id="cargo" style="display:none">
                    {!! Form::select('delivered_by', $ekspedisi, old('delivered_by'), ['class' => 'form-control select2', 'required' => '','id' => 'expedition']) !!}
                    <input type="hidden" value="" id="delivered_pic" name="delivered_pic">
                     <input type="hidden" value="" id="delivered_pic_telp" name="delivered_pic_telp">
                </div>
            </div>

            <div class="form-group row mb-4">
                <label class="col-sm-2 "> Operator/Checker<span class="text-danger"> *</span></label>
                <div class="col-sm-4">
                    <label>Operator</label>
                    {!! Form::select('operator', $operator, old('operator'), ['class' => 'form-control select2', 'required' => '','id' =>'operator']) !!}
                    <input type="hidden" value="" id="operator_sign" name="operator_sign">
                    <input type="hidden" value="" id="operator_name" name="operator_name">
                </div>
                <div class="col-sm-4">
                    <label>Checker</label>
                    {!! Form::select('checker', $operator, old('checker'), ['class' => 'form-control select2', 'required' => '','id' =>'checker']) !!}
                    <input type="hidden" value="" id="checker_sign" name="checker_sign">
                    <input type="hidden" value="" id="checker_name" name="checker_name">
                </div>
            </div>
            
            <div class="form-group row">
                <label class="col-sm-2 ">Penerima <span class="text-danger">*</span></label>
                <div class="col-sm-4">
                    <div class="input-group w-100">
                        <div class="input-group-prepend">
                            <div class="input-group-text">Nama</div>
                        </div>
                        {!! Form::text('received_pic', old('received_pic'), ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="input-group w-100">
                        <div class="input-group-prepend">
                            <div class="input-group-text">Telp</div>
                        </div>
                        {!! Form::text('received_pic_telp', old('received_pic_telp'), ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
                    </div>
                </div>
            </div>

            <div class="form-group row mb-4">
                <label class="col-sm-2 ">Alamat </label>
                <div class="col-sm-8">
                    {!! Form::textarea('address', old('address'), ['class' => 'form-control', 'placeholder' => '','rows' => 2]) !!}
                </div>
            </div>

            <div class="form-group row mb-4">
                <label class="col-sm-2 ">Catatan </label>
                <div class="col-sm-8">
                    {!! Form::textarea('notes', old('notes'), ['class' => 'form-control', 'placeholder' => '','rows' => 2]) !!}
                </div>
            </div>

            <div class="alert alert-warning mT-3">
                - Daftar Laporan Penerimaan Barang (LPB) yang akan dibuatkan Surat Pengantar Barang. <br> 
                - Silahkan hapus LPB terlebih dahalu sebelum melakukan update data
            </div>

            <table class="table table-bordered mt-2">
                <tbody class="item_form">
                    @if (count($lpb) > 0)
                        @php $no = 1  @endphp
                        @foreach ($lpb as $item)
                                <input name="lpb_spb_id[]" type="hidden" value="{{ $item->id }}">
                                <input type="hidden" name="supplierID" value="{{ $item->supplierID }}" class="supplierID">

                                <tr>
                                    <td class="border-0 bg-light"> Nomor LPB <br><span class="font-weight-bold">{{ $item->doc_no }} </span></td>
                                    <td class="border-0 bg-light"> Nomor PO <br><span class="font-weight-bold">{{ $item->po_no }} </span></td>
                                    <td class="border-0 bg-light"> Supplier <br><span class="font-weight-bold">{{ $item->supplier }}  </span></td>
                                    <td class="border-0 bg-light">
                                        <a href="{{ route('logistic.spb.remove_lpb', ['spb_id' => $spb->id, 'lpb_id' => $item->id] ) }}" class="btn btn-danger pull-right"><i class="ti-trash icon-lg"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width:50px">No</th>
                                                    <th>Nama Barang</th>
                                                    <th>Spesifikasi</th>
                                                    <th class="text-center">QTY</th>
                                                    <th class="text-center" style="width:400px">Koli</th>
                                                    <th class="text-center" style="width:200px">Notes</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    @php
                                                        $no = 1;
                                                        $spb_items = getItemSPB($item->id);
                                                    @endphp
                                                    @foreach ($spb_items as $val)
                                                        <tr>
                                                            <input name="lpb_item_id[]" type="hidden" value="{{ $val->spb_item_id }}">
                                                            <input name="pr_item_id[]" type="hidden" value="{{ $val->pr_item_id }}">
                                                            <td style="vertical-align:top !important">{{ $no }}</td>
                                                            <td style="vertical-align:top !important">
                                                                {{ $val->productCode }} - {{ $val->product }} <br><small>PN/SPEC: {{ $val->productPartNumber }} | Brand: {{ $val->productBrand }}</small>
                                                                <input name="product_id[]" type="hidden" value="{{ $val->id }}">
                                                            </td>
                                                            <td style="vertical-align:top !important">{{ $val->specification }}</td>
                                                            <td style="vertical-align:top !important" >{{ $val->qty }} {{ $val->measure }}</td>
                                                            <td>
                                                                @php
                                                                    $koli = getKoli($val->spb_item_id);
                                                                @endphp

                                                                <table style="width:100%">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>No. Koli</th>
                                                                            <th>QTY</th>
                                                                        </tr>
                                                                    <thead>
                                                                    <tbody>
                                                                        @foreach ($koli as $item)
                                                                            <input type="hidden" name="id_koli_{{ $val->spb_item_id }}[]" class="form-control" value="{{ $item->id }}">
                                                                            <tr>
                                                                                <td>
                                                                                     <input type="number" name="no_koli_{{ $val->spb_item_id }}[]" class="form-control" value="{{ $item->no }}" required  min="1" oninput="this.value = Math.abs(this.value)" onwheel="return false;">
                                                                                </td>
                                                                                <td>
                                                                                     <input type="number" name="qty_koli_{{ $val->spb_item_id }}[]" class="form-control" value="{{ $item->qty }}" required  min="1" oninput="this.value = Math.abs(this.value)" onwheel="return false;">  
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                            <td style="vertical-align:top !important"><textarea name="annotation[]" class="form-control">{{ $val->annotation }}</textarea></td>
                                                        </tr>
                                                      
                                                    @php
                                                        $no++
                                                    @endphp
                                                    @endforeach
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            @php $no++ @endphp
                        @endforeach
                    @endif
                </tbody>
            </table>

		</div>
        

        <div class="mt-4">
            <a href="{{ route('logistic.spb.index') }}" class="btn btn-light mr-1 text-uppercase fsz-sm fw-600">{{ trans('Cancel') }}</a>
            <input class="btn btn-info text-uppercase fsz-sm fw-600" type="submit" name="save" value="Save as Draft" id="btn-draft">
            @if($spb->status==0)
                <input type="hidden" value="0" name="status">
                <input class="btn btn-danger text-uppercase fsz-sm fw-600"  type="submit" name="publish" id="btn-submit" value="Publish SPB">
            @endif
        </div>

	{!! Form::close() !!}
</div>
	
@stop


@section('js')

<script  type='text/javascript'>
	$(document).ready(function() {
        
        $(document).on("click", "#btn-submit", function(e) {
            $('input[name="status"]').val('1');
        });

        $(document).on("click", "#btn-draft", function(e) {
            $('input[name="status"]').val('0');
        });

        $('#checker').select2({
            placeholder: "Silahkan pilih...",
        }).on('change', function() {
            $.ajax({
                url: "{{ route('master.get_operator') }}/"+$('#checker').val(),
                method: "GET",
                dataType: 'json',
                success:function(data){
                    $('#checker_name').val(data.name);
                    $('#checker_sign').val(data.sign);
                }
            });
            $(this).valid();
        });

        $('#operator').select2({
            placeholder: "Silahkan pilih..."
        }).on('change', function() {
            $.ajax({
                url: "{{ route('master.get_operator') }}/"+$('#operator').val(),
                method: "GET",
                dataType: 'json',
                success:function(data){
                    $('#operator_name').val(data.name);
                    $('#operator_sign').val(data.sign);
                }
            });
            $(this).valid();
        });


        $('#expedition').select2({
            placeholder: "Silahkan Ekspedisi..."
        }).on('change', function() {
            $.ajax({
                url: "{{ route('master.get_expedition') }}/"+$('#expedition').val(),
                method: "GET",
                dataType: 'json',
                success:function(data){
                    $('#delivered_pic').val(data.pic);
                    $('#delivered_pic_telp').val(data.telp);
                }
            });
        });

        $('#form-spb').validate({
            onfocusout: false,
            invalidHandler: function(form, validator) {
                var errors = validator.numberOfInvalids();
                if (errors) {                    
                    validator.errorList[0].element.focus();
                }
            } 
        });

        
        $('#type').select2({
            placeholder: "Silahkan Pilih Tipe SPB...",
            allowClear: true
        }).on('change', function() {
            if($('#type').val() =='SPB Vendor' || $('#type').val() === 'SPB Vendor-Cargo'){
                var arr = [];
                $('.supplierID').each(function(){
                    var value = $(this).val();
                    arr.push(value);
                });
                const allEqual = arr => arr.every( v => v === arr[0] )
                if (allEqual(arr)){
                    console.log('TRUE');
                }else{
                    Swal.fire(
                        'Informasi',
                        'Tidak dapat mengajukan SPB dengan Tipe SPB Vendor dan SPB Vendor-Cargo dikarenakan Terdapat Supplier yang berbeda, silahkan pilih tipe SPB Cargo/Hand Carry atau kembali ke Menu list LPB.',
                        'warning'
                    );
                    $('#type').select2("val", "SPB Cargo");
                }
            }

            if($('#type').val() =='SPB Cargo' || $('#type').val() === 'SPB Vendor-Cargo'){
                $('#cargo').show();
            }else{
                $('#cargo').hide();
            }

        }).trigger('change');

    });
    </script>
@stop

