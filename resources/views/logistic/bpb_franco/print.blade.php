


<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ERP Shipping') }}</title>

    <!-- Styles -->
	<link href="{{ mix('/css/app.css') }}" rel="stylesheet"> 
	<link href="{{ asset ('/css/custom.css') }}" rel="stylesheet"> 
	

</head>

<div class="mB-40">
	<div class="p-30">
		<table class="table border-0">
			<tr>
				<td class="border-0 p-0" style="width:80px" > 
					<img src="{{ asset('storage'.$bpb->companyLogo) }}" alt="Logo"  style="width:70px" >
				</td>
				<td class="border-0" style="width:60%"> 
					<strong>{{ $bpb->companyName }}</strong><br>
					SITE {{ $bpb->locationName }} <br>
					{!! $bpb->locationAddress !!}<br>
					Telp. {{ $bpb->locationTelp }}
				</td>
				<td class="border-0 text-right"> 
					<span style="font-weight:bold; font-size: 17px;text-decoration:underline"> BUKTI PENERIMAAN BARANG </span> <br>
					{{ $bpb->doc_no }} 
				</td>
			</tr>
			
		</table>



		<table class="table border-0">
			<tr>
				<td class="border-0" style="width:33.3%"> 
					<table class="border-0 table">
						<tr>
							<td class="border-0 p-0">Nomor SPB</td>
							<td class="border-0 p-0">: {{ $bpb->noSPB }}  </td>
						</tr>
						<tr>
							<td class="border-0 p-0">Penerima</td>
							<td class="border-0 p-0">: {{ $bpb->received_by }}  </td>
						</tr>
					</table>
				</td>
				<td class="border-0" style="width:33.3%"></td>
				<td class="border-0" style="width:33.3%"> 
					<table class="border-0 table">
						<tr>
							<td class="border-0 p-0">Tgl Pembuatan BPB</td>
							<td class="border-0 p-0">: {{ date('d M Y',strtotime($bpb->created_at)) }} </td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<?php 
			$bpbNo =  explode('-',$bpb->doc_no);
		?>
		<p>Adapun perincian barang yang kami terima sebagai berikut:</p>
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
							<td>[{{ $item->productCode }}] - {{ $item->product }} <br>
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
							<td>{!! $item->description !!}</td>
						</tr>
					@php
						$no++;
					@endphp
					@endforeach
			</tbody>
		</table>
		<table class="table m-0  table-bordered">
			<tr>
				<td class="p-0 text-center">Prepared by:</td>
				<td class="p-0 text-center">Checked by:</td>
				<td class="p-0 text-center">Received by:</td>
				<td class="p-0 text-center">Checked by:</td>
			</tr>
			<tr>
				<td><br><br><br></td>
				<td><br><br><br></td>
				<td><br><br><br></td>
				<td><br><br><br></td>
			</tr>
			<tr>
				<td class="p-0 text-center"><small>{{ $bpb->created }}</small></td>
				<td class="p-0 text-center"></td>
				<td class="p-0 text-center"> <small>{{ $bpb->received_by }}</small></td>
				<td class="p-0 text-center"></td>
			</tr>
			<tr>
				<td class="p-0 text-center"><small>Logistics</small></td>
				<td class="p-0 text-center"><small>Logistics</small></td>
				<td class="p-0 text-center"></td>
				<td class="p-0 text-center"><small>Logistics {{ $bpb->locationName }}</small></td>
			</tr>
		</table>
		<strong>NOTE: </strong>
		<p>{!! $bpb->notes !!}</p>
	</div>
</div>
	
</body>

</html>