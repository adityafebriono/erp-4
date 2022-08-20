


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
	
	@yield('css')
	<style>
		body{
			font-size: 9pt;
		}
		@media print {
			body, @page {
				margin: 0;
				box-shadow: 0;
			}
			html, body {
				margin: 0;
				display: block;
				font-family: "Calibri";
				/*font-size: auto; NOT A VALID PROPERTY */
			}
			@page {
				size: letter;
			}
			header, footer, aside, nav, form, iframe, .menu, .hero, .adslot {
				display: none;
			}
			.table-bordered th, .table-bordered td,.border {
				border: 1px solid #555 !important;
			}
			.border-0{
				border: 0;
			}
		}
	</style>
</head>
	
<body onload="window.print()">
	<table class="table table-bordered" style="border:1px solid #000">
		<thead>
			<tr>
				<th width="50px" style="font-weight:bold;">NO</th>
				<th style="width:180px;font-weight:bold;rtical-align:top">NOMOR PR</th>
				<th style="width:250px;	font-weight:bold">NAMA BARANG</th>
				<th style="width:250px;font-weight:bold">SPESIFIKASI DAN CATATAN</th>
				<th class="text-center" style="font-weight:bold">QTY</th>
				<th style="font-weight:bold">SATUAN</th>
				<th style="font-weight:bold">CATATAN</th>
				<th style="width:150px;font-weight:bold">DPH</th>
				<th style="width:180px;font-weight:bold;rtical-align:top">TANGGAL BUAT</th>
			</tr>
		</thead>
		<tbody>
		@php 
			$no = 1
		@endphp
		@foreach($pr as $val)
			<?php 
				$row      = count($val);
				$rowspan  = false;
				if($row > 1){
					$rowspan  = true;
				}
				$first = 1;
			?>
			@foreach($val as $item)
				
				<tr>
					@if($first == 1 && $rowspan)
						<td rowspan="{{ $row }}" style="vertical-align:top !important;text-align:center;">{{ $no }}</td>
						<td rowspan="{{ $row }}" style="vertical-align:top !important">{{ $item->doc_no }}</td>
					@else
						@if($rowspan == false )
							<td style="vertical-align:top !important;text-align:center">{{ $no }}</td>
							<td style="vertical-align:top !important;">{{$item->doc_no }}</td>
						@endif
					@endif
					<td>
						{{ $item->productName }} {!! $item->productPartNumber != NULL ? '<br> PN: '.$item->productPartNumber : '' !!} 
					</td>
					<td>
						{{ $item->productBrand != NULL ? 'Brand: '.$item->productBrand : '' }}
						{{ $item->notes }}
					</td>
					<td class="text-right">{{ $item->qty }}</td>
					<td>{{ $item->measure }}</td>
					<td>{{ $item->notes}}</td>
					<td></td>
					@if($first == 1 && $rowspan)
						<td rowspan="{{ $row }}" style="vertical-align:top !important">{{ date('d-m-Y', strtotime($item->created_at)) }}</td>
					@else
						@if($rowspan == false )
							<td style="vertical-align:top !important">{{ date('d-m-Y', strtotime($item->created_at)) }}</td>
						@endif
					@endif
				</tr>
				@php 
					$first++;
				@endphp
			@endforeach
			@php 
				$no++
			@endphp
		@endforeach
		</tbody>
	</table>
	
</body>

</html>