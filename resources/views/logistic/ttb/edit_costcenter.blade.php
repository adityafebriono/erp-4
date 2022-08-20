@extends('admin.default')

@section('page-header')
    Tanda Terima Barang (TTB)
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.ttb.index') }}">Tanda Terima Barang (TTB)</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Cost Center Pemakai TTB</li>
    </ol>
@endsection


@section('content')
    {!! Form::model($ttb, [
            'action' => ['Logistic\TtbController@update_costcenter', $ttb->id],
            'method' => 'post', 
            'class' => 'form-horizontal mt-3',
            'id'    => 'form-ttb', 
            'files' => true
        ])
    !!}
        <div class="bgc-white p-30 bd">
            <h6>Edit Cost Center Pemaikai TTB </h6>
            <hr class='mB-30'>
            
            <div class="row ">
                <div class="col-sm-6">
                <div class="row">
                        <label class="col-sm-3">Nomor</label>
                        <div class="col-sm-8">
                            : {{$ttb->doc_no}}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3">Operator</label>
                        <div class="col-sm-8">
                            : {{ $ttb->operator }}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3">Penerima</label>
                        <div class="col-sm-8">
                            : {{ $ttb->received }}
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="row">
                        <label class="col-sm-3">Departemen Pengambil</label>
                        <div class="col-sm-8">
                            : {{ $ttb->department }}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3">Cost Center</label>
                        <div class="col-sm-8">
                            : {{ $ttb->coa }} - {{ $ttb->cost_center }}
                        </div>
                    </div>
                </div>
            </div>

            <h6 class="mt-5" >Daftar Item </h6>
            <hr>

            <table class="table table-bordered mt-2">
                <thead>
                    <th class="text-uppercase" style="width:80px">No. Rak</th>
                    <th class="text-uppercase" style="width:400px !important">Item</th>
                    <th class="text-center text-uppercase" style="width:150px">QTY</th>
                    <th class="text-uppercase" >SATUAN</th>
                    <th class="text-uppercase" style="width:250px !important">Keperluan</th>
                    <th class="text-uppercase" style="width:250px !important">Catatan</th>
                    <th class="text-uppercase" style="width:250px !important">Tgl Pengeluaran</th>
                    <th class="text-uppercase" style="width:250px !important">Cost Center <br> Pemakai</th>
                </thead>
                <tbody class="item_form" id="itemDPM">
                    @foreach($ttb_items as $item) 
                        <tr class="product_1">
                            <input type="hidden" value="{{ $item->id }}" name="ttb_itemID[]">
                            <input type="hidden" value="{{ $item->inventory_id }}" name="inv_id[]">
                            <td>{{ $item->code_rack }}</td>
                            <td>
                                {{ $item->productCode }} -  {{ $item->productName }} <br>
                                <small>Part Number: {{ $item->productPartNumber }}  </small></td>
                            <td class="text-right"style="border-right:0 !important">{{ $item->qty }}</td>
                            <td class="text-left" style="border-left:0 !important">{{ $item->unit }}</td>
                            <td>{{ $item->usage == 1 ? "Perusahaan" : "Perorangan" }}</td>
                            <td>{{ $item->description }}</td>
							<td>{{ date('d M Y',strtotime( $item->date_of_issue)) }}</td>
                            <td>
                                {!! Form::select('department_ttb[]', $department, $item->department_id, ['class' => 'form-control select2 department_ttb_'.$item->id, 'required' => '']) !!}
                                <select name="cost_center_ttb[]" class="select2 form-control cost_center_ttb_{{$item->id}}" required >
                                    <option value="{{ $item->cost_center_id }}" selected>{{ $item->coa }} - {{ $item->cost_center }}</option>
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
        <div class="mt-4">
            <a href="{{ route('logistic.ttb.index') }}" class="btn btn-light mr-1 text-uppercase fsz-sm fw-600">{{ trans('app.cancel_button') }}</a>
            <input class="btn btn-danger text-uppercase fsz-sm fw-600" type="submit" name="publish" id="btn-submit-dpm" value="SUBMIT">
        </div>
    {!! Form::close() !!}
@stop

@section('js')

<script  type='text/javascript'>

	$(document).ready(function() {

        @foreach ($ttb_items as $item)

            $(".department_ttb_{{$item->id}}").select2().on('change', function() {
                var id = ($(".department_ttb_{{$item->id}}").val());
                $.ajax({
                    url:"/master/get_department_coa_id/" + id, // if you say $(this) here it will refer to the ajax call not $('.item')
                    type:'GET',
                    success:function(data) {
                        $(".cost_center_ttb_{{$item->id}}").empty();
                        $(".cost_center_ttb_{{$item->id}}").append($("<option></option>").attr("value", "").text("Silahkan pilih...")); 
                        $.each(data, function(value, key) {
                            $(".cost_center_ttb_{{$item->id}}").append($("<option></option>").attr("value", value).text(key)); // name refers to the objects value when you do you ->lists('name', 'id') in laravel
                        });
                        $(".cost_center_ttb_{{$item->id}}").select2(); 
                    }
                });
            });

        @endforeach

        
        var $department = $(".department");
        var $department_coa = $(".department_coa");

        $department.select2({
            placeholder: 'Cari Department dengan mengetik 3 huruf...',
        }).on('change', function() {

            $.ajax({
                url:"/master/get_department_coa/" + $department.val(), // if you say $(this) here it will refer to the ajax call not $('.item')
                type:'GET',
                success:function(data) {
                    $department_coa.empty();
					$department_coa.append($("<option></option>").attr("value", "").text("Silahkan pilih...")); 
                    $.each(data, function(value, key) {
                        $department_coa.append($("<option></option>").attr("value", value).text(key)); // name refers to the objects value when you do you ->lists('name', 'id') in laravel
                    });
                    $department_coa.select2(); 
                }
            });
        });

            

        $('#form-dpm').validate({
            rules: {
                location_id: "required",
                department_id: "required",
            },
            onfocusout: false,
            invalidHandler: function(form, validator) {
                var errors = validator.numberOfInvalids();
                if (errors) {                    
                    validator.errorList[0].element.focus();
                }
            }
        });

        $(document).on('click', "#btn-submit-dpm", function(e) {
            $('input[name="status"]').val('1');

            var _this = $(this);
            var form = _this.parents('form');

            form.validate({
                onfocusout: false,
                invalidHandler: function(form, validator) {
                    var errors = validator.numberOfInvalids();
                    if (errors) {                    
                        validator.errorList[0].element.focus();
                    }
                }
            });

            e.preventDefault();
            if (form.valid() ) {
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



    });
    </script>


@stop
