


<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title> ERP SHIPPING </title>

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
		<div class="text-center">
			<span class="text-bold" style="font-weight:bold; font-size: 17px;text-decoration:underline"> LAPORAN PENERIMAAN BARANG </span> <br>
			{{ $lpb->doc_no }}
		</div>
		<table class="table border-0">
			<tr>
				<td class="border-0 text-center" style="width:70%"> 
					<table class="table border-0 text-left">
						<tbody>
							<tr>
								<td class="border-0 p-0" style="width: 200px !important;">No. PO </td>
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
							<tr>
								<td class="border-0 p-0">Kapal / Departement </td>
								<td class="border-0 p-0">: {{ $lpb->department }} </td>
							</tr>
						</tbody>
					</table>
				</td>
				<td class="border-0" style="width:30%; vertical-align:top;">
					<div class="border p-10" style="margin-top:25px;">
						SUPPLIER:<br>
						<strong>{{ $lpb->supplier }}</strong><br>
						{{ $lpb->supplierPIC }}<br>
						Telp. {{ $lpb->supplierTelp }} <br>Email. {{ $lpb->supplierEmail }}
					</div>
				</td>
			</tr>
		</table>
        <div style="font-weight:bold;">
            CHECKED BY : {{strtoupper($lpb->received_by)}}
        </div>
		<table class="table table-bordered mt-4">
			<thead>
				<tr>
					<th rowspan="2" style="width:50px">No</th>
					<th rowspan="2" style="width:300px">Nama Barang</th>
					<th rowspan="2" >Spesifikasi</th>
					<th colspan="2" class="text-center">Jumlah </th>
					<th rowspan="2" style="width:75px" class="text-center">Satuan</th>
					<th rowspan="2" class="text-center">Catatan</th>
				</tr>
				<tr>
					<th style="width:75px" class="text-center">Dipesan</th>
					<th style="width:75px" class="text-center">Diterima</th>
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
								[{{ $item->productCode }}] - {{ $item->product }} <br>
                                <small>
                                    {!! $item->productPartNumber != NULL ? 'PN/Spec: '.$item->productPartNumber : 'PN/Spec: -' !!}<br>
                                    {{ $item->productBrand != NULL ? 'Brand: '.$item->productBrand : 'Brand: -' }}
                                </small>
							</td>
							<td>{!! $item->specification !!}</td>
							<td class="text-center">{{ $item->qtyPO }}</td>
							<td class="text-center">{{ $item->qty }}</td>
							<td>{{ $item->measure }}</td>
							<td>{{ $item->notes }}</td>
						</tr>
					@php
						$no++;
					@endphp
					@endforeach
			</tbody>
		</table>
        {{-- <table style="position: absolute; right:120px;margin-top:50px;">
            <thead>
                <tr>
                    <th style="text-align: center;">
                        CHECKED BY
                    </th>
                </tr>
                <tr>
                    <th style="height: 100px;">

                    </th>
                </tr>
                <tr>
                    <th style="text-align: center;">
                    {{strtoupper($lpb->received_by)}}
                    </th> 
                </tr>
            </thead>
        </table> --}}
	</div>
</div>
	
</body>

</html>