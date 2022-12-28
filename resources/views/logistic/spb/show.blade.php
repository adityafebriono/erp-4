@extends('admin.default')

@section('page-header')
	View SPB <small>{{ $spb->doc_no }}</small>
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.spb.index') }}">Surat Pengantar Barang</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
@endsection

@section('content')

<div class="mB-40">
	<div class="bgc-white p-30 bd">
		<div class="row mb-1 justify-content-end">
			<div class="col-sm-6">
				<a class="btn btn-outline float-right" href="{{ route('logistic.spb.print',['id' => Hashids::encode($spb->id) ,'type' => 'print']) }}" title="Download Excel"><i class="fa fa-file-pdf-o text-danger icon-lg"></i></a>
			</div>
		</div>
		<div class="d-block">
			<ul class="nav nav-tabs" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" data-toggle="tab" href="#tab1" role="tab">SPB</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" data-toggle="tab" href="#tab3" role="tab">Histori</a>
				</li>
			</ul>
		</div>

		<div class="tab-content mT-30" >
  			<div class="tab-pane active" id="tab1" role="tabpanel" aria-labelledby="tab1">


		<table style="width:100%;text-align:center;margin-top:20px">
			<tr>
				<td class="border-0 text-center">
					<span style="font-weight:bold; font-size: 17px;text-decoration:underline"> SURAT PENGANTAR BARANG </span><br>
					<span style="font-weight:bold; font-size: 14px;">PROJECT - {{ $spb->locationName }} </span>
				</td>
			</tr>
		</table>
		<hr>
		@php
			$koli = [];
		@endphp
		@foreach ($spb_items as $data)
			<?php $koli []= $data->no_koli;?>
		@endforeach

		<table style="width:100%;">
			<tr>
				<td class="border-0" style="width:33.3%">
					Kepada Yth, <br>
					@if($spb->type =="SPB Cargo"  || $spb->type =="SPB Hand Carry" )
						<strong>{{ $spb->expedition }}</strong><br>
						{{ $spb->expeditionAddress }}
						<table class="border-0">
							<tr>
								<td class="border-0 p-0">Up</td>
								<td class="border-0 p-0">: {{ $spb->delivered_pic }}  </td>
							</tr>
							<tr>
								<td class="border-0 p-0">Telp</td>
								<td class="border-0 p-0">: {{ $spb->delivered_pic_telp }} </td>
							</tr>
						</table>
					@else
						<strong>{{  $supplier->name }}</strong>
						<table class="border-0">
							<tr>
								<td class="border-0 p-0">Up</td>
								<td class="border-0 p-0">: {{ $supplier->supplierPIC }}  </td>
							</tr>
							<tr>
								<td class="border-0 p-0">Telp</td>
								<td class="border-0 p-0">: {{ $supplier->supplierTelp }} </td>
							</tr>
							<tr>
								<td class="border-0 p-0">Email</td>
								<td class="border-0 p-0">: {{ $supplier->supplierEmail }} </td>
							</tr>
						</table>
					@endif
				</td>
				<td class="border-0" style="width:33.3%"></td>
				<td class="border-0" style="width:33.3%">
					<table style="width:100%">
						<tr>
							<td style="font-weight:bold;"> TOTAL </td>
							<td>: {{ max($koli) }} KOLI</td>
						</tr>
						<tr>
							<td style="font-weight:bold;">NO. SPB </td>
							<td>: {{ $spb->doc_no }} </td>
						</tr>
						<tr>
							<td style="font-weight:bold;">Tgl SPB </td>
							<td>: {{  date('d/m/Y', strtotime($spb->date_transaction)) }} </td>
						</tr>
						<tr>
							<td style="font-weight:bold;">Catatan </td>
							<td>: {{ $spb->notes }} </td>
						</tr>
					</table>
				</td>
			</tr>
		</table>

		@if($spb->type =="SPB Vendor-Cargo")
			<table  style="width:100%;">
				<tr>
					<td class="border-0" style="width:33.3%">
						Mohon dikirimkan barang kami kepada : <br>
						<strong>{{ $spb->expedition }}</strong><br>
						{{ $spb->expeditionAddress }}
						<table class="border-0">
							<tr>
								<td class="border-0 p-0">Up</td>
								<td class="border-0 p-0">: {{ $spb->delivered_pic }}  </td>
							</tr>
							<tr>
								<td class="border-0 p-0">Telp</td>
								<td class="border-0 p-0">: {{ $spb->delivered_pic_telp }} </td>
							</tr>
						</table>
					</td>
					<td class="border-0" style="width:33.3%"></td>
					<td class="border-0" style="width:33.3%">
						Dan diteruskan kepada :
						<br>
						<strong>{{ strtoupper($spb->companyName) }}</strong> ({{ $spb->locationName }})
						<br>{{ $spb->locationAddress }}
						<table class="border-0">
							<tr>
								<td class="border-0 p-0">Up</td>
								<td class="border-0 p-0">: {{ $spb->received_pic }}  </td>
							</tr>
							<tr>
								<td class="border-0 p-0">Telp</td>
								<td class="border-0 p-0">: {{ $spb->received_pic_telp }} </td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		@else
			<table class="border-0 mt-3">
				<tr>
					<td class="border-0" style="width:33.3%">
						Mohon dikirimkan barang kami kepada : <br>
						<strong>{{ strtoupper($spb->companyName) }}</strong> ({{ $spb->locationName }})
						<br>{{ $spb->locationAddress }}
						<table class="border-0">
							<tr>
								<td class="border-0 p-0">Up</td>
								<td class="border-0 p-0">: {{ $spb->received_pic }}  </td>
							</tr>
							<tr>
								<td class="border-0 p-0">Telp</td>
								<td class="border-0 p-0">: {{ $spb->received_pic_telp }} </td>
							</tr>
						</table>
					</td>
					<td class="border-0" style="width:33.3%"></td>
					<td class="border-0" style="width:33.3%">
					</td>
				</tr>
			</table>
		@endif


		<p class="mt-3">Adapun perincian barang yang kami kirim sebagai berikut :</p>

			<table class="table table-bordered">
				<thead>
					<tr>
						<th style="width:50px">No</th>
						<th>Nama Barang</th>
						<th class="text-center">No. Koli</th>
						<th class="text-center">QTY</th>
						<th class="text-center">DPM-{{$spb->companyCode}}-{{$spb->locationCode}}</th>
						<th class="text-center">PO-{{$spb->companyCode}} </th>
						<th class="text-center">LPB-{{$spb->companyCode}}-{{$spb->locationCode}} </th>
						<th class="text-center">Kapal/Departemen</th>
						<th class="text-center">Supplier</th>
						<th class="text-center" style="width:200px">Notes</th>
						<th class="text-center">QR</th>
					</tr>
				</thead>
				<tbody>
						@php
							$no = 1;
						@endphp
						@foreach ($spb_items as $data)
							<input type="hidden" name="supplierID" value="{{ $data->supplierID }}">
							<?php
								$dpm =  explode('-',$data->noDPM );
								$noDPM = $dpm['3'].'-'.$dpm['4'];

								$po =  explode('-',$data->noPO );
								$count_po = count($po);
								if($count_po == 4){
									$noPO = $po['2'].'-'.$po['3'];
								}elseif($count_po == 5){
									$noPO = $po['2'].'-'.$po['3'].'-'.$po['4'];
								}else{
									$noPO = $po['2'].'-'.$po['3'].'-'.$po['4'].'-'.$po['5'];
							}

								$lpb =  explode('-',$data->noLPB );
								$noLPB = $lpb['3'].'-'.$lpb['4'];
							?>
							<tr>
								<td>{{ $no }}</td>
								<td>
									[{{ $data->productCode }}] {{ $data->product }}
									<br>{!! $data->productPartNumber != NULL ? '<small> PN: '.$data->productPartNumber.'</small>' : '' !!}
									{!! $data->productBrand != NULL ? '<small>Brand: '.$data->productBrand.'</small>' : '' !!}
									<br>{!! $data->specification !!}
								</td>
								<td class="text-center">{{ $data->no_koli }}</td>
								<td class="text-center">{{ $data->qtyKoli }} {{ $data->measure }}</td>
								<td class="text-center">{{ $noDPM  }}</td>
								<td>{{ $noPO }}</td>
								<td>{{ $noLPB }}</td>
								<td>{{ $data->department }}</td>
								<td>{{ $data->supplier }}</td>
								<td>{!! $data->annotation !!}</td>
								<td class="text-center">{!! QrCode::size(80)->generate($data->uuid); !!}</td>
							</tr>
							@php
								$no++;
							@endphp

						@endforeach

				</tbody>

			</table>
			<hr>
			@if($spb->status==0)
				<div class="mt-4 btn-group">

					<a href="{{ route('logistic.spb.edit',Hashids::encode($spb->id)) }}" class="btn btn-light mr-1 text-uppercase fsz-sm fw-600">Edit Draft</a>

					<form class="delete" action="{{ route('logistic.spb.delete', ['id' => $spb->id]) }}" method='POST'>
						{{ csrf_field() }}
						<button class='btn btn-danger mr-1 text-uppercase fsz-sm fw-600 '>Hapus Draft</button>
					</form>

					{!! Form::model($spb, [
							'action' => ['Logistic\SpbController@publish', $spb->id],
							'method' => 'POST',
							'files' => true
						])
					!!}
						<input type="hidden" name="tipe" value="{{ $spb->type }}">
						<input type="hidden" name="location_id" value="{{ $spb->location_id }}">
						<input class="btn btn-success text-uppercase fsz-sm fw-600"  type="submit" name="publish" id="btn-submit" value="Publish">
					{!! Form::close() !!}
				</div>
			@endif

		</div>

			<div class="tab-pane" id="tab3" role="tabpanel" aria-labelledby="tab3">
				<div class="timeline">
					<div class="timeline__group">
						<?php foreach($spb_history as $val){?>
							<div class="timeline__box">
								<div class="timeline__date"></div>
								<div class="timeline__post">
									<div class="timeline__content">
										<?php
											$employeeName = $val->employee;
											echo "<span>". date('d/m/Y H:i A',strtotime($val->created_at)). "</span><br>";
											echo "<strong>".ucwords(strtolower($employeeName))."</strong> ";
											if($val->jenis=='insert'){
												echo  "melakukan pengajuan SPB ";
											}elseif($val->jenis=='draft'){
												echo  "melakukan pengajuan SPB dengan status Draft</p>";
											}else{
												echo  "melakukan publish SPB ";
											}
										 ?>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>

		</div>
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
	</script>
@stop
