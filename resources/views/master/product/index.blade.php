@extends('admin.default')

@section('page-header')
    Produk
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Produk</li>
    </ol>
@endsection

@section('content')

<div class="row mB-40">

    <div class="col-sm-12">
        <div class="bgc-white p-20 bd">
             @include('master.menulogistik')
            <h6>Produk</h6>
            <hr class="mB-30">

            <div class="mB-20">
                <a href="{{ route('master.item_products.create') }}" class="btn btn-info text-uppercase fsz-sm fw-600">
                    <i class="ti-plus"></i> Tambah
                </a>
                <a  href="#" data-toggle="collapse" data-target="#filter" class="btn btn-outline border mL-3 float-right text-uppercase fsz-sm fw-600" aria-controls="filter">
                    <i class="ti-search"></i> Filter
                </a>

                <a  href="#" data-toggle="collapse" data-target="#export" class="btn btn-outline border  mL-3 float-right text-uppercase fsz-sm fw-600" aria-controls="export">
                    <i class="fa fa-file-excel-o text-success icon-lg"></i> Export Data
                </a>
                @if(isAdministrator() || isAdministratorCompany())
                    <a href="{{ route('master.item_products.upload') }}" class="btn btn-outline border  float-right text-uppercase fsz-sm fw-600">
                        <i class="fa fa-file-excel-o text-danger icon-lg"></i> Upload
                    </a>
                @endif
             </div>


            <div class="collapse mB-20 multi-collapse" id="filter" aria-expanded="false">
                <form class="form-horizontal" action="{{ route('master.item_products.search')}}" method='GET'>
                    {{ csrf_field() }}
                    <div class="bgc-white bd bdrs-3 p-20">
                        <h6>Form Pencarian </h6>
                        <hr>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Kategori</label>
                                {!! Form::select('item_id', $item, old('item_id'), ['class' => 'form-control select2 item']) !!}
                            </div>
                            <div class="col-sm-3">
                                <label>Brand</label>
                                {!! Form::select('brand_id', $brand, old('brand_id'), ['class' => 'form-control select2 brand']) !!}
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12" style="text-align: right">
                                <button type="submit" class="btn btn-danger mt-4"><i class="fa fa-search" aria-hidden="true"></i> Cari</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="collapse mB-20 multi-collapse" id="export" aria-expanded="false">
                <form class="form-horizontal" action="{{ route('master.item_products.export')}}" method='POST'>
                    {{ csrf_field() }}
                    <div class="bgc-white bd bdrs-3 p-20">
                        <h6>Export Data</h6>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Kategori</label>
                                {!! Form::select('item_id', $item, old('item_id'), ['class' => 'form-control select2 item']) !!}
                            </div>
                            <div class="col-sm-3">
                                <label>Brand</label>
                                {!! Form::select('brand_id', $brand, old('brand_id'), ['class' => 'form-control select2 brand']) !!}
                            </div>
                            <div class="col-sm-3">
                                <button type="submit" class="btn btn-danger mt-4">Export</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th style="width:120px">Code</th>
                            <th>Name</th>
                            <th>Part Number</th>
                            <th>Brand</th>
                            <th>Satuan</th>
                            <th>Status</th>
                            <th>Dibuat Oleh</th>
                            <th>Tgl Update</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script>
    $(document).ready(function() {
        $('.type_id').select2({
            placeholder: "Silahkan Pilih"
        });

        $('#dataTables').DataTable({
            pageLength: 25,
            processing: true,
            serverSide: true,
            ajax: '{{ route('master.item_products.datatables') }}',
            columns: [
                {data: 'code', name: 'code'},
                {data: 'name', name: 'name'},
                {data: 'part_number', name: 'part_number'},
                {data: 'brand', name: 'master_item_brands.name'},
                {data: 'unit', name: 'unit',  orderable: false, searchable: false},
                {data: 'status', name: 'status', searchable: false},
                {data: 'created_by', name: 'users.name'},
                {data: 'updated_at', name: 'updated_at'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            "order": [[ 8, "desc" ]]
        });
    });
</script>
@stop
