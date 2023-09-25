<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>{{ config('app.name', 'Laravel') }}</title>
	<link href="{{ mix('/css/app.css') }}" rel="stylesheet">
	<link href="{{ asset ('/css/custom.css') }}" rel="stylesheet">	

	<style>
		
		body {
			font-size: 11pt;
			margin: 0;
			font-family: "Tahoma";
		}

		header {
			width: 100%; height: 2.2in;
		}

		@media print {
			@page {
				margin: 0.6cm;
				size: letter;
			}

			body,
			@page {
				box-shadow: 0;
				-webkit-transform: rotate(-90deg) scale(.68, .68);
				-moz-transform: rotate(-90deg) scale(.58, .58)
			}

			.purchase_page { 
				counter-reset: pagen;
				page-break-before: always;
				page-break-inside: avoid;
				position: relative;
			 }
			 header {
				position: absolute;
				top: 0;
			}
			table.paging thead td, table.paging tfoot td {
				height: 2.2in;
			}
			
		}

		.table td,
		.table th {
			padding: 0.2em 0.6em !important;
			vertical-align: middle !important;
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
	</style>

</head>

<body onload="window.print()">
	
	<?php setlocale(LC_TIME, 'id_ID.utf8'); ?>
	
	@foreach ($po_data as $po)
		<div class="purchase_page">
			<?php
				if ($po->po_term_id == 1) {
					$t_kepada = 'Kepada Yth,';
					$t_bpk    = 'Bapak/Ibu';
					$t_item   = 'NAMA BARANG';
					$t_jumlah = 'Jumlah';
					$t_spesifikasi = 'SPESIFIKASI';
					$t_harga = 'HARGA SATUAN';
					$t_total = 'TOTAL';
					$t_payment_method = 'Metode Pembayaran';
					$t_payment_term   = 'Termin Pembayaran';
					$t_mata_uang  = 'Mata Uang';
					$t_price_term = 'Ketentuan Harga';
					$t_diskon   = 'Diskon';
					$t_delivery_date  = 'Tgl Pengiriman';
					$t_po_term = 'Syarat dan Ketentuan';
					$t_delivery_price = 'Biaya Kirim';
					$t_prepared = 'Disiapkan Oleh';
					$t_approved = 'Disetujui Oleh';
					$t_downpayment = 'Uang Muka';
					$t_notes    = 'Catatan';
					$t_tanggal  = 'Tanggal';
					$t_bank   = 'Nama Bank';
					$t_voucher   = 'No. Giro/Cek';
					$t_cek    = 'No. Voucher';
					$t_paraf  = 'Paraf';
					$t_phone  = 'HP';
					$t_pph  = 'PPH';
					$t_nodpm  = 'Nomor DPM';
					$last_print = "Last printed at";
					$t_finance  = 'Diisi Oleh Kasir/Finance';
					$t_confirm  = 'Diterima dan dikonfirmasi oleh';
					$t_confirm_name  = 'Nama';
					$t_confirm_date  = 'Date';
					$t_confirm_caption  = 'Setelah ditandatangani, <br> mohon di Fax kembali ke kami.';
					$t_nopo  = 'No. PO';
					$t_nopr  = 'No. PR';
					$t_created  = 'Tgl Buat';
					$t_tax      = 'PPN';
					$t_date      = 'Tanggal';
				} else {
					$t_kepada = 'Dear,';
					$t_bpk    = 'Mr/Mrs';
					$t_jumlah = 'Amount';
					$t_item   = 'ITEM';
					$t_spesifikasi = 'SPECIFICATION';
					$t_harga = 'PRICE';
					$t_total = 'TOTAL';
					$t_po_term = 'Term & Condition';
					$t_payment_method = 'Payment Method';
					$t_payment_term = 'Payment Term';
					$t_mata_uang = 'Currency';
					$t_price_term = 'Price Term';
					$t_diskon = 'Discount';
					$t_downpayment = 'Down Payment';
					$t_delivery_date  = 'Delivery Date';
					$t_delivery_price = 'Freight Cost';
					$t_prepared = 'Prepared By';
					$t_approved = 'Approved By';
					$t_notes    = 'Notes';
					$t_pph  = 'Tax';
					$t_tanggal  = 'Date';
					$t_bank   = 'Bank Name';
					$t_voucher   = 'Giro Number/Cheque';
					$t_cek    = 'Voucher Number';
					$t_paraf  = 'Sign';
					$t_nodpm  = 'DPM Number';
					$last_print = "Last printed at";
					$t_finance  = 'Filled By Cashier / Finance';
					$t_confirm  = 'Received & Confirmed By:';
					$t_confirm_name = 'Name';
					$t_confirm_date  = 'Date';
					$t_confirm_caption  = 'After signed, <br> please send it back via Fax';
					$t_nopo  = 'PO Number';
					$t_nopr  = 'PR Number';
					$t_created  = 'Created At';
					$t_tax      = 'Tax';
					$t_date      = 'Date';
					$t_phone  = 'HP';
				}
			?>
			<header>
				<table class="table border-0" style="width:100%">
					<tr>
						<td class="border-0" style="width:30%;padding: 0 !important;">
							<strong>{{ ($po->purchaseRequisition->location) ? $po->purchaseRequisition->location->company->name : '' }}</strong><br>
							{!!  ($po->purchaseRequisition->location) ? $po->purchaseRequisition->location->company->address : '' !!}<br>
							Telp. {{  ($po->purchaseRequisition->location) ? $po->purchaseRequisition->location->company->telp : ''}} Fax. {{  ($po->purchaseRequisition->location) ? $po->purchaseRequisition->location->company->fax : '' }}
						</td>
						<td class="border-0 text-center" style="width:40%">
							<span class="text-bold" style="font-weight:bold; font-size: 15px;text-decoration:underline"> PURCHASE ORDER </span> <br>
							<table class="border-0 text-left" style="width:100%">
								<tr>
									<td class="border-0">{{ $t_nopo }}</td>
									<td class="border-0">: {{ $po->doc_no }}</td>
								</tr>
								<tr>
									<td class="border-0">{{ $t_created }}</td>
									<td class="border-0">: {{ idDate($po->created_at) }}</td>
								</tr>
								<tr>
									<td class="border-0">{{ $t_nopr }}</td>
									<td class="border-0">: {{ ($po->purchaseRequisition) ? $po->purchaseRequisition->doc_no : '' }}</td>
								</tr>
								<tr>
									<td class="border-0">Nama Departmen/Kapal</td>
									<td class="border-0">: {{ ($po->purchaseRequisition) ? ($po->purchaseRequisition->department) ? $po->purchaseRequisition->department->name : '' : '' }}</td>
								</tr>
								@if ($po->delivery_date != NULL)
								<tr>
									<td class="border-0">{{ $t_delivery_date }}</td>
									<td class="border-0">:
										{{ date('d M Y',strtotime( $po->delivery_date)) }}
									</td>
								</tr>
								@endif

							</table>
						</td>
						<td class="border-0" style="width:30%;padding: 0 !important;">
							<div class="border p-10">
								{{ $t_kepada }}<br>
								<strong>{{ $po->supplier->name }}</strong><br>
								{{ ($po->supplierContact) ? $po->supplierContact->name : '' }} 
								<table style="width:100%;margin-left:-5px">
									<tr>
										<td class="border-0">{{ $t_phone }}</td>
										<td class="border-0">: {{ ($po->supplierContact) ? $po->supplierContact->telp : '' }}</td>
									</tr>
									<tr>
										<td class="border-0">Email</td>
										<td class="border-0">: {{ ($po->supplierContact) ? $po->supplierContact->email : '' }}</td>
									</tr>
								</table>
							</div>
						</td>
					</tr>
				</table>
			</header>
			<table class="paging">
				<thead><tr><td>&nbsp;</td></tr></thead>
				<tbody>
					<tr>
						<td>
							<table class="table table-bordered" style="width:100%">
								<thead>
									<tr>
										<th class="text-center text-uppercase" style="width:30px">No</th>
										<th class="text-center text-uppercase" style="width:300px">{{ $t_item }}</th>
										<th class="text-center text-uppercase" style="width:350px">{{ $t_spesifikasi }}</th>
										<th colspan="2" class="text-center text-uppercase">QTY</th>
										<th class="text-center text-uppercase" style="min-width:150px">{{ $t_harga }} </th>
										<th class="text-center text-uppercase" style="min-width:30px">DISC (%) </th>
										<th class="text-center text-uppercase" style="min-width:150px">{{ $t_total }}</th>
									</tr>
								</thead>
								<tbody>
									@php
										$no = 1;
										$subtotal = 0;
									@endphp
									@foreach ($po->purchaseOrderItem as $item)
										<tr>
											<td style="text-align:center">{{ $no }}</td>
											<td>
												{{ ($item->product) ? $item->product->name : '' }}
												<br>
												{{ ($item->product) ? 'PN: '. $item->product->part_number  : '' }}  
												Brand: {{ ($item->product) ? ($item->product->brand) ? $item->product->brand->name : '-' : '-' }}
											</td>
											<td>
												{!! $item->specification !!} <br>
												{{ $item->productBrand != NULL ? 'Brand: '.$item->productBrand : '' }}
											</td>
											<td class="text-right" style="border-right:0 !important;">{{ $item->qty }}</td>
											<td class="text-left" style="border-left:0 !important;">{{ $item->measure }}</td>
											<td>
												<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}"> {{ format_number($item->price) }} </div>
											</td>
											<td class="text-center">
												@if($po->discount_amount == 0 && $po->discount_type == 0) 
													<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}"> </div>
												@endif
												{{ format_number($item->discount) }}
											</td>
											<td class="text-right">
												<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}">
													<?php
														$total = $item->price * $item->qty - (($item->price * $item->qty) *  $item->discount / 100);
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
										<td colspan="5" style="border-bottom:0 !important;border-top:0 !important">
											<table class="border-0">
												<tr>
													<td class="border-0 p-0" style="width: 200px;border:none !important">{{ $t_payment_method }}</td>
													<td class="border-0 p-0" style="border:none !important">: {{ $po->payment_method }}</td>
												</tr>
											</table>
										</td>
										<td colspan="2">Sub Total</td>
										<td class="text-right">
											<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}"> {{ format_number($subtotal)  }} </div>
										</td>
									</tr>
									<tr>
										<td colspan="5" style="border-bottom:0 !important;border-top:0 !important">
											<table>
												<tr>
													<td class="border-0 p-0" style="width: 200px;border:none !important">{{ $t_price_term }}</td>
													<td class="border-0 p-0" style="border:none !important">: {{ $po->price_term }} {{ $po->price_term_location }}</td>
												</tr>
											</table>
										</td>
										<td colspan="2">{{ $t_diskon }}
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
											<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}"> {{ format_number($total_discount)}} </div>
										</td>
									</tr>
									<tr>
										<td colspan="5" style="border-bottom:0 !important;border-top:0 !important">
											<table>
												<tr>
													<td class="border-0 p-0" style="width: 200px;border:none !important">{{ $t_payment_term }}</td>
													<td class="border-0 p-0" style="border:none !important">: {{ ($po->paymentTerm) ? $po->paymentTerm->name : '' }}</td>
												</tr>
											</table>
										</td>
										<td colspan="2">Netto</td>
										<td class="text-right">
											<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}">
												<?php
												$netto = $subtotal - $total_discount;
												echo format_number($netto);
												?>
											</div>
										</td>
									</tr>
									<tr>
										<td colspan="5" rowspan="5" style="vertical-align:top !important;border-bottom:0 !important;border-top:0 !important">
											<table>
												<tr>
													<td class="border-0 p-0" style="width: 200px;border:none !important">{{ $t_notes }} </td>
													<td class="border-0 p-0" style="border:none !important">: {{ $po->notes }}</td>
												</tr>
											</table>
										</td>
										<td colspan="2">PPH <small>({{ $po->pph }} %)</small></td>
										<td class="text-right">
											<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}">
												(<?php
													$pph = 	($po->pph / 100) * $netto;
													echo ($po->currency=='IDR') ? format_number(numberPrecision($pph))  : format_number($pph);
													?>)
											</div>
										</td>
									</tr>
									<tr>

										<td colspan="2">{{ $t_tax }} <small>(11%)</small></td>
										<td class="text-right">
											<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}">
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
										<td colspan="2">{{ $t_delivery_price }} <small>{{ $send_expense_ppn_caption }}</small></td>
										<td class="text-right">
											<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}">
												{{ ($po->currency=='IDR') ?  format_number(numberPrecision($send_expense)) :  format_number($send_expense) }}
											</div>
										</td>
									</tr>
									<tr>
										<td colspan="2">Total</td>
										<td class="text-right">
											<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}">
												<?php
												$total = ($netto + $ppn + $send_expense) - $pph;
												echo ($po->currency=='IDR') ?  format_number(numberPrecision($total)) : format_number($total) ;
												?>
											</div>
										</td>
									</tr>
									<tr>
										<td colspan="2">{{ $t_downpayment }}</td>
										<td class="text-right">
											<div class="currency" data-content="{{ ($po->money) ? $po->money->symbol : '' }}"> {{ ($po->currency=='IDR') ? format_number(numberPrecision($po->down_payment)) : format_number($po->down_payment) }} </div>
										</td>
									</tr>
									<tr>
										<td colspan="5" rowspan="3" style="padding: 0px !important;">
											<table>
												<tr>
													<td style="border-bottom:0 !important;border-top:0 !important;border-left:0 !important">
														{{ $t_confirm }} <br>
														{{ $t_confirm_name }}: <br>
														{{ $t_confirm_date }}: <br>
														{!! $t_confirm_caption !!}
													</td>
													<td style="border-bottom:0 !important;border-top:0 !important;border-right:0 !important">
														<span class="font-weight-bold">{{ $t_po_term }}: </span> <br>
														{!! ($po->poTerm) ? $po->poTerm->description : '' !!}
													</td>
												</tr>
											</table>
										</td>
										<td colspan="2" class="text-center">
											<span class="text-center font-weight-bold">{{ $t_prepared }}:</span>
										</td>
										<td class="text-center" style="vertical-align:bottom;">
											<span class="text-center font-weight-bold">{{ $t_approved }}:</span>

										</td>
									</tr>
									<tr>
										<td colspan="2" class="text-center">
											<br>
											<br>
											<br>
											<br>
											<br>
										</td>
										<td class="text-center" style="vertical-align:bottom;">
											<br>
											<br>
											<br>
											<br>
											<br>
										</td>
									</tr>
									<td colspan="2" class="text-center">
										<span style="text-transform:capitalize">{{ ($po->creator) ? strtolower($po->creator->name) : '' }}</span>
										@if ($po->status != 3 && $po->approved_by != NULL)
										/ <span style="text-transform:capitalize">{{ strtolower(getUserByID($po->approved_by)) }}</span>
										@endif
									</td>
									<td class="text-center" style="vertical-align:bottom;">
										Lim Liana Sarwono
									</td>
									</tr>
									<tr>
										<td colspan="8">{{ $t_finance }}</td>
									</tr>
									<tr>
										<td colspan="8" class="border-0" style="padding:0 !important">
											<table class="border-0 table m-0">
												<tr>
													<td class="text-center font-weight-bold" style="width:16.6%;border-bottom:0 !important;border-top:0 !important;border-left:0 !important;">{{ $t_date }}</td>
													<td class="text-center font-weight-bold" style="width:16.6%;border-bottom:0 !important;border-top:0 !important;">{{ $t_bank }}</td>
													<td class="text-center font-weight-bold" style="width:16.6%;border-bottom:0 !important;border-top:0 !important;">{{ $t_voucher }}</td>
													<td class="text-center font-weight-bold" style="width:16.6%;border-bottom:0 !important;border-top:0 !important;">{{ $t_cek }} </td>
													<td class="text-center font-weight-bold" style="width:16.6%;border-bottom:0 !important;border-top:0 !important;">{{ $t_jumlah }}</td>
													<td class="text-center font-weight-bold" style="width:16.6%;border-bottom:0 !important;border-top:0 !important;border-right:0 !important;">{{ $t_paraf }}</td>
												</tr>
												<tr>
													<td class="text-center" style="border-bottom:0 !important;border-left:0 !important;"><br> <br> <br></td>
													<td class="text-center" style="border-bottom:0 !important;"><br> <br> <br></td>
													<td class="text-center" style="border-bottom:0 !important;"><br> <br> <br></td>
													<td class="text-center" style="border-bottom:0 !important;"><br> <br> <br></td>
													<td class="text-center" style="border-bottom:0 !important;"><br> <br> <br></td>
													<td class="text-center" style="border-bottom:0 !important;border-right:0 !important;"><br> <br> <br></td>
												</tr>
											</table>
										</td>
									</tr>

								</tbody>
							</table>
							<small>
								{{ $t_nodpm }} : {{ ($po->purchaseRequisition) ? $po->purchaseRequisition->dpm_no : ''}} / 
								{{ $last_print }} : {!! Carbon\Carbon::parse($po->last_print)->formatLocalized('%A, %d %B %Y Pukul %H:%M:%S') !!}
							</small>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	@endforeach
	
</body>
</html>