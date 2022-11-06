@extends('admin.default')

@section('page-header')
    Tanda Terima Barang (TTB)
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.ttb.index') }}">Tanda Terima Barang (TTB)</a></li>
        <li class="breadcrumb-item active" aria-current="page">Input TTB</li>
    </ol>
@endsection


@section('content')
    {!! Form::open(['method' => 'POST', 'route' => ['logistic.ttb.store'], 'id'=>'form-dpm', 'files' => true]) !!}
        <div class="bgc-white p-30 bd">
            <h6>Pengajuan TTB</h6>
            <hr class='mB-30'>

            <div class="row mb-5">
                <div class="col-lg-6">
                    <div class="form-group row">
                        <label class="col-sm-3">Operator <span class="text-danger">*</span></label>
                        <div class="col-sm-7">
                                {!! Form::text('operator', old('operator'), ['class' => 'form-control', 'required' => '']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('operator'))
                                <p class="help-block">
                                    {{ $errors->first('operator') }}
                                </p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-sm-3">Penerima <span class="text-danger">*</span></label>
                        <div class="col-sm-7">
                            {!! Form::text('received', old('received'), ['class' => 'form-control', 'required' => '']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('received'))
                                <p class="help-block">
                                    {{ $errors->first('received') }}
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Tanggal TTB <span class="text-danger">*</span></label>
                        <div class="col-sm-7">
                            {!! Form::text('date_transaction', old('date_transaction'), ['class' => 'form-control datepicker', 'placeholder' => '', 'required' => '']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('date_transaction'))
                                <p class="help-block">
                                    {{ $errors->first('date_transaction') }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group row">
                        <label class="col-sm-3">Project</label>
                        <div class="col-sm-8">
                                {!! Form::select('project_id', $project, old('project_id'), ['class' => 'form-control select2', 'required' => '']) !!}
                            <p class="help-block"></p>
                            @if($errors->has('project_id'))
                                <p class="help-block">
                                    {{ $errors->first('project_id') }}
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row">
                        <label  class="col-sm-3">Kapal/Department<span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            {!! Form::select('department_id', $department, old('department_id'), ['class' => 'form-control select2', 'required' => '']) !!}
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Attachment File<br> <kbd class="btn-danger mr-2"><i class="fa fa-file-pdf-o"></i> PDF</kbd></label>
                        <div class="col-sm-8">
                                {!! Form::myFile('file', '',['class' => 'form-control']) !!}
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Location</label>
                        <div class="col-sm-8">
                            <input type="text" readonly class="form-control" value="{{ $locationName }}">
                            <input type="hidden" name="location_id" id="location_id" value="{{ $locationID }}">
                        </div>
                    </div>

                </div>
            </div>

            <h6 >Daftar Item </h6>
            <hr>

            <table class="table table-bordered mt-2">
                <thead>
                    <th class="text-uppercase" style="width:80px">No. Rak</th>
                    <th class="text-uppercase" style="width:400px !important">Item</th>
                    <th class="text-center text-uppercase">Stock</th>
                    <th class="text-center text-uppercase" style="width:150px">QTY<span class="text-danger">*</span></th>
                    <th class="text-uppercase" >SATUAN</th>
                    <th class="text-uppercase" style="width:250px !important">Catatan</th>
                </thead>
                <tbody class="item_form" id="itemDPM">
                    @foreach($inventory as $item) 
                        <tr class="product_1">
                            <input type="hidden" value="{{ $item->id }}" name="inv_id[]">
                            <td>{{ $item->code_rack }}</td>
                            <td>
                                {{ $item->productCode }} - {{ $item->productName }}<br>
                                {!! $item->productPartNumber != NULL ? '<small> PN: '.$item->productPartNumber.'</small>' : '' !!} 
                            </td>
                            <td class="text-center">{{ $item->stock_onhand }}</td>
                            <td>
                                <input name="out[]" type="hidden" value="{{$item->out}}">
                                <input name="qty_stock[]" type="hidden" value="{{$item->stock_onhand}}"  id='qty_stock_{{$item->id}}'>
                                <input type="number" name="qty[]" class="form-control text-right" id='qty_ttb_{{$item->id}}' value="0" min="1" oninput="this.value = Math.abs(this.value)">
                            </td>
                            <td class="text-center">{{ $item->unit }}</td>
                            <td>
                                {!! Form::textarea('notes[]', old('notes'), ['class' => 'form-control', 'rows' => 2, 'placeholder' => '']) !!}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
        <div class="mt-4">
            <a href="{{ route('logistic.ttb.index') }}" class="btn btn-light mr-1 text-uppercase fsz-sm fw-600">{{ trans('app.cancel_button') }}</a>
            <input class="btn btn-info text-uppercase fsz-sm fw-600" type="submit" name="save" id="btn-draft-dpm" value="Save as Draft">
            <input type="hidden" value="0" name="status">
            <input class="btn btn-danger text-uppercase fsz-sm fw-600" type="submit" name="publish" id="btn-submit-dpm" value="Publish">
        </div>
    {!! Form::close() !!}
@stop

@section('js')

<script  type='text/javascript'>

	$(document).ready(function() {
       
        @foreach ($inventory as $item)
            $('#qty_ttb_{{$item->id}}').on('keyup', function(e) {
                var qty_ttb  = $('#qty_ttb_{{$item->id}}').val();
                var qty_stock = $('#qty_stock_{{$item->id}}').val();
                if(parseInt(qty_ttb) > parseInt(qty_stock)){
                    e.preventDefault();
                    Swal.fire(
                    'Peringatan!',
                        'QTY TTB tidak boleh melebihi QTY STOCK',
                        'warning'
                    );
                    $('#qty_ttb_{{$item->id}}').val('');
                }
            });

        @endforeach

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


        $(document).on('click', "#btn-draft-dpm", function(e) {
            $('input[name="status"]').val('0');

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
            if (form.valid()) {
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

        function checkDate(val) {
            var selectedDate = val;
            var now = new Date(new Date().getFullYear(),new Date().getMonth() , new Date().getDate());
            var dt1 = Date.parse(now),
            dt2 = Date.parse(selectedDate);
            if (dt2 < dt1) {
                Swal.fire(
                    'Informasi',
                    'Tanggal pengeluaran barang adalah Back Date',
                    'info'
                );
            }
        }

    });
    </script>


@stop
