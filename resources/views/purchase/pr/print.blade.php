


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
		.table td,
		.table th {
			padding: 0.2em 0.6em !important;
			vertical-align: middle !important;
		}

		body {
			font-size: 10pt;
		}

		body {
			margin: 0;
			font-family: "Tahoma";
		}

		header, footer {
			width: 100%; 
			height:2.4in;
		}

		header {
			top: 0;
		}

		footer,
		aside,
		nav,
		form,
		iframe,
		.menu,
		.hero,
		.adslot {
			display: none;
		}

		.table-bordered th,
		.table-bordered td,
		.border {
			border: 1px solid #555 !important;
		}

		.border-0 {
			border: 0;
		}

		@media print {
			@page {
				margin: 0.5cm 0.6cm;
				size: letter;
			}

			body,
			@page {
				box-shadow: 0;
				-webkit-transform: rotate(-90deg) scale(.68, .68);
				-moz-transform: rotate(-90deg) scale(.58, .58)
			}
			.purchase_page { page-break-before: always }

			table.paging thead td, table.paging tfoot td {
				height: 2.4in;
			}

			header, footer {
				position: fixed;
			}
			
			footer {
				bottom: 0;
			}
		}
	</style>
</head>
<body>
	<header>
		<table class="table border-0">
			<tr>
				<td class="border-0" style="width:50%"> 
					<strong>{{ $pr->company }}</strong><br>
					{!! $pr->companyAddress !!}<br>
					Telp. {{ $pr->companyTelp }} Fax. {{ $pr->companyFax }}
				</td>
				<td class="border-0 text-right" style="width:50%"> 
					<span class="text-bold" style="font-size: 17px;text-decoration:underline"> PURCHASE REQUISITION </span> <br>
					<span class="text-bold" style="font-weight:bold; font-size: 17px;"> {{ $pr->doc_no }} </span> <br>
					Tanggal Terbit : {{  date('d M Y', strtotime($pr->created_at))  }}
				</td>
			</tr>
		</table>
		<table class="table border-0">
			<tr>
				<td class="border-0">
					<table class="table">
						<tr>
							<td class="border-0 p-0">Nomor DPM</td>
							<td class="border-0 p-0">: {{ $pr->no_dpm }} </td>
						</tr>
						<tr>
							<td class="border-0 p-0">Departemen </td>
							<td class="border-0 p-0">: {{ $pr->department }} </td>
						</tr>
						<tr>
							<td class="border-0 p-0">Project </td>
							<td class="border-0 p-0">: {{ $pr->project }} </td>
						</tr>
					</table>
				</td>
				<td class="border-0">
					<table class="table">
						<tr>
							<td class="border-0 p-0">Tipe DPM </td>
							<td class="border-0 p-0">: {{ strtoupper($pr->type) }} </td>
						</tr>
						<tr>
							<td class="border-0 p-0">Deskripsi DPM</td>
							<td class="border-0 p-0">: {{ $pr->description }} </td>
						</tr>
						<tr>
							<td class="border-0 p-0">DPM Dibuat Oleh </td>
							<td class="border-0 p-0">: {{ $pr->created }}</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</header>

	<table class="paging" style="width: 100%">
		<thead>
			<tr><td>&nbsp;</td></tr>
		</thead>
		<tbody>
			<tr>
				<td>
					<table class="table table-bordered">
						<thead>
							<th>No</th>
							<th>Nama Barang</th>
							<th  style="width:200px">Catatan</th>
							<th>QTY</th>
							<th>Flag</th>
							<th>Tgl Dibutuhkan</th>
							<th>Status</th>
						</thead>
						<tbody>
							@if (count($pr_items) > 0)
								@php
									$no = 1
								@endphp
								@foreach ($pr_items as $item)
									<tr data-entry-id="{{ $item->id }}">
										<td>{{ $no }}</td>
										<td>
											{{ $item->product }}
											<br>
											{{ $item->productPartNumber != NULL ? 'PN: '.$item->productPartNumber : '' }}  
											{{ $item->productBrand != NULL ? 'Brand: '.$item->productBrand : '' }}
										</td>
										<td>
											{!! $item->notes !!}
										</td>
										@if ($item->po_status == 2)
											<td>{{ $item->qty_parsial }} {{ $item->measure }}</td>
										@else
											<td>{{ $item->qty}} {{ $item->measure }}</td>
										@endif
										<td>{{ $item->flag == "normal" ? "Normal" : "Urgent" }}</td>
										<td>{{ date('d/m/Y',strtotime( $item->needed_on_date)) }}</td>
										<td>{!! getStatusItemPR($item->pr_status, $item->po_status, $item->qty_parsial,$pr->type,'raw') !!} </td>
									</tr>
								@php
									$no++
								@endphp
								@endforeach
							@else
								<tr>
									<td colspan="8">@lang('global.app_no_entries_in_table')</td>
								</tr>
							@endif
						</tbody>
					</table>
				</td>
			</tr>
			<tr>
				<td>
					@if ($pr->mr_file)
						@if($num_page == 1)
							<div class="purchase_page">
								<img src="{{ asset('storage/mr_file/'.$pr->doc_no.'.jpg') }}" style="width:90%;height:auto"> 
							</div>
						@else
							@for ($i = 0; $i < $num_page; $i++)
								<div class="purchase_page">
									<img src="{{ asset('storage/mr_file/'.$pr->doc_no.'-'.$i.'.jpg') }}" style="width:90%;height:auto">
								</div>
							@endfor
						@endif
					@endif
				</td>
			</tr>
		</tbody>
	</table>


</body>

</html>
