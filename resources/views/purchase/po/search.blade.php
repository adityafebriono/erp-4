@extends('layouts.app')

@section('page-header')
    Purchase Order <small>(PO)</small>
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('purchasing.po.index') }}"> Purchase Order</a></li>
        <li class="breadcrumb-item active" aria-current="page">Search</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
     <div class="row">
            <div class="col-sm-6 ">
                <a href="{{ route('purchasing.po.index') }}">
                    <i class="ti-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="col-sm-6">

                <a href="#" onclick="printAll()" class="btn btn-outline border float-right  ml-2">
                    <i class="ti-printer icon-lg"></i> Print
                </a>
                <a href="#" class="btn btn-info btn-md float-right" data-toggle="collapse" data-target="#filter">
                    <i class="ti-search"></i> Pencarian
                </a>
            </div>
        </div>
        <hr>
        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('purchasing.po.search')}}" method='GET'>
                {{ csrf_field() }}
                <div class="bd p-20">

                    <div class="form-group row">
			            <div class="col-sm-3">
                            <label>No. PR</label>
                            <input type="text" name="pr_no" class="form-control">
                        </div>
                        <div class="col-sm-3">
                            <label>Kategori</label>
                            {!! Form::select('category_id', $category, old('category_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Supplier</label>
                            {!! Form::select('supplier_id', $supplier, old('supplier_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Periode</label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" id="inlineDate">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" id="inlineDate">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-right">
                                <button type="submit" class="btn btn-danger">CARI</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <p>{!! $search !!}</p>
        <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th style="width:50px">
                        <input class="magic-checkbox" name="checkedAll" id="checkedAll" type="checkbox"> <label for="checkedAll"></label>
                    </th>
		            <th>No. PR</th>
                    <th>No. PO</th>
                    <th>Total Amount</th>
                    <th>Supplier</th>
                    @if(Auth::user()->data_access ==1 )
                        <th>Purchaser</th>
                    @endif
                    <th>Tgl Input</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @if(count($po) > 0)
                @foreach ($po as $item)
                    <tr >
                        <td class="text-center">
                            <input type='checkbox' name='po_id[]' class='po_id checkSingle magic-checkbox'  value='{{ Hashids::encode($item->id) }}'  id="checkbox_{{ $item->id }}"><label for="checkbox_{{ $item->id }}"></label>
                        </td>
			            <td>{{ $item->pr_no }}</td>
                        <td>{{ $item->doc_no }}</td>
                        <td><div class="currency" data-content="{{ getCurrencySymbol($item->currency) }}">{{ ($item->currency=='IDR') ? format_number(numberPrecision($item->payment_amount)) : format_number($item->payment_amount) }} </div></td>
                        <td>{{ $item->supplier }}</td>
                        @if(Auth::user()->data_access ==1 )
                            <td>{{ $item->created }}</td>
                        @endif
                        <td>{{ date('d/m/Y',strtotime( $item->created_at)) }}</td>
                        <td>{!! getStatusPO($item->status) !!}</td>
                        <td>
                            <div class="btn-group">
                                @if($item->status == 3 &&  $item->created = Auth::user()->id)
                                    <a href="{{ route('purchasing.po.edit', Hashids::encode($item->id)) }}" title='Edit' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>
                                @endif
                                @if($item->status == 2 || $item->status == 4 || $item->status == 5)
                                    <a class="btn btn-outline" href="#" title="Print Data" onclick='printExternal("/purchasing/po_print/{{ Hashids::encode($item->id) }}/print")' data-toggle='tooltip' ><i class="ti-printer icon-lg"></i></a>
                                @endif
                                <a href="{{ route('purchasing.po.show', Hashids::encode($item->id)) }}" title="{{ trans('app.show_title') }}" data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye text-info icon-lg'></span> </a>
                                @if($item->status == 2 && Auth::user()->data_access==1)
                                    {!! Form::open(['method' => 'POST', 'route' => ['purchasing.po.revision'], 'id'=>'form-dpm']) !!}
                                        <input name="id" type="hidden" value="{{ $item->id }}">
                                        <button type="submit" title="Perbaikan" data-toggle='tooltip' class='btn btn-outline' id="btn-revision"><span class='ti-pencil icon-lg'></span> </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                @else
                    <tr><td colspan="9" class="text-center"> Data tidak ditemukan</td></tr>
                @endif
            </tbody>
        </table>
        {{ $po->links() }}
    </div>

@endsection

@section('js')

<script  type='text/javascript'>
    function printExternal(url) {
        var printWindow = window.open(url, 'Print', 'left=200, top=200, width=950, height=800, toolbar=0, resizable=0');
        printWindow.addEventListener('load', function() {
            printWindow.print();
        }, true);
    }

    function printAll(po_data) {
        $('.po_id:checkbox:checked').each(function() {
            var po_id = $(this).val();
            var date = new Date();
            var mSec = date.getTime();
            var url = '/purchasing/po_print/'+ po_id+'/print';
            var printWindow = window.open(url, "Print"+mSec, 'left=200, top=200, width=950, height=800, toolbar=0, resizable=0');
                printWindow.print();
        });
    }

	$(document).ready(function() {
        $(document).on('click', "#btn-revision", function(e) {

            var _this = $(this);
            var form = _this.parents('form');

            form.validate({
                onfocusout: false,
                invalidHandler: function(form, validator) {
                    var errors = validator.numberOfInvalids();
                    if (errors) {
                        validator.errorList[0].element.focus();
                    }
                }
            });

            e.preventDefault();
            if (form.valid()) {
                Swal.fire({
                    title: 'Konfirmasi', // Opération Dangereuse
                    text: 'Data PO akan dikembalikan ke Purchaser untuk diperbaiki, Apakah anda yakin melanjutkan ini?', // Êtes-vous sûr de continuer ?
                    type: 'question',
                    showCancelButton: true,
                    confirmButtonColor: 'null',
                    cancelButtonColor: 'null',
                    confirmButtonClass: 'btn btn-danger',
                    cancelButtonClass: 'btn btn-primary',
                    confirmButtonText: 'Ya, lanjut', // Oui, sûr
                    cancelButtonText: 'Batal', // Annuler
                }).then(res => {
                    if (res.value) {
                    _this.closest("form").submit();
                    }
                });
            }

        });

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


    });

</script>
@endsection
