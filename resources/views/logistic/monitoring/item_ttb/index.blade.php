@extends('layouts.app')

@section('page-header')
     Monitoring Item TTB
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page"> Monitoring Item TTB</li>
    </ol>
@endsection

@section('content')
<div class="bgc-white bd bdrs-3 p-20 mB-20">

    <div class="alert alert-info">
        - Monitoring item TTB digunakan untuk memonitoring item TTB.
    </div>

    <div class="table-responsive">
            <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Nama Item</th>
                        <th>Quantity</th>
                        <th>Satuan</th>
                        <th>No. TTB</th>
                        <th>Company</th>
                        <th>Project</th>
                        <th>Departemen/Kapal</th>
                        <th>Operator</th>
                        <th>Penerima</th>
                        <th>Tgl Input</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>
            </table>
    </div>

</div>
@endsection

@section('js')

<script>
$(document).ready(function () {
    $('#dataTables').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('logistic.monitoring.item_ttb.datatables') }}',
        "pageLength": 50,
        order: [[1, 'desc']], 
        columns: [
            { data: 'product', name: 'master_item_products.name' },
            { data: 'quantity', name: 'inventory_ttb_items.qty' },
            { data: 'satuan', name: 'measures.name' },
            { data: 'doc_no', name: 'inventory_ttbs.doc_no' },
            { data: 'company', name: 'companies.name' },
            { data: 'project', name: 'projects.name' },
            { data: 'department', name: 'departments.name' }, 
            { data: 'operator', name: 'inventory_ttbs.operator' },
            { data: 'penerima', name: 'inventory_ttbs.received' }, 
            { data: 'created_at', name: 'inventory_ttbs.created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });
});
</script>

@endsection
