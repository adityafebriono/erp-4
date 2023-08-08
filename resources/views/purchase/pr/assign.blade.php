@extends('layouts.app')

@section('page-header')
    Purchase Requisition
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('purchasing.pr') }}">Purchase Requisition</a></li>
        <li class="breadcrumb-item active" aria-current="page">Assign PR</li>
    </ol>
@endsection

@section('content')

<div class="mB-40">
	<div class="bgc-white p-30 bd">
		<div class="row mb-1 justify-content-end">
			<div class="col-sm-12">
				<a class="btn btn-outline float-right" href="#" title="Print Data" onclick='printExternal("/purchasing/pr_print/{{ Hashids::encode($pr->id) }}/print")'><i class="ti-printer icon-lg"></i></a>
			</div>
		</div>

		<div class="d-block">
			<ul class="nav nav-tabs" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" data-toggle="tab" href="#tab1" role="tab">Purchase Requisition (PR)</a>
				</li>
				<li class="nav-item">
					<?php
					if ($pr->mr_file)
						$badge = "<sup class='badge '><span class='bg-success rounded-circle text-success' style='padding:0 5px'></span></sup>";
					else
						$badge = "";
					?>
					<a class="nav-link" data-toggle="tab" href="#tab2" role="tab">Dokumen MR {!! $badge !!}</a>
				</li>
			</ul>
		</div>

		<div class="tab-content mT-30" >
  			<div class="tab-pane active" id="tab1" role="tabpanel" aria-labelledby="tab1">
			  	<h6 class="text-center font-weight-bold mB-30" style="text-decoration:underline">{{ $pr->doc_no }}</h6>
				<div class="row mt-5">
					<div class="col-sm-6">
						<div class="row">
							<label class="col-sm-3">Tipe DPM </label>
							<div class="col-sm-8">: {{ strtoupper($pr->type) }}</div>
						</div>
						<div class="row">
							<label class="col-sm-3">No. DPM </label>
							<div class="col-sm-8">: <a href="{{ route('logistic.monitoring.dpm.detail', ['id' => Hashids::encode($pr->purchase_id)]) }}" target="_blank"> {{ $pr->dpm_no }} </a></div>
						</div>
						<div class="row">
							<label class="col-sm-3">Kapal/Departemen </label>
							<div class="col-sm-8">: {{ $pr->department->name }}</div>
						</div>
						<div class="row">
							<label class="col-sm-3">Project </label>
							<div class="col-sm-8">: {{ $pr->project->name }}</div>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="row">
							<label class="col-sm-3">Deskripsi DPM</label>
							<div class="col-sm-8">: {{ $pr->PurchaseRequest->description }}</div>
						</div>
						<div class="row">
							<label class="col-sm-3">Dibuat Oleh</label>
							<div class="col-sm-8">: {{ $pr->PurchaseRequest->creator->name }}</div>
						</div>
						<div class="row">
							<label class="col-sm-3">Dibuat Tanggal</label>
							<div class="col-sm-8">: {{ idDate($pr->created_at) }}</div>
						</div>
						<div class="row">
							<label class="col-sm-3">Status</label>
							<div class="col-sm-8">: {!! getStatusPR($pr->status) !!}</div>
						</div>
					</div>
				</div>

				@if ($pr->status == 5)
					<hr>
					<div class="alert alert-danger"><strong> DITUTUP</strong>
						<br>{{ $pr->notes }}
					</div>
				@endif
                
                {!! Form::open(['method' => 'POST', 'route' => ['purchasing.pr.assign'], 'id' => 'form-pr']) !!}
                    <input name="pr_id" type="hidden" value="{{ $pr->id }}">
                    
                    <h6 class="mT-30">Daftar Item</h6>
                    <table class="table table-bordered">
                        <thead>
                            <th>No</th>
                            <th style="width:300px">Nama Barang</th>
                            <th>Catatan</th>
                            <th style="min-width:100px">QTY</th>
                            <th>Flag </th>
                            <th>Status</th>
                            <th>Tgl Dibutuhkan</th>
                            <th>Purchaser</th>
                        </thead>
                        <tbody>
                            @if (count($pr->AssignItem) > 0)
                                @php
                                    $no = 1
                                @endphp
                                @foreach ($pr->AssignItem as $item)
                                        <tr data-entry-id="{{ $item->id }}">
                                            <input name="pr_item_id[]" type="hidden" value="{{ $item->id }}">
                                            <td>{{ $no }}</td>
                                            <td>
                                                [{{ $item->product->code }}] 
                                                {{ $item->product->name }} {!! ($item->product->part_number) ? '<br> PN/Spec: '.$item->product->part_number : '' !!}
                                                <br>{{ ($item->product->brand) ? 'Brand: '.$item->product->brand->name : '' }}
                                            </td>
                                            <td>
                                                {!! $item->notes !!} 
                                            </td>
                                            <td>
                                                @if ($item->po_status == 2)
                                                    {{ $item->qty_parsial }}
                                                @else
                                                    {{ $item->qty}}
                                                @endif
                                                {{ $item->measure }}
                                            </td>
                                            <td>{{ $item->flag == "normal" ? "Normal" : "Urgent" }} </td>
                                            <td>{!! getStatusItemPR($item->pr_status, $item->po_status, $item->qty_parsial,$pr->type) !!} </td>
                                            <td>{{ date('d/m/Y',strtotime( $item->needed_on_date)) }}</td>
                                            <td>
                                                {!! Form::select('assigned_id[]', $purchaser, $item->assigned_id, ['class' => 'form-control select2']) !!}
                                            </td>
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
                    <hr>
                    
                    <div class="mt-4">
                        <a href="{{ route('purchasing.pr') }}" class="btn btn-light text-uppercase fsz-sm fw-600">{{ trans('Cancel') }}</a>
                        <input class="btn btn-danger text-uppercase fsz-sm fw-600" type="submit" name="publish" id="btn-submit-po" value="Publish">
                    </div>
                {!! Form::close() !!}

			</div>
			<div class="tab-pane" id="tab2" role="tabpanel" aria-labelledby="tab2">
				<div class="row">
					<div class="col-12">
						@if ($pr->mr_file)
							<embed class="col align-self-center" src="{{ asset('storage'.$pr->mr_file) }}" width="600" height="500" alt="pdf" />
						@else
							<p class="text-center">File MR tidak dilampirkan dalam DPM</p>
						@endif
					</div>
				</div>
			</div>
		</div>

	</div>
</div>


@stop


@section('js')


<script  type='text/javascript'>
    $(document).ready(function() {

	  $("#checkedAll").change(function(){
        if(this.checked){
            $(".checkSingle").each(function(){
                this.checked=true;
            })              
        }else{
            $(".checkSingle").each(function(){
                this.checked=false;
            })              
        }
    });

    $(".checkSingle").click(function () {
        if ($(this).is(":checked")){
        var isAllChecked = 0;
        $(".checkSingle").each(function(){
            if(!this.checked)
            isAllChecked = 1;
        })              
        if(isAllChecked == 0){
                $("#checkedAll").prop("checked", true); 
        }     
        }else {
            $("#checkedAll").prop("checked", false);
        }
    });

	$('.modalMdPO').off('click').on('click', function () {
		$('#modalMdContentPO').load($(this).attr('value'));
	});

	$('#modalBlock').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget);
		var id = button.data('id');
		$('#blockForm').attr("action", "{{ route('purchasing.pr.close') }}");
		$('#pr_id').attr("value",id);
	});

	$(document).on('click', "#btn-close", function(e) {
		var _this = $(this);
		e.preventDefault();
		Swal.fire({
			title: 'Konfirmasi', // Opération Dangereuse
			text: 'Apakah anda yakin untuk menutup PR ini?', // Êtes-vous sûr de continuer ?
			type: 'error',
			showCancelButton: true,
			confirmButtonColor: 'null',
			cancelButtonColor: 'null',
			confirmButtonClass: 'btn btn-danger',
			cancelButtonClass: 'btn btn-primary',
			confirmButtonText: 'Ya, tutup!', // Oui, sûr
			cancelButtonText: 'Batal', // Annuler
		}).then(res => {
			if (res.value) {
				_this.closest("form").submit();
			}
		});
	});

	$(document).on('click', "#btn-done", function(e) {
		var _this = $(this);
		e.preventDefault();
		Swal.fire({
			title: 'Konfirmasi', // Opération Dangereuse
			text: 'Apakah anda yakin untuk menyelesaikan PR ini ?', // Êtes-vous sûr de continuer ?
			type: 'error',
			showCancelButton: true,
			confirmButtonColor: 'null',
			cancelButtonColor: 'null',
			confirmButtonClass: 'btn btn-danger',
			cancelButtonClass: 'btn btn-primary',
			confirmButtonText: 'Ya, tutup!', // Oui, sûr
			cancelButtonText: 'Batal', // Annuler
		}).then(res => {
			if (res.value) {
				_this.closest("form").submit();
			}
		});
	});

    function printExternal(url) {
        var printWindow = window.open(url, 'Print', 'left=200, top=200, width=950, height=800, toolbar=0, resizable=0');
        printWindow.addEventListener('load', function() {
            printWindow.print();
        }, true);
    }
</script>
@stop
