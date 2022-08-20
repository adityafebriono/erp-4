@extends('admin.default')

@section('page-header')
	View BPB <small>{{ $bpb->doc_no }}</small>
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.bpb.index') }}">Bukti Penerimaan Barang</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
@endsection

@section('content')

<div class="mB-40">
	<div class="bgc-white p-30 bd">
		<div class="row mb-1 justify-content-end">
			<div class="col-sm-6">
				<a class="btn btn-outline float-right" href="#" title="Print Data" onclick='printExternal("/logistic/bpb_print/{{ Hashids::encode($bpb->id) }}/print")'><i class="ti-printer icon-lg"></i></a>
			</div>
		</div>


		<h6 class="text-center font-weight-bold mB-40" style="text-decoration:underline">{{ $bpb->doc_no }}</h6>

		<div class="row">
			<div class="col-sm-6">
				<div class="row">
					<label class="col-sm-3">Penerima</label>
					<div class="col-sm-7">: {{ $bpb->received_by }}</div>
				</div>
				<div class="row">
					<label class="col-sm-3">Dibuat Oleh</label>
					<div class="col-sm-7">: {{ $bpb->created }} [ {{ idDate($bpb->created_at) }}]
					</div>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="row">
					<label class="col-sm-3">Status</label>
					<div class="col-sm-8">: {!! getStatusData($bpb->status) !!}</div>
				</div>
			</div>
		</div>

		<?php
			$bpbNo =  explode('-',$bpb->doc_no);
		?>

		<h6 class="mT-30">Daftar Barang</h6>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th style="width:50px">No</th>
					<th style="width:300px">Nama Barang</th>
					<th >No. Koli</th>
					<th >QTY</th>
					<th style="width:150px">{{ 'DPM-'.$bpbNo['1'].'-'.$bpbNo['2'] }}</th>
					<th style="width:150px">{{ 'PR-'.$bpbNo['1'].'-'.$bpbNo['2'] }}</th>
					<th style="width:150px">{{ 'PO-'.$bpbNo['1'] }}</th>
					<th style="width:150px">{{ 'LPB-'.$bpbNo['1'].'-'.$bpbNo['2'] }}</th>
					<th style="width:150px">{{ 'SPB-'.$bpbNo['1'].'-'.$bpbNo['2'] }}</th>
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

							$pr =  explode('-',$item->noPR );
							$noPR = $pr['3'].'-'.$pr['4'];

							$po =  explode('-',$item->noPO );
							$count_po = count($po);
							if($count_po == 4){
								$noPO = $po['2'].'-'.$po['3'];
							}elseif($count_po == 5){
								$noPO = $po['2'].'-'.$po['3'].'-'.$po['4'];
							}else{
								$noPO = $po['2'].'-'.$po['3'].'-'.$po['4'].'-'.$po['5'];
							}

							$lpb =  explode('-',$item->noLPB );
							$noLPB = $lpb['3'].'-'.$lpb['4'];

							$spb =  explode('-',$item->noSPB );
							$noSPB = $spb['3'].'-'.$spb['4'];
						?>
						<tr>
							<td>{{ $no }}</td>
							<td>
								[{{ $item->productCode }}] {{ $item->product }} <br>
								{!! $item->productPartNumber != NULL ? '<small> PN: '.$item->productPartNumber.'</small>' : '' !!} 
								{!! $item->productBrand != NULL ? '<small>Brand: '.$item->productBrand.'</small>' : '' !!}
							</td>
							<td>{{ $item->no_koli }}</td>
							<td>{{ $item->qty }} {{ $item->measure }}</td>
							<td>{{ $noDPM }}</td>
							<td>{{ $noPR }}</td>
							<td>{{ $noPO }}</td>
							<td>{{ $noLPB }}</td>
							<td>{{ $noSPB }}</td>
							<td>{{ $item->description }}</td>
						</tr>
					@php
						$no++;
					@endphp
					@endforeach
			</tbody>
		</table>

		@if($bpb->status==0)
			<div class="mt-4 btn-group">

				<a href="{{ route('logistic.bpb.edit',['id' => Hashids::encode($bpb->id)]) }}" class="btn btn-outline-dark text-uppercase fsz-sm fw-600 mr-1" id="btn-edit"><i class="fa fa-edit mR-10"></i>Edit Draft</a>

				<form class="delete" action="{{ route('logistic.bpb.delete', ['id' => $bpb->id]) }}" id="bpb_delete" method='POST'>
					{{ csrf_field() }}
					<button class='btn btn-danger mr-1 text-uppercase fsz-sm fw-600' id="btn-delete"><i class="fa fa-trash mR-10"></i>Hapus Draft</button>
				</form>

				{!! Form::model($bpb, [
						'action' => ['Logistic\BpbController@publish', $bpb->id],
						'method' => 'POST',
						'id' => 'bpb_publish',
					])
				!!}
					<input type="hidden" name="companyCode" value="{{$bpb->companyCode}}">
					<input type="hidden" name="locationCode" value="{{$bpb->locationCode}}">
					<input type="hidden" name="locationID" value="{{$bpb->location_id}}">
					@foreach ($bpb_items as $item)
						<input name="product_id[]" type="hidden" value="{{ $item->product_id }}" >
						<input name="qty[]" type="hidden" value="{{  $item->qty }}" >
						<input name="no_po[]" type="hidden" value="{{ $item->noPO }}">
                        <input name="price[]" type="hidden" value="{{ $item->price }}">
						<input name="discount[]" type="hidden" value="{{ $item->price_discount }}">
							<input name="spb_item_id[]" type="hidden" value="{{ $item->idKoli }}">
					@endforeach

                <button class="btn btn-success text-uppercase fsz-sm fw-600" type="submit" name="publish" id="btn-submit" value="submit"><i class="fa fa-send mR-10"></i>Publish</button>
				{!! Form::close() !!}
			</div>
		@endif

	</div>
</div>

@stop


@section('js')

	<script  type='text/javascript'>
	    function printExternal(url) {
			var printWindow = window.open(url, 'Print', 'left=200, top=200, width=950, height=800, toolbar=0, resizable=0');
			printWindow.addEventListener('load', function() {
				printWindow.print();
			}, true);
        }

        $(document).on("click", "#btn-delete", function(e) {
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah anda yakin untuk menghapus Data?',
                type: 'error',
                showCancelButton: true,
                confirmButtonColor: 'null',
                cancelButtonColor: 'null',
                confirmButtonClass: 'btn btn-danger',
                cancelButtonClass: 'btn btn-primary',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
            }).then(res => {
                if (res.value) {
                    $('#btn-edit').attr('disabled', true);
                    $('#btn-delete').attr('disabled', true);
                    $('#btn-submit').attr('disabled', true);
                    $('#btn-delete').html('<span class="spinner"><i class="fa fa-spinner fa-spin"></i></span> Deleting Draft SPB');
                    Swal.fire({
                        title: 'Deleting Draft SPB',
                        html: 'Don\'t refresh or close your browser until process is completed',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        width: '700px',
                        onBeforeOpen: () => {
                            Swal.showLoading();
                        },
                    });
                    $("#bpb_delete").submit();
                }
            });
        });


        $(document).on("click", "#btn-submit", function(e) {
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah anda yakin melanjutkan ini?',
                type: 'question',
                showCancelButton: true,
                confirmButtonColor: 'null',
                cancelButtonColor: 'null',
                confirmButtonClass: 'btn btn-danger',
                cancelButtonClass: 'btn btn-primary',
                confirmButtonText: 'Ya, lanjut',
                cancelButtonText: 'Batal',
            }).then(res => {
                if (res.value) {
                    $('#btn-edit').attr('disabled', true);
                    $('#btn-delete').attr('disabled', true);
                    $('#btn-submit').attr('disabled', true);
                    $('#btn-submit').html('<span class="spinner"><i class="fa fa-spinner fa-spin"></i></span> Publishing SPB');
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
                    $("#bpb_publish").submit();
                }
            });
        });

	</script>
@stop
