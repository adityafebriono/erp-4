@extends('admin.default')

@section('page-header')
    Purchase Requisition
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('purchasing.pr') }}">Purchase Requisition</a></li>
        <li class="breadcrumb-item active" aria-current="page">Search</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
        <div class="row">
            <div class="col-sm-6 ">
                <a href="{{ route('purchasing.pr') }}" class="btn btn-outline btn-lg">
                    <i class="ti-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="col-sm-6">
                <form class="form-horizontal" target="_blank" action="{{ route('purchasing.pr.print.merge')}}" method='POST'>
                    {{ csrf_field() }}
                    <input type="hidden" name="pr_id">
                    <button type="submit" class="btn  btn-outline border float-right border ml-2" id="btnPrint"> <i class="ti-printer icon-lg"></i> PRINT</button>
                </form>
                <a href="#" data-toggle="collapse" data-target="#filter"  class="btn btn-info ml-2 float-right">
                    Pencarian | Export Data
                </a>
            </div>
        </div>

        <hr>
        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" action="" method='GET' id="form">
                {{ csrf_field() }}
                <div class="bd p-20">
                   <input type="hidden" name="mode" value="search">
                    <div class="form-group row">
                        <div class="col-sm-2">
                            <label>Tipe</label>
                            {!! Form::select('type', $type, $data['type'], ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Status</label>
                            {!! Form::select('status', $status, $data['status'], ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Kategori</label>
                            {!! Form::select('category_id', $category, $data['category_id'], ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Lokasi</label>
                            {!! Form::select('location_id', $location, $data['location_id'], ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-4">
                            <label>Periode</label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" value="{{ $data['start_date'] }}">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" value="{{ $data['end_date'] }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-right">
                                <button type="submit" class="btn btn-danger" id="btn-filter">CARI</button>
                                <button type="submit" class="btn btn-success" id="btn-export">EXPORT DATA</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive mT-30">
            <p>{!! $search !!}</p>
            <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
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
                <div class="modal-header">
                    <h5 class="modal-title">Assigned PR</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div id="modalAssignedContent"></div>
                </div>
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

  
        var rows_selected = [];

        var table =  $('#dataTables').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('purchasing.pr.datatables',$query) }}",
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
                {data: 'type', name: 'type'},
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

        $('#btn-filter').click( function() {
            $('form#form').attr('action',"{{ route('purchasing.pr.search') }}");
            if($('form#form').valid()){
                $('form#form').submit();
            }
        });

        $('#btn-export').click( function(e) {
            e.preventDefault();
            $('form#form').attr('action',"{{ route('purchasing.pr.export') }}");
            if($('form#form').valid()){
                $('form#form').submit();
            }
        });

        $('#modalAssigned').on('show.bs.modal', function (e) {
            var id = $(e.relatedTarget).data('id');
            console.log(id);
            $('#modalAssignedContent').load("{{ route('purchasing.pr.assign') }}?id="+ id);
        });

        $(document).on("click", "#btnPrint", function(e) {
            var arr_id = [];
            $('.pr_id:checkbox:checked').each(function() {
                var value = $(this).val();
                arr_id.push(value);
            });
            var id = arr_id;
            $('input[name="pr_id"]').val(id);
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
            }).then(res => {
                if (res.value) {
                    _this.closest("form").submit();
                }
            });
        });

        $('#modalBlock').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            $('#blockForm').attr("action", "{{ route('purchasing.pr.close') }}");
            $('#pr_id').attr("value",id);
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
@stop
