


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
					<img src="{{ asset('images/logo-shipping.jpeg') }}" alt="Logo" style="width:80px;left:10px;" >
				</td>
				<td class="border-0" style="width:60%"> 
					<span class="text-uppercase" style="font-weight:bold;font-size:18px">{{ config('app.company_name') }}</span><br>
					{!! config('app.company_address') !!} <br>
					Telp: {{ config('app.company_telp') }} Website: {{ config('app.company_web') }}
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
							<td class="border-0 p-0">Nomor PO</td>
							<td class="border-0 p-0">: {{ $bpb->purchaseOrder->doc_no }}  </td>
						</tr>
						<tr>
							<td class="border-0 p-0">Nomor DPM</td>
							<td class="border-0 p-0">: {{ ($bpb->purchaseOrder) ? $bpb->purchaseOrder->purchaseRequisition->dpm_no : '' }}  </td>
						</tr>
						<tr>
							<td class="border-0 p-0">Supplier</td>
							<td class="border-0 p-0">: {{ ($bpb->purchaseOrder) ? $bpb->purchaseOrder->supplier->name : ''  }}  </td>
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
							<td class="border-0 p-0">Project</td>
							<td class="border-0 p-0">: {{ ($bpb->purchaseOrder) ? $bpb->purchaseOrder->purchaseRequisition->project->name : ''  }}  </td>
						</tr>
						<tr>
							<td class="border-0 p-0">Kapal/Department</td>
							<td class="border-0 p-0">: {{ ($bpb->purchaseOrder) ? $bpb->purchaseOrder->purchaseRequisition->department->name : ''  }}  </td>
						</tr>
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
					<th >QTY</th>
					<th style="width:150px">Nomor DPM</th>
					<th style="width:150px">Nomor PR</th>
					<th class="text-center">Catatan </th>
				</tr>
				
			</thead>
			<tbody>
					@php
						$no = 1;
					@endphp
					@foreach ($bpb_items as $item)
						<tr>
							<td>{{ $no }}</td>
							<td>[{{ $item->productCode }}] - {{ $item->product }} <br>
								{!! $item->productPartNumber != NULL ? '<small> PN: '.$item->productPartNumber.'</small>' : '' !!} 
								{!! $item->productBrand != NULL ? '<small>Brand: '.$item->productBrand.'</small>' : '' !!}
							</td>
							<td>{{ $item->qty }} {{ $item->measure }}</td>
							<td>{{ $item->noDPM }}</td>
							<td>{{ $item->noPR }}</td>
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
				<td class="p-0 text-center"><small>Logistics Site</small></td>
			</tr>
		</table>
		<strong>NOTE: </strong>
		<p>{!! $bpb->notes !!}</p>
	</div>
</div>
	
</body>

</html>