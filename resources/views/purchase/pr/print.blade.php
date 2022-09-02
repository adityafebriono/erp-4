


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
	
	@yield('css')

</head>

<div class="mB-40">
	<div class="p-30">
		<table class="table border-0">
			<tr>
				<td class="border-0" style="width:50%"> 
					<strong>{{ $pr->company }}</strong><br>
					{!! $pr->companyAddress !!}<br>
					Telp. {{ $pr->companyTelp }} Fax. {{ $pr->companyFax }}
				</td>
				<td class="border-0 text-right" style="width:50%"> 
					<span class="text-bold" style="font-weight:bold; font-size: 17px;text-decoration:underline"> PURCHASE REQUISITION </span> <br>
					{{ $pr->doc_no }}
				</td>
			</tr>
		</table>

		<table class="table border-0">
			<tr>
				<td class="border-0">
					<table>
						<tr>
							<td class="border-0 p-0">Tanggal Terbit</td>
							<td class="border-0 p-0">: {{  date('d M Y', strtotime($pr->created_at))  }} </td>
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
					<table>
						<tr>
							<td class="border-0 p-0">Kategori </td>
							<td class="border-0 p-0">: {{ $pr->category }} </td>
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

		<h6 class="mT-30">Daftar Barang</h6>
		<table class="table table-bordered">
			<thead>
				<th>No</th>
				<th>Nama Barang</th>
				<th>Spesifikasi/Catatan</th>
				<th>QTY</th>
				<th>Flag</th>
				<th>Tgl Dibutuhkan</th>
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
								{{ $item->notes }}
							</td>
							@if ($item->po_status == 2)
								<td>{{ $item->qty_parsial }} {{ $item->measure }}</td>
							@else
								<td>{{ $item->qty}} {{ $item->measure }}</td>
							@endif
							<td>{{ $item->flag == "normal" ? "Normal" : "Urgent" }}</td>
							<td>{{ date('d/m/Y',strtotime( $item->needed_on_date)) }}</td>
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
	</div>
</div>
	
</body>

</html>