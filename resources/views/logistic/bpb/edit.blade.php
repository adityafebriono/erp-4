@extends('layouts.app')

@section('page-header')
    Bukti Penerimaan Barang (BPB)
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.bpb.index') }}">Bukti Penerimaan Barang</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
@endsection


@section('content')

<div class="mB-40">
		{!! Form::model($bpb, [
				'action' => ['Logistic\BpbController@update', $bpb->id],
				'method' => 'put',
				'class' => 'form-horizontal mt-3',
				'files' => true,
				'id' => 'bpb_update',
			])
		!!}
		<input type="hidden" name="locationID" value="{{$bpb->location_id}}">
        <input type="hidden" name="spb_id" value="{{ $bpb->spb_id }}">

            <div class="bgc-white p-30 bd">
                <h6>Edit: {{ $bpb->doc_no }}</h6>
                <hr class='mB-30'>

            <div class="form-group row">
                <label class="col-sm-2 ">SPB Nomor</label>
                <div class="col-sm-4">
                    <input class="form-control" value="{{ $bpb->noSPB }}" readonly>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 ">Penerima <span class="text-danger">*</span></label>
                <div class="col-sm-4">
                    {!! Form::text('received_by', old('received_by'), ['class' => 'form-control', 'placeholder' => '', 'required' => '']) !!}
                </div>
            </div>

            <div class="form-group row mb-4">
                <label class="col-sm-2 ">Catatan </label>
                <div class="col-sm-6">
                    {!! Form::textarea('notes', old('notes'), ['class' => 'form-control', 'placeholder' => '','rows' => 2]) !!}
                </div>
            </div>

            <div class="alert alert-info mT-30">
                Dengan melakukan Publish BPB maka QTY Produk akan otomatis masuk ke dalam Inventory, jika terdapat Data Inventory akan mulakukan update Stock, jika belum terdapat pada data Inventory akan insert Data<br>
            </div>
            <?php
                $no =  explode('-',$bpb->doc_no);
            ?>
            <table class="table table-bordered">
			<thead>
				<tr>
					<th style="width:50px">No</th>
					<th>Nama Barang</th>
					<th>Spesifikasi</th>
					<th class="text-center">No. Koli</th>
					<th class="text-center" >QTY</th>
					<th class="text-center">SATUAN</th>
					<th class="text-center">Supplier</th>
					<th class="text-center">{{ 'DPM-'.$no['1'].'-'.$no['2'] }}</th>
					<th class="text-center">Nomor PO</th>
					<th style="min-width:100px" class="text-center">QTY <br> Diterima</th>
					<th class="text-center">Catatan </th>
				</tr>

			</thead>
			<tbody>
					@php
						$no = 1;
					@endphp
					@foreach ($bpb_items as $item)
						<?php
							$dpm =  explode('-',$item->noDPM );
							$noDPM = $dpm['3'].'-'.$dpm['4'];
						?>
						<tr>
							<td>{{ $no }}</td>
							<td>
								<input name="spb_item_id[]" type="hidden" value="{{ $item->idKoli }}">
								<input name="pr_item_id[]" type="hidden" value="{{ $item->pr_item_id }}">
								<input name="no_po[]" type="hidden" value="{{ $item->noPO }}">
								<input name="price[]" type="hidden" value="{{ $item->price }}">
								<input name="discount[]" type="hidden" value="{{ $item->price_discount }}">
                                <input name="conversion[]" type="hidden" value="{{ $item->productConversion }}">
                                <input name="measure_id[]" type="hidden" value="{{ $item->productMeasure }}">
                                <input name="product_id[]" type="hidden" value="{{ $item->product_id }}" >
								<input name="qty[]" type="hidden" value="{{ $item->qtyKoli }}" >

								[{{ $item->productCode }}] {{ $item->product }} {!! $item->productPartNumber != NULL ? '<br><small> PN: '.$item->productPartNumber.'</small>' : '' !!}
                                {!! $item->productBrand != NULL ? '<small>Brand: '.$item->productBrand.'</small>' : '' !!}
							</td>
							<td>{{ $item->specification }}</td>
							<td>{{ $item->no_koli }}</td>
							<td class="text-center">
								@if ($item->bpb_status == 2)
									<table class="table border-0">
										<tr>
											<th style="width:50%">Awal</th>
											<th style="width:50%"><span class="text-danger">Belum diterima </span></th>
										</tr>
										<tr>
											<td>{{$item->qtyKoli}} </td>
											<td>{{$item->qty_parsial}}</td>
										</tr>
									</table>
									<input name="qty_spb[]" type="hidden" value="{{$item->qty_parsial}}"  id='qty_spb_{{$item->idKoli}}'>
								@else
									{{$item->qtyKoli}}
									<input name="qty_spb[]" type="hidden" value="{{$item->qtyKoli}}"  id='qty_spb_{{$item->idKoli}}'>
								@endif
							</td>
							<td>{{ $item->measure }}</td>
							<td>{{ $item->supplier }}</td>
							<td>{{ $noDPM }}</td>
							<td>{{ $item->noPO }}</td>
							<td><input type='number' name="qty_bpb[]" value="{{ $item->qty }}" class="form-control" id='qty_bpb_{{$item->idKoli}}' required min="1" oninput="this.value = Math.abs(this.value)" ></input></td>
                            <td><textarea name="description[]" class="form-control">{{ $item->description }}</textarea></td>
						</tr>
					@php
						$no++;
					@endphp
					@endforeach
			</tbody>
		</table>

		</div>


        <div class="mt-4">
            <a href="{{ route('logistic.bpb.index') }}" id="btn-cancel" class="btn btn-light mr-1 text-uppercase fsz-sm fw-600">{{ trans('Cancel') }}</a>
            <button class="btn btn-info text-uppercase fsz-sm fw-600" type="submit" name="save" value="submit" id="btn-draft"><i class="fa fa-save mR-10"></i>Save as Draft</button>
            @if($bpb->status==0)
                <input type="hidden" value="0" name="status">
                <button class="btn btn-danger text-uppercase fsz-sm fw-600"  type="submit" name="publish" id="btn-submit" value="submit"><i class="fa fa-send mR-10"></i>Publish BPB</button>
            @endif
        </div>

	{!! Form::close() !!}
</div>

@stop


@section('js')

<script  type='text/javascript'>
	$(document).ready(function() {

		@foreach ($bpb_items as $item)
         $('#qty_bpb_{{$item->idKoli}}').on('keyup', function(e) {
                var qty_spb  = $('#qty_spb_{{$item->idKoli}}').val();
                var qty_bpb = $('#qty_bpb_{{$item->idKoli}}').val();
                if(parseInt(qty_bpb) > parseInt(qty_spb)){
                    e.preventDefault();
                    Swal.fire(
                    'Peringatan!',
                        'QTY BPB tidak boleh melebihi QTY SPB',
                        'warning'
                    );
                    $('#qty_bpb_{{$item->idKoli}}').val('');
                }
            });

        @endforeach

		$(document).on("click", "#btn-submit", function(e) {
            $('input[name="status"]').val('1');
            $('#btn-cancel').attr('disabled', true);
            $('#btn-draft').attr('disabled', true);
            $('#btn-submit').attr('disabled', true);
            $('#btn-submit').html('<span class="spinner"><i class="fa fa-spinner fa-spin"></i></span> Publishing BPB');
            Swal.fire({
                title: 'Publishing BPB',
                html: 'Don\'t refresh or close your browser until process is completed',
                showConfirmButton: false,
                allowOutsideClick: false,
                width: '700px',
                onBeforeOpen: () => {
                    Swal.showLoading();
                },
            });
            $("#bpb_update").submit();
        });

        $(document).on("click", "#btn-draft", function(e) {
            $('input[name="status"]').val('0');
            $('#btn-cancel').attr('disabled', true);
            $('#btn-draft').attr('disabled', true);
            $('#btn-submit').attr('disabled', true);
            $('#btn-draft').html('<span class="spinner"><i class="fa fa-spinner fa-spin"></i></span> Saving BPB as Draft');
            Swal.fire({
                title: 'Saving BPB as Draft',
                html: 'Don\'t refresh or close your browser until process is completed',
                showConfirmButton: false,
                allowOutsideClick: false,
                width: '700px',
                onBeforeOpen: () => {
                    Swal.showLoading();
                },
            });
            $("#bpb_update").submit();
        });

    });
    </script>
@stop

