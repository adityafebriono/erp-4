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

        <div class="form-group row">
            <label class="col-sm-2">Tanggal SPB <span class="text-danger">*</span></label>
            <div class="col-sm-4">
                {!! Form::date('date_transaction', old('date_transaction'), ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
                <p class="help-block"></p>
                @if($errors->has('date_transaction'))
                    <p class="help-block">
                        {{ $errors->first('date_transactionr') }}
                    </p>
                @endif
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-2 ">Jenis SPB <span class="text-danger">*</span></label>
            <div class="col-sm-4">
                {!! Form::select('tipe', $type, old('type'), ['class' => 'form-control select2','id'=>'type', 'required' => '']) !!}
            </div>
            <div class="col-sm-4" id="cargo">
                {!! Form::select('delivered_by', $ekspedisi, old('delivered_by'), ['class' => 'form-control select2','id' => 'expedition']) !!}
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
            <label class="col-sm-2 ">Alamat Pengiriman</label>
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

        <div class="alert alert-info mT-3">
            <strong>CATATAN</strong> <br>
           - No. Koli harus berurutan dan boleh sama. <br>
           - Jumlah QTY Koli harus sama dengan QTY LPB.
        </div>
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="float-right">
                    <input type="checkbox" id="is_koli" class="magic-checkbox mt-2" value="0">
                    <label for="is_koli">Set jika No Koli 1 semua</label>

                    <input type="checkbox" id="is_qty" class="magic-checkbox mt-2" value="0">
                    <label for="is_qty">Set QTY sama dengan LPB <br><small>(tidak ada pecah koli)</small></label>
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
                                        <th>Nama Barang</th>
                                        <th>Spesifikasi</th>
                                        <th class="text-center">QTY</th>
                                        <th class="text-center" style="width:400px">Koli</th>
                                        <th class="text-center" style="width:200px">Notes</th>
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
                                                    <input  type="hidden" value="{{ $val->qty }}" class="form-control" name="qty_lpb_{{ $val->id }}" id="qty_lpb_{{ $val->id }}" >
                                                </td>
                                                <td>
                                                    <table class="koli_{{ $val->id }}" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:100px">No. Koli</th>
                                                                <th>QTY</th>
                                                                <th><a class="btn text-white btn-info btn-sm pull-right" onclick="addRow_{{ $val->id }}({{ $val->id }}, {{ $val->qty }})" data-toggle="tooltip" data-placement="top"  data-original-title="Tambah No Koli"><i class="ti-plus"></i></a></th>
                                                            </tr>
                                                        <tbody class="wrapper_{{ $val->id }}">
                                                            <tr class="koli">
                                                                <td>
                                                                    <input type="number" class="form-control no_koli text-center" name="no_koli_{{ $val->id }}1[]" id="no_koli_{{ $val->id }}" required min="0" oninput="this.value = Math.abs(this.value)" value='' onwheel="return false;"/>
                                                                    <input type="hidden" class="no_koli" name="no_koli_{{ $val->id }}[]" id="actual_no_koli_{{ $val->id }}" />
                                                                </td>
                                                                <td>
                                                                    <input type="number" class="form-control qty_koli_{{ $val->id }}" name="qty_koli_{{ $val->id }}1[]"  id="qty_koli_{{ $val->id }}" required min="1" oninput="this.value = Math.abs(this.value)" onwheel="return false;"/>
                                                                    <input type="hidden" name="qty_koli_{{ $val->id }}[]" id="actual_qty_koli_{{ $val->id }}" />
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                        <tfoot>
                                                            <input type="hidden" id="total_qty_koli_{{ $val->id }}" value="0"/>
                                                        </tfoot>
                                                    </table>
                                                </td>
                                                <td><textarea name="annotation[]" class="form-control"></textarea></td>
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


    <?php foreach ($lpb as $item) {
        $lpbitem = getLPBItem($item->id);
        foreach ($lpbitem as $val){
        ?>

            var i = 1;
            function addRow_{{ $val->id }}($id, $val){
                var id              = $id;
                var val             = $val;
                var wrapper         = $(".wrapper_"+$id);
                i += 1;

                $(wrapper).append(
                    '<tr class="koli">' +
                        '<td>'+
                            '<input type="number" class="form-control text-center no_koli" name="no_koli_'+id+i+'[]" id="no_koli_'+id+i+'" required min="0" oninput="this.value = Math.abs(this.value)" onwheel="return false;"/>' +
                            '<input type="hidden" name="no_koli_'+id+'[]" id="actual_no_koli_'+id+i+'"/>' +
                        '</td>'+
                        '<td>'+
                            '<input type="number" class="form-control qty_koli_'+id+'" name="qty_koli_'+$id+i+'[]"  id="qty_koli_'+id+i+'"  required  min="1" oninput="this.value = Math.abs(this.value)" onwheel="return false;"/>' +
                            '<input type="hidden" name="qty_koli_'+id+'[]" id="actual_qty_koli_'+id+i+'"/>' +
                        '</td>'+
                        '<td>'+
                            '<a class="text-danger remove" ><i class="icon ti-trash"></i></a>'+
                            '<div id="js_'+id+i+'" ></div>'+
                        '</td>'+
                    '</tr>'
                );

                $.ajax({
                    url: "{{ route('spb.js') }}/"+id+"/"+val+"/"+i,
                    type: "GET",
                    success: function(data){
                        $('#js_'+id+i).html(data);
                    }
                });
            }

        <?php }
    } ?>

    function isSequential(data) {
        for (var i = 0; i<data.length; i++) {
            if (data[i] != i+1) {
                return false;
                break;
            }//if close
        }//for close
        return true;

    }

    function unique(list) {
        var result = [];
        $.each(list, function(i, e) {
            if ($.inArray(e, result) == -1) result.push(e);
        });
        return result;
    }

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

        $("#is_koli").change(function(){
            if (this.checked) {
                $('#is_koli').prop('checked', true);
                $(".no_koli").val('1');
            } else {
                $("#is_koli").val(0);
                $(".no_koli").val('');
            }
        });

        $("#is_qty").change(function(){
            if (this.checked) {
                $('#is_qty').prop('checked', true);
                <?php foreach ($lpb as $item) {
                    $lpbitem = getLPBItem($item->id);
                    foreach ($lpbitem as $val){ ?>
                        var qty  = $("#qty_lpb_{{$val->id}}").val();
                        $(".qty_koli_{{$val->id}}").val(qty);
                        $("#actual_qty_koli_{{$val->id}}").val(qty);
                        $("#total_qty_koli_{{$val->id}}").val(qty);
                    <?php }
                } ?>
            } else {
                $("#is_qty").val(0);
                <?php foreach ($lpb as $item) {
                    $lpbitem = getLPBItem($item->id);
                    foreach ($lpbitem as $val){ ?>
                         $(".qty_koli_{{$val->id}}").val('');
                         $("#actual_qty_koli_{{$val->id}}").val('');
                         $("#total_qty_koli_{{$val->id}}").val('');
                    <?php }
                } ?>
            }
        });

        $(document).on('click', "#btnSubmit", function(e) {
            $('input[name="status"]').val('1');
            var _this = $(this);
            var form = _this.parents('form');

            var validform = '';
            var countDataValid = 0;
            var allData = 0;
            <?php foreach ($lpb as $item) {
                $lpbitem = getLPBItem($item->id); ?>
                allData = allData + {{$lpbitem->count()}};
            <?php } ?>
            var arr = [];
            $('.no_koli').each(function(){
                var value = parseInt($(this).val());
                arr.push(value);
            });

            var number  = unique(arr.sort(function(a,b){return a-b}));

            if(isSequential(number)== false){
                validform = false;
                Swal.fire(
                    'Informasi',
                    'Terdapat No Koli yang tidak sesuai, mohon diperhatikan kembali',
                    'warning'
                );
                return false;
            }

            <?php foreach ($lpb as $item) {
                $lpbitem = getLPBItem($item->id);
                foreach ($lpbitem as $val){ ?>
                    var qtyLPB  = $("#qty_lpb_{{$val->id}}").val();
                    var qtyKoli = $("#total_qty_koli_{{$val->id}}").val();
                    if (parseInt(qtyLPB) == parseInt(qtyKoli) ){
                        validform = true;
                        countDataValid = countDataValid + 1;
                    }else{
                        $('.product_{{$val->id}}').css("background-color", "#ffd5d5");
                        $('.product_{{$val->id}}').find('select').focus();
                        validform = false;
                        countDataValid = countDataValid + 0;
                        Swal.fire(
                            'Informasi',
                            'Terdapat Item SPB yang belum sesuai dengan LPB, silahkan perbaiki pengisiian tersebut.',
                            'warning'
                        );
                    }
                <?php }
                }
            ?>
            e.preventDefault();
            if (form.valid() && validform === true && countDataValid === allData) {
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

            var validform = '';
            var countDataValid = 0;
            var allData = 0;

            <?php foreach ($lpb as $item) {
                $lpbitem = getLPBItem($item->id); ?>
                allData = allData + {{ $lpbitem->count() }};
            <?php } ?>

            var arr = [];
            $('.no_koli').each(function(){
                var value = parseInt($(this).val());
                arr.push(value);
            });
            var number  = unique(arr.sort(function(a,b){return a-b}));

            if(isSequential(number)== false){
                validform = false;
                Swal.fire(
                    'Informasi',
                    'Terdapat No Koli yang tidak sesuai, mohon diperhatikan kembali.',
                    'warning'
                );
                return false;
            }

            <?php foreach ($lpb as $item) {
                $lpbitem = getLPBItem($item->id);
                foreach ($lpbitem as $val){ ?>
                    var qtyLPB  = $("#qty_lpb_{{$val->id}}").val();
                    var qtyKoli = $("#total_qty_koli_{{$val->id}}").val();
                    if (parseInt(qtyLPB) == parseInt(qtyKoli) ){
                        validform = true;
                        countDataValid = countDataValid + 1;
                    }else{
                        $('.product_{{$val->id}}').css("background-color", "#ffd5d5");
                        $('.product_{{$val->id}}').find('select').focus();
                        validform = false;
                        countDataValid = countDataValid + 0;
                        Swal.fire(
                            'Informasi',
                            'Terdapat Item SPB yang belum sesuai dengan LPB, silahkan perbaiki pengisiian tersebut.',
                            'warning'
                        );
                    }
                <?php }
                }
            ?>

            e.preventDefault();
            if (form.valid() && validform === true && countDataValid === allData) {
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

        $(document).on("click", "a.remove", function() {
            $(this).parents("tr.koli").remove();
            <?php foreach ($lpb as $item) {
            $lpbitem = getLPBItem($item->id);
                foreach ($lpbitem as $val) {  ?>
                    var total_{{$val->id}}   = 0;
                    var qty_spb_{{$val->id}} = $(".qty_koli_{{$val->id}}");
                        for(var i=0;i<qty_spb_{{$val->id}}.length;i++){
                            total_{{$val->id}} += parseInt(qty_spb_{{$val->id}}[i].value);
                        }
                    $("#total_qty_koli_{{$val->id}}").val(total_{{$val->id}});
                <?php }
            }
            ?>
        });


        <?php foreach ($lpb as $item) {
            $lpbitem = getLPBItem($item->id);
                foreach ($lpbitem as $val) {  ?>
                    var qty_lpb_{{$val->id}} = "{{$val->qty}}";
                    $("#qty_koli_{{$val->id}}").keyup(function(){
                        $('.product_{{$val->id}}').css("background-color", "#fff");
                        var qty_spb_{{$val->id}} = $(".qty_koli_{{$val->id}}");
                        var total_{{$val->id}}   = 0;

                        for(var i=0;i<qty_spb_{{$val->id}}.length;i++){
                            total_{{$val->id}} += parseInt(qty_spb_{{$val->id}}[i].value);
                        }
                        console.log(total_{{$val->id}});
                        if(parseInt(total_{{$val->id}}) > parseInt(qty_lpb_{{$val->id}})){
                            Swal.fire(
                            'Peringatan!',
                                'QTY SPB tidak boleh melebihi QTY LPB',
                                'warning'
                            );
                            $('.product_{{$val->id}}').css("background-color", "#ffd5d5");
                            $("#qty_koli_{{$val->id}}").val('');
                        }else{
                            var val = $(this).val();
                            $("#actual_qty_koli_{{$val->id}}").val(val);
                            $("#total_qty_koli_{{$val->id}}").val(total_{{$val->id}});
                        }
                    });

                    $("#no_koli_{{$val->id}}").keyup(function(){
                        var val = $(this).val();
                        $("#actual_no_koli_{{$val->id}}").val(val);
                    });

                <?php }
            }
        ?>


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
