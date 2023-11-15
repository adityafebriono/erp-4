<div class="row mt-5">
<div class="col-lg-6">
    <div class="form-group row">
        <label class="col-sm-3">Tanggal SPB <span class="text-danger">*</span></label>
        <div class="col-sm-8">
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
        <label class="col-sm-3">Jenis SPB <span class="text-danger">*</span></label>
        <div class="col-sm-4">
            {!! Form::select('type', $type, old('type'), ['class' => 'form-control select2','id'=>'type', 'required' => '']) !!}
        </div>
        <div class="col-sm-4" id="cargo">
            {!! Form::select('delivered_by', $ekspedisi, old('delivered_by'), ['class' => 'form-control select2','id' => 'expedition']) !!}
            <input type="hidden" value="" id="delivered_pic" name="delivered_pic">
            <input type="hidden" value="" id="delivered_pic_telp" name="delivered_pic_telp">
        </div>
    </div>

    <div class="form-group row mb-4">
        <label class="col-sm-3"> Operator<span class="text-danger"> *</span></label>
        <div class="col-sm-8">
            {!! Form::select('operator', $operator, old('operator'), ['class' => 'form-control select2', 'required' => '','id' =>'operator']) !!}
        </div>
    </div>
    <div class="form-group row mb-4">
        <label class="col-sm-3">Checker<span class="text-danger"> *</span></label>
        <div class="col-sm-8">
            {!! Form::select('checker', $operator, old('checker'), ['class' => 'form-control select2', 'required' => '','id' =>'checker']) !!}
        </div>
    </div>

    <div class="form-group row mb-4">
        <label class="col-sm-3"> Cost SPB<span class="text-danger"> *</span></label>
        <div class="col-sm-8">
            {!! Form::select('company_id', $company, old('company_id'), ['class' => 'form-control select2', 'required' => '']) !!}
        </div>
    </div>

</div>
<div class="col-lg-6">

    <div class="form-group row">
        <label class="col-sm-3">Nama Penerima <span class="text-danger">*</span></label>
        <div class="col-sm-8">
            {!! Form::text('received_pic', old('received_pic'), ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3">Telp Penerima <span class="text-danger">*</span></label>
        <div class="col-sm-8">
            {!! Form::text('received_pic_telp', old('received_pic_telp'), ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
        </div>
    </div>
    

    <div class="form-group row mb-4">
        <label class="col-sm-3">Alamat Pengiriman</label>
        <div class="col-sm-8">
            {!! Form::textarea('address', old('address'), ['class' => 'form-control', 'placeholder' => '','rows' => 2]) !!}
        </div>
    </div>

    <div class="form-group row mb-4">
        <label class="col-sm-3">Catatan </label>
        <div class="col-sm-8">
            {!! Form::textarea('notes', old('notes'), ['class' => 'form-control', 'placeholder' => '','rows' => 2]) !!}
        </div>
    </div>
</div>
</div>