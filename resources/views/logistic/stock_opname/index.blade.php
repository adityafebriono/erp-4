@extends('layouts.app')

@section('page-header')
    Stock Opname
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Stock Opname</li>
    </ol>
@endsection

@section('content')

<div class="row mB-40">
 
    <div class="col-sm-12">
        <div class="bgc-white p-20 bd">
        
            <div class="mB-20 mT-10">
                <div class="row">
                    <div class="col-sm-6">
                      
                    </div>
                    <div class="col-sm-6">
                        <a  href="#" data-toggle="collapse" data-target="#export" class="btn btn-outline border-dark float-right text-uppercase fsz-sm fw-600">
                            <i class="fa fa-file-excel-o text-success icon-lg"></i> Export Data
                        </a>
                    </div>
                </div>
            </div>
            <hr>
        
            <div class="collapse mB-20" id="export" aria-expanded="false">
                <form class="form-horizontal" action="{{ route('logistic.stock_opname.export')}}" method='POST'>
                    {{ csrf_field() }}
                    <div class="bgc-white bd bdrs-3 p-20">
                        <h6>Export Data</h6>
                        <hr>
                        <div class="row">
                            @if(isAdministrator() || isAdministratorCompany() || isAdmin())
                                <div class="col-sm-3">
                                    <label>Lokasi </label>
                                    {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2', 'required ' => 'required', 'id'=>'location_id']) !!}
                                </div>
                            @elseif(isAdministratorLocation())
                                <input type="hidden" name="location_id" value="{{ Auth::user()->location_id }}">
                            @else
                                <input type="hidden" name="location_id" value="{{ Auth::user()->location_id }}">
                            @endif
                            <div class="col-sm-3">
                                <label>Periode </label>
                                <div class="input-group w-100">
                                    <input type="text" name="start_date" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" required value="{{ date('m/d/Y') }}">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">ke</div>
                                    </div>
                                    <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" required value="{{ date('m/d/Y') }}">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label>Kategori</label>
                                {!! Form::select('item_id', $master_item, old('item_id'), ['class' => 'form-control select2 item']) !!}
                            </div>
                            <div class="col-sm-2 mt-4">
                                <button type="submit" class="btn btn-danger ">Export</button>
                            </div>
                        </div>
                    </div>
                  
                </form>
            </div> 

            <div class="table-responsive mt-4">
                <table id="dataTables" class="table table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th style="width:120px">TANGGAL</th>
                            <th style="width:120px">RAK</th>
                            <th style="width:120px">KODE</th>
                            <th>NAMA BARANG /  DESKRIPSI</th>
                            <th>STN</th>
                            @if(isAdministrator() || isAdministratorCompany() || isLocationAdministrator() ||  isEmployeeAdministrator() )
                                <th style="width:80px">LOKASI</th>
                            @endif
                            <th style="width:80px">ACTUAL STOCK</th>
                            <th style="width:80px">GOOD STOCK</th>
                            <th style="width:80px">BAD STOCK</th>
                            <th>NOTES</th>
                            <th>DIINPUT OLEH</th>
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
      
            $('#dataTables').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('logistic.stock_opname.datatables') }}',
                columns: [
                    {data: 'created_at', name: 'created_at', searchable: false},
                    {data: 'code_rack', name: 'code_rack'},
                    {data: 'productCode', name: 'master_item_products.code'},
                    {data: 'productname', name: 'master_item_products.name'},
                    {data: 'unit', name: 'unit', searchable: false},
                    @if(isAdministrator() || isAdministratorCompany() || isLocationAdministrator() ||  isEmployeeAdministrator() )
                        {data: 'location', name: 'location', searchable: false},
                    @endif
                    {data: 'actual_stock', name: 'actual_stock', searchable: false},
                    {data: 'good_stock', name: 'good_stock', searchable: false},
                    {data: 'bad_stock', name: 'bad_stock', searchable: false},
                    {data: 'notes', name: 'notes', searchable: false},
                    {data: 'created', name: 'created', searchable: false},
                ],
                "order": [[ 4, "desc" ]]
            });

        });
    </script>
@stop