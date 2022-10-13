@extends('admin.default')

@section('page-header')
    Purchase Requisition
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Purchase Requisition</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
        <div class="row">
            <div class="col-sm-6 ">
                <a href="#" class="btn btn-info" data-toggle="collapse" data-target="#filter">
                    <i class="ti-search"></i> Pencarian
                </a>
            </div>
            <div class="col-sm-6">

                <form class="form-horizontal" target="_blank" action="{{ route('purchasing.pr.print.merge')}}" method='POST'>
                    {{ csrf_field() }}
                    <input type="hidden" name="pr_id">
                    <button type="submit" class="btn  btn-outline float-right  border ml-2" id="btnPrint"> <i class="ti-printer icon-lg"></i> PRINT</button>
                </form>
                
                <a href="#" data-toggle="collapse" data-target="#export"  class="btn btn-outline border float-right">
                    <i class="fa fa-file-excel-o text-success icon-lg"></i> Export Data
                </a>
              
            </div>
        </div>
        <hr>

        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('purchasing.pr.search')}}" method='GET'>
                {{ csrf_field() }}
                <div class="bd p-20">
                   
                    <div class="form-group row">
                         <div class="col-sm-3">
                            <label>Nomor PR</label>
                            <input type="text" name="pr_no" class="form-control">
                        </div>
                        <div class="col-sm-3">
                            <label>Kategori</label>
                            {!! Form::select('category_id', $category, old('category_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Lokasi</label>
                            {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-4">
                            <label>Periode</label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" value="{{ date('m/d/Y') }}">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" value="{{ date('m/d/Y') }}">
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

        <div class="collapse mB-20" id="export" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('purchasing.pr.export')}}" method='POST'>
                {{ csrf_field() }}
                <div class="bd p-20">
                   
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label>Kategori</label>
                            {!! Form::select('category_id', $category, old('category_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Lokasi</label>
                            {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-4">
                            <label>Periode</label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" value="{{ date('m/d/Y') }}">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" value="{{ date('m/d/Y') }}">
                            </div>
                        </div>
                    </div>
                        
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-right">
                                <button type="submit" class="btn btn-danger">EXPORT</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div id="showSelected"></div>

        <div class="alert alert-info">
            <b>INFORMASI</b>: Halaman ini menampilkan Data PR yang masih pending/parsial. Gunakan fitur pencarian untuk melihat PR yang sudah diterbitkan menjadi PO.
        </div>

        <table id="dataTables" class="table table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th style="width:50px" class="text-center">
                        <input class="magic-checkbox" name="select_all" type="checkbox"> <label></label>
                    </th>
                    <th style="width:220px">No. PR</th>
                    <th style="width:220px">No. DPM</th>
                    <th>Kategori</th>
                    <th>Kapal/Departemen</th>
                    <th>Tipe DPM</th>
                    <th>Purchaser</th>
                    <th>Tgl Input</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

<div class="modal fade" tabindex="-1" role="dialog" id="modalBlock">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="blockForm" action="" method="post">
                 @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Alasan Penutupan PR</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <textarea name="reason" class="form-control" required></textarea>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="pr_id" id="pr_id">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" tabindex="-1" role="dialog" id="modalAssigned">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="assignForm" action="" method="POST">
                 @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Pilih Purchaser</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {!! Form::select('user_id', $purchaser, old('user_id'), ['class' => 'form-control select2']) !!}
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="pr_id" id="prID">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection


@section('js')
    <script>

    function updateDataTableSelectAllCtrl(table){
        var $table             = table.table().node();
        var $chkbox_all        = $('tbody input[type="checkbox"]', $table);
        var $chkbox_checked    = $('tbody input[type="checkbox"]:checked', $table);
        var chkbox_select_all  = $('thead input[name="select_all"]', $table).get(0);

        // If none of the checkboxes are checked
        if($chkbox_checked.length === 0){
            chkbox_select_all.checked = false;
            if('indeterminate' in chkbox_select_all){
                chkbox_select_all.indeterminate = false;
            }

        // If all of the checkboxes are checked
        } else if ($chkbox_checked.length === $chkbox_all.length){
            chkbox_select_all.checked = true;
            if('indeterminate' in chkbox_select_all){
                chkbox_select_all.indeterminate = false;
            }

        // If some of the checkboxes are checked
        } else {
            chkbox_select_all.checked = true;
            if('indeterminate' in chkbox_select_all){
                chkbox_select_all.indeterminate = true;
            }
        }
    }
    
    $(document).ready(function() {


        $('#modalBlock').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            $('#blockForm').attr("action", "{{ route('purchasing.pr.close') }}");
            $('#pr_id').attr("value",id);
        });

        $('#modalAssigned').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            $('#assignForm').attr("action", "{{ route('purchasing.pr.assign') }}");
            $('#prID').attr("value",id);
        });

        $('#tag-form-submit').on('click', function(e) {
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: "{{ route('purchasing.pr.assign') }}",
                data: $('form.tagForm').serialize(),
                success: function(response) {
                    alert(response['response']);
                },
                error: function() {
                    alert('Error');
                }
            });
            return false;
        });

        var rows_selected = [];

        var table =  $('#dataTables').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('purchasing.pr.datatables',['id' => null]) }}",
            "pageLength": 50,
            'columnDefs': [{
                'targets': 0,
                'searchable': false,
                'orderable': false,
                'width': '1%',
                'className': 'text-center',
                'render': function (data, type, full, meta){
                    return '<input type="checkbox" class="pr_id magic-checkbox" value="'+ data +'"><label></label>';
                }
            }],
            columns: [
                {data: 'id'},
                {data: 'doc_no', name: 'doc_no'},
                {data: 'dpm_no', name: 'dpm_no'},
                {data: 'category', name: 'master_items.name'},
                {data: 'department', name: 'departments.name'},
                {data: 'type', name: 'purchases.type'},
                {data: 'purchaser', name: 'users.name'},
                {data: 'created_at', name: 'created_at', searchable: false},
                {data: 'status', name: 'status', searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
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
            updateDataTableSelectAllCtrl(table);

            $('#showSelected').text('');
            $('#showSelected').text('Data Selected:'+ rows_selected.length);
            e.stopPropagation();
        });

        $('#dataTables').on('click', 'tbody td, thead th:first-child', function(e){
            $(this).parent().find('input[type="checkbox"]').trigger('click');
        });

        $('thead input[name="select_all"]', table.table().container()).on('click', function(e){
            if(this.checked){
                $('#dataTables tbody input[type="checkbox"]:not(:checked)').trigger('click');
            } else {
                $('#dataTables tbody input[type="checkbox"]:checked').trigger('click');
            }

            e.stopPropagation();
        });

        table.on('draw', function(){
            updateDataTableSelectAllCtrl(table);
        });

        $(document).on('click', "form.close button", function(e) {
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
                input: 'textarea',
                inputPlaceholder: 'Type your message here...',
                inputAttributes: {
                    'aria-label': 'Type your message here'
                },
            }).then(res => {
                if (res.value) {
                    _this.closest("form").submit();
                }
            });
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
                        'Minimal Checklist 1 Item PR',
                        'warning'
                    );
                    return false;
            }else{
                var id = arr_id;
                $('input[name="pr_id"]').val(id);
            }
        });

    });

</script>
@stop