


<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Styles -->
	<link href="{{ mix('/css/app.css') }}" rel="stylesheet"> 
	<link href="{{ asset ('/css/custom.css') }}" rel="stylesheet"> 
	<style>
		.table td{
			padding: .5rem !important;
		}
	</style>

</head>

<div class="mB-40">
	<div class="p-30">
		<table class="table border-0">
			<tr>
			<td class="border-0 p-0" style="width:80px" > 
					<img src="{{ asset('storage'.$ttb->companyLogo) }}" alt="Logo"  style="width:70px" >
				</td>
				<td class="border-0" style="width:60%"> 
					<strong>{{ $ttb->company }}</strong><br>
					SITE {{ $ttb->location }} <br>
					{!! $ttb->locationAddress !!}<br>
					Telp. {{ $ttb->locationTelp }}
				</td>
				<td class="border-0" style="width:33%"> 
					<strong>{{ $lpb->company }}</strong><br>
					{!! $lpb->companyAddress !!}<br>
					Telp. {{ $lpb->companyTelp }} Fax. {{ $lpb->companyFax }}
				</td>
				<td class="border-0 text-center" style="width:33%"> 
						<span class="text-bold" style="font-weight:bold; font-size: 17px;text-decoration:underline"> LAPORAN PENERIMAAN BARANG </span> <br>
						{{ $lpb->doc_no }}
						<br>
						<table class="table border-0 text-left">
						<tr>
							<td colspan="2" class="border-0"> </td>
						</tr>
						<tr>
							<td class="border-0 p-0">No. PO </td>
							<td class="border-0 p-0">: {{ $lpb->po_no }} </td>
						</tr>
						<tr>
							<td class="border-0 p-0">No. PR </td>
							<td class="border-0 p-0">: {{ $lpb->pr_no }} </td>
						</tr>
						<tr>
							<td class="border-0 p-0">No. DPM </td>
							<td class="border-0 p-0">: {{ $lpb->dpm_no }} </td>
						</tr>
					</table>
				</td>
				<td class="border-0" style="width:33%">
					<div class="border p-10">
						SUPPLIER:<br>
						<strong>{{ $lpb->supplier }}</strong><br>
						{{ $lpb->supplierPIC }}<br>
						Telp. {{ $lpb->picTelp }} Email. {{ $lpb->picEmail }}
					</div>
				</td>
			</tr>
		</table>

		<table class="table table-bordered mt-4">
			<thead>
				<tr>
					<th rowspan="2" style="width:50px">No</th>
					<th rowspan="2" style="width:300px">Nama Barang</th>
					<th rowspan="2" >Spesifikasi</th>
					<th colspan="2" class="text-center">Jumlah </th>
					<th rowspan="2" class="text-center">Satuan</th>
					<th rowspan="2" class="text-center">Catatan</th>
				</tr>
				<tr>
					<th style="width:150px" class="text-center">Dipesan</th>
					<th style="width:150px" class="text-center">Diterima</th>
				</tr>
			</thead>
			<tbody>
					@php
						$no = 1;
					@endphp
					@foreach ($lpb_items as $item)
						<tr>
							<td>{{ $no }}</td>
							<td style="width:300px">
								{{ $item->productCode }} - {{ $item->product }}
								<br>
								{!! $item->productPartNumber != NULL ? '<br> PN: '.$item->productPartNumber : '' !!}  {{ $item->productBrand != NULL ? 'Brand: '.$item->productBrand : '' }}
							</td>
							<td>{{ $item->specification }}</td>
							<td>{{ $item->qtyPO }}</td>
							<td>{{ $item->qty }}</td>
							<td>{{ $item->measure }}</td>
							<td>{{ $item->notes }}</td>
						</tr>
					@php
						$no++;
					@endphp
					@endforeach
			</tbody>
		</table>
	</div>
</div>
	
</body>

</html>