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
                <a href="{{ route('purchasing.po.index') }}" class="nav-link"> <i class="ti-arrow-left"></i> Kembali  </a>
            </div>
            <div class="col-sm-6">
                <a href="#" onclick="printAll()" class="btn btn-outline border-dark float-right  ml-2">
                    <i class="ti-printer icon-lg"></i> Print
                </a>
                <a href="#" class="btn btn-outline border-dark float-right" data-toggle="collapse" data-target="#filter">
                    <i class="ti-search icon-lg"></i> FILTER  | EXPORT
                </a>
            </div>
        </div>
        <hr>

        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" id="form" method='GET'>
                {{ csrf_field() }}
                <div class="bd p-20">
                    <div class="form-group row">
                        @if(Auth::user()->data_access == 1)
                            <div class="col-auto">
                                <label>Purchaser</label>
                                {!! Form::select('purchaser_id', $purchaser, $data['purchaser_id'], ['class' => 'form-control select2']) !!}
                            </div>
                        @endif
                        <div class="col-auto">
                            <label>Project</label>
                            {!! Form::select('project_id', $project, $data['project_id'], ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-auto">
                            <label>Supplier</label>
                            {!! Form::select('supplier_id', $supplier, $data['supplier_id'], ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-auto">
                            <label>Periode</label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy"  required value="{{ $data['start_date'] }}">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy"  required  value="{{ $data['end_date'] }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <input type="hidden" value="" name="statusExport">
                            <button type="submit" class="btn btn-info"  id="btn-filter">CARI</button>
                            <button type="submit" class="btn btn-success" id="btn-export-item">EXPORT ITEM</button>
                            <button type="submit" class="btn btn-warning" id="btn-export">EXPORT PO</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <p>{!! $search !!}</p>
        <div class="table-responsive mt-2">
            <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th> </th>
                        <th>No. PO</th>
                        <th>No. PR</th>
                        <th>Supplier</th>
                        @if(Auth::user()->data_access == 1)
                            <th>Purchaser</th>
                        @endif
                        <th>Tgl Update</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

@endsection

@section('js')
    <script>
        
        $(document).ready(function() {
            var rows_selected = [];
            var table =  $('#dataTables').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('purchasing.po.datatables', $query) }}',
                "pageLength": 50,
                'columnDefs': [{
                    'targets': 0,
                    'searchable': false,
                    'orderable': false,
                    'width': '1%',
                    'className': 'text-center',
                    'render': function (data, type, full, meta){
                        return '<input type="checkbox" class="magic-checkbox po_id" value="'+ data +'" ><label></label>';
                    }}
                ],
                columns: [
                    {data: 'id'},
                    {data: 'doc_no', name: 'doc_no'},
                    {data: 'no_pr', name: 'purchase_requisitions.doc_no'},
                    {data: 'supplier', name: 'suppliers.name'},
                    @if(Auth::user()->data_access == 1)
                        {data: 'created', name: 'users.name'},
                    @endif
                    {data: 'created_at', name: 'created_at', searchable: false},
                    {data: 'status', name: 'status', searchable: false},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                @if(Auth::user()->data_access == 1)
                    "order": [[ 5, "desc" ]],
                @else
                    "order": [[ 4, "desc" ]],
                @endif
                'rowCallback': function(row, data, dataIndex){
                    var rowId = data['id'];
                    if($.inArray(rowId, rows_selected) !== -1){
                        $(row).find('input[type="checkbox"]').prop('checked', true);
                        $(row).addClass('selected');
                    }
                }

            });
       

            $('#dataTables tbody').on('click', 'input[type="checkbox"]', function(e){
                var $row = $(this).closest('tr');
                var data = table.row($row).data();
                var rowId = data['id'];
                var index = $.inArray(rowId, rows_selected);
                if(this.checked && index === -1){
                    rows_selected.push(rowId);
                } else if (!this.checked && index !== -1){
                    rows_selected.splice(index, 1);
                }
                if(this.checked){
                    $row.addClass('selected');
                } else {
                    $row.removeClass('selected');
                }
                $('#showSelected').text('');
                $('#showSelected').text('Data Selected:'+ rows_selected.length);
                e.stopPropagation();
            });


            $('#dataTables').on('click', 'tbody td, thead th:first-child', function(e){
                $(this).parent().find('input[type="checkbox"]').trigger('click');
            });

            $(document).on('click', ".btn-revision", function(e) {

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

            $(document).on('click', ".btn-cancel", function(e) {

            var _this = $(this);
            var form  = _this.parents('form');
            var input = _this.parents('form').find('input[name*="isPR"]');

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
                    text: 'Anda Yakin untuk melakukan Cancel PO?', // Êtes-vous sûr de continuer ?
                    input: 'checkbox',
                    inputValue: 0,
                    inputPlaceholder: 'Checklist jika akan meng-cancel sampai dengan Purchase Request (PR). dan PR tidak dapat dibuat PO kembali',
                    showCancelButton: true,
                    confirmButtonClass: 'btn btn-danger',
                    cancelButtonClass: 'btn btn-primary',
                    confirmButtonText: 'Ya, lanjut', // Oui, sûr
                    cancelButtonText: 'Batal', // Annuler
                    
                })
                .then(res => {
                    if (res.value == 0 || res.value == 1) {
                        input.val(res.value);
                        console.log(res.value);
                        _this.closest("form").submit();
                    }
                });

            }

            }); 


            $(document).on("click", "#btnPrint", function(e) {
                var form = this;
                var arr_id = [];

                $.each(rows_selected, function(index, rowId){
                    arr_id.push(rowId);
                });
                if(arr_id.length === 0){
                        Swal.fire(
                            'Informasi',
                            'Minimal Checklist 1 Item PO',
                            'warning'
                        );
                        return false;
                }else{
                    var id = arr_id;
                    $('input[name="po_id"]').val(id);
                }
            });


            $('#btn-filter').click( function() {
                $('form#form').attr('action',"{{ route('purchasing.po.search') }}");
                if($('form#form').valid()){
                    $('form#form').submit();
                }
            });

            $('#btn-export').click( function(e) {
                $('input[name="statusExport"]').val('1');
                e.preventDefault();
                $('form#form').attr('action',"{{ route('purchasing.po.export') }}");
                if($('form#form').valid()){
                    $('form#form').submit();
                }
            });

            $(document).on('click', "#btn-export-item", function(e) {
                $('input[name="statusExport"]').val('0');
                e.preventDefault();
                $('form#form').attr('action',"{{ route('purchasing.po.export') }}");
                if($('form#form').valid()){
                    $('form#form').submit();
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