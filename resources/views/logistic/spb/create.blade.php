@extends('layouts.app')

@section('page-header')
    Surat Pengantar Barang
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.spb.index') }}">Surat Pengantar Barang</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
@endsection


@section('content')
    {!! Form::open(['method' => 'POST', 'route' => ['logistic.spb.store'], 'id' => 'form-spb']) !!}
	<div class="bgc-white p-30 bd">
        <input type="hidden" name="lpbID" value="{{ $lpb_id }}">

        <h6><a class="float-left" href="{{ route('logistic.spb.index') }}"><i class="ti-arrow-left mR-10"></i></a> {{ trans('Back') }}</h6>
        <hr class='mB-30'>

        @include('logistic.spb.form')

        <div class="alert alert-info mT-3">
            <strong>CATATAN</strong> <br>
            - No. Koli harus berurutan dan boleh sama. <br>
            - Jumlah QTY Koli harus sama dengan QTY LPB.
        </div>
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="float-right">
                    <input type="checkbox" id="is_qty" class="magic-checkbox mt-2" value="0">
                    <label for="is_qty">Set QTY sama dengan LPB</label>
                </div>
            </div>
        </div>
        @if (count($lpb) > 0)
            @php
                $no = 1
            @endphp
            @foreach ($lpb as $item)
            <table class="table table-bordered mt-2">
                <tbody class="item_form">
                    <input type="hidden" name="supplierID" value="{{ $item->supplierID }}" class="supplierID">
                    <tr>
                        <input name="lpb_id[]" type="hidden" value="{{ $item->id }}">
                        <td class="bg-light">
                            <table class="border-0 table m-0">
                                <tr>
                                    <td class="border-0"> Nomor LPB <br><span class="font-weight-bold">{{ $item->doc_no }} </span></td>
                                    <td class="border-0"> Nomor PO <br><span class="font-weight-bold">{{ $item->po_no }} </span></td>
                                    <td class="border-0"> Supplier <br><span class="font-weight-bold">{{ $item->supplier }}  </span></td>
                                    <td class="border-0">  
                                        <a href="{{ route('logistic.spb.item') }}?lpb_id={{ $lpb_id }}&id={{ $item->id  }}" class="btn btn-danger pull-right"><i class="ti-trash icon-lg"></i></a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width:50px">No</th>
                                        <th style="width:30%">Nama Barang</th>
                                        <th style="width:20%">Spesifikasi</th>
                                        <th style="width:10%" class="text-center">QTY</th>
                                        <th class="text-center" style="width:150px">QTY SPB</th>
                                        <th style="width:200px">Notes</th>
                                    </tr>
                                </thead>
                                <?php
                                $lpbitem = getLPBItem($item->id); ?>
                                <tbody>
                                        @php
                                            $no = $no;
                                        @endphp
                                        @foreach ($lpbitem as $val)
                                            <tr class="product_{{ $val->id }}">
                                                <input name="lpb_spb_id[]" type="hidden" value="{{ $item->id }}">
                                                <input name="location_id[]" type="hidden" value="{{ $val->location_id }}">
                                                <input name="lpb_item_id[]" type="hidden" value="{{ $val->id }}">
                                                <input name="pr_item_id[]" type="hidden" value="{{ $val->pr_item_id }}">
                                                <td class="text-center">{{ $no }}</td>
                                                <td>
                                                    {{ $val->productCode }} - {{ $val->product }} <br><small>PN/SPEC: {{ $val->productPartNumber }} 
                                                         |
                                                         Brand: {{ $val->productBrand }}</small>
                                                    <input name="product_id[]" type="hidden" value="{{ $val->product_id }}">
                                                </td>
                                                <td>{{ $val->specification }}</td>
                                                <td>
                                                    {{ $val->qty }} {{ $val->measure }}
                                                    <input  type="hidden" value="{{ $val->qty }}" class="form-control" id="qty_lpb_{{ $val->id }}" >
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control qty_spb_{{ $val->id }}" name="qty_spb[]"  id="qty_spb_{{ $val->id }}" required min="1" oninput="this.value = Math.abs(this.value)" onwheel="return false;"/>
                                                </td>
                                                <td><textarea name="annotation[]" class="form-control"  placeholder="Cth. Nomor Koli, Berat Packing"></textarea></td>
                                            </tr>
                                            @php
                                                $no++
                                            @endphp
                                        @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    </tbody>
                </table>
            @endforeach
        @endif

    </div>
    <div class="mt-4">
        <a href="{{ route('logistic.spb.index') }}" class="btn btn-light mr-1 text-uppercase fsz-sm fw-600">{{ trans('Cancel') }}</a>
        <input class="btn btn-info text-uppercase fsz-sm fw-600" type="submit"  name="save" value="Save as Draft" id="btnDraft">
        <input type="hidden" value="0" name="status">
        <input class="btn btn-danger text-uppercase fsz-sm fw-600 float-right" type="submit" name="publish" id="btnSubmit" value="Publish SPB">
    </div>
    {!! Form::close() !!}

@stop


@section('js')

<script  type='text/javascript'>


   
	$(document).ready(function() {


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
            placeholder: "Pilih Ekspedisi.."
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

        $("#is_qty").change(function(){
            if (this.checked) {
                $('#is_qty').prop('checked', true);
                <?php foreach ($lpb as $item) {
                    $lpbitem = getLPBItem($item->id);
                    foreach ($lpbitem as $val){ ?>
                        var qty  = $("#qty_lpb_{{$val->id}}").val();
                        $("#qty_spb_{{$val->id}}").val(qty);
                    <?php }
                } ?>
            } else {
                $("#is_qty").val(0);
                <?php foreach ($lpb as $item) {
                    $lpbitem = getLPBItem($item->id);
                    foreach ($lpbitem as $val){ ?>
                         $("#qty_spb_{{$val->id}}").val('');
                    <?php }
                } ?>
            }
        });

        $(document).on('click', "#btnSubmit", function(e) {
            $('input[name="status"]').val('1');
            var _this = $(this);
            var form = _this.parents('form');

            var validform = true;
        

            e.preventDefault();
            if (form.valid() && validform === true) {
                Swal.fire({
                    title: 'Konfirmasi', // Opération Dangereuse
                    text: 'Apakah anda yakin melanjutkan ini?', // Êtes-vous sûr de continuer ?
                    type: 'question',
                    showCancelButton: true,
                    confirmButtonColor: 'null',
                    cancelButtonColor: 'null',
                    confirmButtonClass: 'btn btn-danger',
                    cancelButtonClass: 'btn btn-primary',
                    confirmButtonText: 'Ya, lanjut', // Oui, sûr
                    cancelButtonText: 'Batal', // Annuler
                }).then(res => {
                    if (res.value) {
                       _this.closest("form").submit();
                    }
                });
            }
        });


        $(document).on('click', "#btnDraft", function(e) {
            $('input[name="status"]').val('0');
            var _this = $(this);
            var form = _this.parents('form');

            var validform = true;


            e.preventDefault();
            if (form.valid() && validform === true) {
                Swal.fire({
                    title: 'Konfirmasi', // Opération Dangereuse
                    text: 'Apakah anda yakin melanjutkan ini?', // Êtes-vous sûr de continuer ?
                    type: 'question',
                    showCancelButton: true,
                    confirmButtonColor: 'null',
                    cancelButtonColor: 'null',
                    confirmButtonClass: 'btn btn-danger',
                    cancelButtonClass: 'btn btn-primary',
                    confirmButtonText: 'Ya, lanjut', // Oui, sûr
                    cancelButtonText: 'Batal', // Annuler
                }).then(res => {
                    if (res.value) {
                     _this.closest("form").submit();
                    }
                });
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
        });


    });
    </script>
@stop
