@extends('admin.default')

@section('page-header')
    Approval DPM 
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Approval DPM</li>
    </ol>
@endsection

@section('content')

<div class="row mB-40">
    <div class="col-sm-12">
        <div class="bgc-white bd bdrs-3 p-20 mB-20">
            <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>No. DPM</th>
                        <th>Kapal/Departemen</th>
                        <th>Dibuat Oleh</th>
                        <th>Tgl Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@endsection


@section('js')
    <script>
    $(document).ready(function() {
        $('#dataTables').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('approval.purchase.datatables') }}',
            "pageLength": 50,
            columns: [
                {data: 'doc_no', name: 'doc_no'},
                {data: 'department', name: 'department'},
                {data: 'created', name: 'created', searchable: false},
                {data: 'created_at', name: 'created_at', searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "order": [[ 3, "desc" ]]
        });
    });
</script>
@stop