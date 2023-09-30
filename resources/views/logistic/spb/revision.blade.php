@extends('layouts.app')

@section('page-header')
    Surat Pengantar Barang (SPB)
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.spb.index') }}">Surat Pengantar Barang</a></li>
        <li class="breadcrumb-item active" aria-current="page">Revisi</li>
    </ol>
@endsection


@section('content')

<div class="mB-40">
		{!! Form::model($spb, [
				'action' => ['Logistic\SpbController@revision'],
				'method' => 'post', 
				'class' => 'form-horizontal mt-3',
				'id' => 'form-spb'
			])
		!!}

        <input type="hidden" name="spb_id" value="{{ $spb->id }}">


            <div class="bgc-white p-30 bd">

            <h6><a class="float-left" href="{{ route('logistic.spb.index') }}"><i class="ti-arrow-left mR-10"></i></a> {{ trans('Back') }}</h6>
            <hr class='mB-30'>

            <h6 class="font-weight-bold text-bold mb-0">{{ $spb->doc_no }}</h6>

            @include('logistic.spb.form')
            

            <div class="alert alert-info mT-3">
            Daftar Laporan Penerimaan Barang (LPB) yang akan dibuatkan Surat Pengantar Barang. 
            </div>

            <table class="table table-bordered mt-2">
                <tbody class="item_form">
                    @if (count($lpb) > 0)
                        @php
                            $no = 1
                        @endphp
                        @foreach ($lpb as $item)
                                <input name="lpb_spb_id[]" type="hidden" value="{{ $item->id }}">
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
                                                    <th class="text-center" style="width:150px">QTY SPB</th>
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
                                                                {{ $val->productCode }} - {{ $val->product }} 
									                            <br>{!! $val->productPartNumber != NULL ? '<small> PN: '.$val->productPartNumber.'</small>' : '' !!} {!! $val->productBrand != NULL ? '<small>Brand: '.$val->productBrand.'</small>' : '' !!}
                                                                <input name="product_id[]" type="hidden" value="{{ $val->id }}">
                                                            </td>
                                                            <td style="vertical-align:top !important">{{ $val->specification }}</td>
                                                            <td class="text-center" style="vertical-align:top !important" >{{ $val->qtyLpb }} {{ $val->measure }}</td>
                                                            <td>
                                                                <input type="number" name="qty_spb[]" class="form-control" value="{{ $val->qty }}" required  min="1" oninput="this.value = Math.abs(this.value)" onwheel="return false;">  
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
                            @php
                                $no++
                            @endphp
                        @endforeach
                    @endif
                </tbody>
            </table>

		</div>
        

        <div class="mt-4">
            <a href="{{ route('logistic.spb.index') }}" class="btn btn-light mr-1 text-uppercase fsz-sm fw-600">{{ trans('Cancel') }}</a>
            <input class="btn btn-success text-uppercase fsz-sm fw-600" type="submit" name="save" value="SUBMIT" id="btn-submit">
        </div>

	{!! Form::close() !!}
</div>
	
@stop


@section('js')

<script  type='text/javascript'>
	$(document).ready(function() {
        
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

        $('#form-spb').validate({
            onfocusout: false,
            invalidHandler: function(form, validator) {
                var errors = validator.numberOfInvalids();
                if (errors) {                    
                    validator.errorList[0].element.focus();
                }
            } 
        });

        var $item = $('#type');

        $item.select2({
            placeholder: "Silahkan Pilih Tipe SPB...",
            allowClear: true
        }).on('change', function() {
            if($item.val() =='SPB Cargo' || $item.val() === 'SPB Vendor-Cargo' || $item.val() === 'SPB Hand Carry'){
                $('#cargo').show();
            }else{
                $('#cargo').hide();
            }
        }).trigger('change');

    });
    </script>
@stop

