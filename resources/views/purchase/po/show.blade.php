@extends('layouts.app')

@section('page-header')
    Purchase Order 
@endsection

@section('breadcrumbs')
<ol class="breadcrumb">
	<li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
	<li class="breadcrumb-item"><a href="{{ route('purchasing.po.index') }}">Purchase Order</a></li>
	<li class="breadcrumb-item active" aria-current="page">Detail</li>
</ol>
@endsection

@section('content')
<style>
	.table td,
	.table th {
		padding: 0.3em 0.6em !important;
		vertical-align: middle !important;
	}
</style>
<div class="mB-40">
	<div class="bgc-white p-30 bd">
		<div class="row mb-1 justify-content-end">
			<div class="col-sm-6">
				<a class="btn btn-outline float-right" href="#" title="Print Data" onclick='printExternal("/purchasing/po_print/{{ Hashids::encode($po->id) }}/print")'><i class="ti-printer icon-lg"></i></a>
			</div>
		</div>
		<div class="d-block">
			<ul class="nav nav-tabs" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" data-toggle="tab" href="#tab1" role="tab">Purchase Order (PO)</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" data-toggle="tab" href="#tab2" role="tab">Histori</a>
				</li>
			</ul>
		</div>

		<div class="tab-content mt-5">
			<div class="tab-pane active" id="tab1" role="tabpanel" aria-labelledby="tab1">
				<h6 class="text-center font-weight-bold mB-30" style="text-decoration:underline">{{ $po->doc_no }}</h6>
				<div class="row">
					<div class="col-sm-6">
						<div class="row">
							<label class="col-sm-4">No. PR </label>
							<div class="col-sm-8">: <a href="{{ route('purchasing.pr.show', Hashids::encode($po->purchase_id)) }}" target="_blank"> {{ $po->pr_no }} </a></div>
						</div>
						<div class="row">
							<label class="col-sm-4">No. DPM </label>
							<div class="col-sm-8">: <a href="{{ route('logistic.monitoring.dpm.detail', ['id' => Hashids::encode($po->dpm_id)]) }}" target="_blank"> {{ $po->dpm_no }} </a></div>
						</div>
						<div class="row">
							<label class="col-sm-4">Departmen/Nama Kapal </label>
							<div class="col-sm-7">: {{ $po->department }}</div>
						</div>
						<div class="row">
							<label class="col-sm-4">Dibuat Oleh</label>
							<div class="col-sm-7">: {{ $po->created }} [ {{ idDate($po->created_at) }}]
							</div>
						</div>
					</div>
					<div class="col-sm-6">

						<div class="row">
							<label class="col-sm-3">Supplier</label>
							<div class="col-sm-8">:
								{{ $po->supplier }}
							</div>
						</div>
						<div class="row">
							<label class="col-sm-3">Supplier Kontak</label>
							<div class="col-sm-8">:
								{{ $po->picTitle }} {{ $po->picName }} <br> <small class="ml-2"> Telp. {{ $po->picTelp }} Email. {{ $po->picEmail }} </small>
							</div>
						</div>
						@if ($po->delivery_date != NULL)
							<div class="row  mt-2">
								<label class="col-sm-3">Tgl Pengiriman</label>
								<div class="col-sm-8">: {{ date('d M Y',strtotime( $po->delivery_date)) }}</div>
							</div>
						@endif
					
						<div class="row">
							<label class="col-sm-3">Status</label>
							<div class="col-sm-8">: {!! getStatusPO($po->status) !!}</div>
						</div>
						

					</div>
				</div>

				<table class="table table-bordered mt-5">
					<thead>
						<th style="width:30px">No</th>
						<th style="min-width:300px"> Nama Barang</th>
						<th style="min-width:250px">Spesifikasi</th>
						<th style="width:100px">Jumlah</th>
						<th style="min-width:150px">Harga Satuan</th>
						<th style="min-width:80px" class="text-center">Disc
							@if($po->discount_type == 1 && $po->discount_item == true ) 
								(%)
							@endif
						</th>
						<th style="min-width:150px">Total</th>
					</thead>
					<tbody>
						@php
						$no = 1;
						$subtotal = 0;
						@endphp
						@foreach ($po_items as $item)
							<tr>
								<td class="text-center">{{ $no }}</td>
								<td style="min-width:300px">{{ $item->product }} {!! $item->productPartNumber != NULL ? '<br> PN/Spec: '.$item->productPartNumber : '' !!}</td>
								<td style="min-width:150px">
									{!! $item->specification !!} <br>
									{{ $item->productBrand != NULL ? 'Brand: '.$item->productBrand : '' }}
								</td>
								<td>{{ $item->qty }} {{ $item->measure }}</td>
								<td>
									<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}"> {{ format_number($item->price) }} </div>
								</td>
								<td class="text-center">
									@if($po->discount_amount == 0 && $po->discount_type == 0) 
										<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}"> </div>
									@endif
									{{ format_number($item->discount) }}
								</td>
								<td class="text-right">
									<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}">
										<?php
											if($po->discount_type == 1) $total = $item->price * $item->qty - (($item->price * $item->qty) *  $item->discount / 100);
											else $total = ($item->price - $item->discount) * $item->qty;
											echo format_number($total) 
										?>
									</div>
								</td>
							</tr>
						@php
						$subtotal += $total;
						$no++;
						@endphp
						@endforeach
						<tr>
							<td colspan="4" class="border-0">
								<table>
									<tr>
										<td class="border-0 p-0" style="width: 150px;">Metode Pembayaran</td>
										<td class="border-0 p-0">: {{ $po->payment_method }}</td>
									</tr>
								</table>
							</td>
							<td colspan="2">Sub Total</td>
							<td class="text-right">
								<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}"> {{ format_number($subtotal)}} </div>
							</td>
						</tr>
						<tr>
							<td colspan="4" class="border-0">
								<table>
									<tr>
										<td class="border-0 p-0" style="width: 150px;">Price Term</td>
										<td class="border-0 p-0">: {{ $po->price_term }} {{ $po->price_term_location }}</td>
									</tr>
								</table>
							</td>
							<td colspan="2">Discount
								@if ($po->discount_item == false &&  $po->discount_type == 1 &&  $po->discount_amount != 0) 
									<small>{{ $po->discount_amount  }}%</small>
								@endif
							</td>
							<td class="text-right">
								<?php
									$total_discount = 0;	
									if ($po->discount_item == false) {
										$total_discount = $po->discount_amount;
										if ($po->discount_type == 1) $total_discount = $subtotal * ($po->discount_amount / 100);
									}
								?>
								<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}"> 
									{{ format_number($total_discount) }}
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="4" class="border-0">
								<table>
									<tr>
										<td class="border-0 p-0" style="width: 150px;">Payment Term</td>
										<td class="border-0 p-0">: {{ $po->payment_term }}</td>
									</tr>
								</table>
							</td>
							<td colspan="2">Netto</td>
							<td class="text-right">
								<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}">
									<?php
									$netto = 	$subtotal - $total_discount;
									echo format_number($netto);
									?>
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="4" class="border-0">
								<table>
									<tr>
										<td class="border-0 p-0" style="width: 150px;">Catatan</td>
										<td class="border-0 p-0">: {{ $po->notes }}</td>
									</tr>
								</table>
							</td>
							<td colspan="2">PPH <small>{{ $po->pph }}%</small></td>
							<td class="text-right">
								<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}">
									(<?php
										$pph = 	($po->pph / 100) * $netto;
										echo ($po->currency=='IDR') ? format_number(numberPrecision($pph)) : format_number($pph);
									?>)
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="4" class="border-0">
								<table>
									<tr>
										<td class="border-0 p-0" colspan="2"></td>
									</tr>
								</table>
							</td>
							<td colspan="2">PPN <small>11%</small></td>
							<td class="text-right">
								<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}">
									<?php
									$ppn = 0;
									if ($po->ppn == "11") {
										$ppn = 	(11 / 100) * $netto;
										echo ($po->currency=='IDR') ? format_number(numberPrecision($ppn)) : format_number($ppn);
									}
									?>
								</div>
							</td>
						</tr>

						<?php
						$send_expense = $po->send_expense;
						$send_expense_ppn_caption = '';
						if ($po->send_expense_ppn == 1) {
							$send_expense_ppn_caption = "+ PPN 11%";
							$send_expense_ppn = (11 / 100) * $send_expense;
							$send_expense = $send_expense_ppn + $send_expense;
						}
						?>

						<tr>
							<td colspan="4" class="border-0">
								<table>
									<tr>
										<td class="border-0 p-0" colspan="2"></td>
									</tr>
								</table>
							</td>
							<td colspan="2">Biaya Kirim <small>{{ $send_expense_ppn_caption }}</small></td>
							<td class="text-right">
								<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}">
									{{ ($po->currency=='IDR') ? format_number(numberPrecision($send_expense)) : format_number($send_expense) }}
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="4" class="border-0">
								<table>
									<tr>
										<td class="border-0 p-0" colspan="2"></td>
									</tr>
								</table>
							</td>
							<td colspan="2">Total</td>
							<td class="text-right">
								<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}">
									<?php
									$total =  ($netto +  $ppn + $send_expense) - $pph;
									echo ($po->currency=='IDR') ? format_number(numberPrecision($total)) : format_number($total);
									?>
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="4" class="border-0">
								<table>
									<tr>
										<td class="border-0 p-0" colspan="2"></td>
									</tr>
								</table>
							</td>
							<td colspan="2">Down Payment</td>
							<td class="text-right">
								<div class="currency" data-content="{{ getCurrencySymbol($po->currency) }}"> {{ ($po->currency=='IDR') ? format_number(numberPrecision($po->down_payment)) : format_number($po->down_payment) }} </div>
							</td>
						</tr>
					</tbody>
				</table>
				@if($po->status==0)

					<hr>
					<div class="mt-4 btn-group">
						<a href="{{ route('purchasing.po.edit',Hashids::encode($po->id)) }}" class="btn btn-light mr-1 text-uppercase fsz-sm fw-600">Edit Draft</a>

						<form class='delete' action="{{ route('purchasing.po.delete', ['id' => $po->id]) }}" method='POST'>
							{{ csrf_field() }}
							<button class='btn btn-danger  mr-1  text-uppercase fsz-sm fw-600' title='Hapus'>Hapus Draft</button>
						</form>

						{!! Form::model($po, [
						'action' => ['Purchasing\PoController@publish', $po->id],
						'method' => 'POST',
						])
						!!}
						<input name="pr_id" type="hidden" value="{{ $po->purchase_id }}">
						<input name="location_id" type="hidden" value="{{ $po->locationID }}">
						<input name="company_id" type="hidden" value="{{ $po->company_id }}">
						<input type="hidden" value="1" name="status">
						<input class="btn btn-success  text-uppercase fsz-sm fw-600" type="submit" name="publish" id="btn-submit" value="Publish">
						{!! Form::close() !!}
					</div>

				@endif
			</div>

			<div class="tab-pane" id="tab2" role="tabpanel" aria-labelledby="tab2">
				<div class="timeline">
					@if ($po->status==1)
					<div class="timeline__box">
						<div class="timeline__date" style="width:auto !important;height: auto !important;border-radius: 0;left: 30px;">
							<span class="timeline__month">Posisi Sekarang</span>
							<h5>{{ getUserByID($po->position) }} </h5>
						</div>
					</div>
					@elseif ($po->status!=1)
					<div class="timeline__box">
						<div class="timeline__date" style="width:auto !important;height: auto !important;border-radius: 0;left: 30px;">
							<span class="timeline__month">Status</span>
							<h5>{{ getStatusPO($po->status, 'raw') }} </h5>
						</div>
					</div>
					@endif
					<div class="timeline__group">
						<?php foreach ($po_history as $val) { ?>
							<div class="timeline__box">
								<div class="timeline__date"></div>
								<div class="timeline__post">
									<div class="timeline__content">
										<?php
										$employeeName = $val->employee;
										echo "<span>" . date('d/m/Y H:i A', strtotime($val->created_at)) . "</span><br>";
										echo "<strong>" . ucwords(strtolower($employeeName)) . "</strong> ";
										?>
										<?php
											if ($val->jenis == 'insert') {
												echo  "melakukan pembuatan PO ";
											} elseif ($val->jenis == 'draft') {
												echo  "melakukan pembuatan PO dengan status Draft</p>";
											} elseif ($val->jenis == 'approval') {
												echo  "melakukan Persetujuan PO";
												echo  "<p><strong>Catatan: </strong>" . $val->message . "</p>";
											} elseif ($val->jenis == 'revisi') {
												echo  "melakukan permintaan Perbaikan PO <br>";
												echo  "<p><strong>Catatan: </strong>" . $val->message . "</p>";
											}else {
												echo  "melakukan publish PO ";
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

<script type='text/javascript'>
	function printExternal(url) {
		var printWindow = window.open(url, 'Print', 'left=200, top=200, width=950, height=800, toolbar=0, resizable=0');
		printWindow.addEventListener('load', function() {
			printWindow.print();
		}, true);
	}
</script>
@stop