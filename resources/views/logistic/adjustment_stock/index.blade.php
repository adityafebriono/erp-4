@extends('admin.default')

@section('page-header')
    Stock Adjustment
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item active" aria-current="page">Stock Adjustment</li>
    </ol>
@endsection


@section('content')
<div class="row mB-40">

	<div class="col-sm-12">
        <div class="bgc-white p-30 bd">

            <div class="mB-20 mT-10">
                <a href="#" class="btn btn-success" data-toggle="collapse" data-target="#filter">
                    <i class="ti-search"></i> Pencarian
                </a>
                <a  href="#" data-toggle="collapse" data-target="#export" class="btn btn-outline border float-right">
                    <i class="fa fa-file-excel-o text-success icon-lg"></i> Export Data
                </a>
            </div>

            <div class="alert alert-info">Pembuatan Stock Adjustment dilakukan di Menu Inventory</div>

            <div class="collapse mB-20" id="filter" aria-expanded="false">
                <form class="form-horizontal" action="{{ route('logistic.adjustment_stock.search')}}" method='GET'>
                    {{ csrf_field() }}
                    <div class="bgc-white bd bdrs-3 p-20">
                        <h6>Form Pencarian </h6>
                        <hr>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Nomor</label>
                                <input type="text" name="doc_no" class="form-control">
                            </div>
                            <div class="col-sm-3">
                                <label>Kode Barang</label>
                                <input type="text" name="product_code" class="form-control">
                            </div>
                            <div class="col-sm-3">
                                <label>Lokasi</label>
                                @if(isAdministrator() || isAdministratorCompany() || isAdmin() )
                                    {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2', 'id'=>'location_id']) !!}
                                @elseif(isAdministratorLocation())
                                    <input type="text" readonly class="form-control" value="{{ getDataByID('locations',Auth::user()->location_id )->name }}">
                                    <input type="hidden" name="location_id" id="location_id" value="{{ Auth::user()->location_id }}">
                                @else
                                    <input type="text" readonly class="form-control" value="{{ getDataByID('locations',Auth::user()->location_id)->name }}">
                                    <input type="hidden" name="location_id" id="location_id" value="{{Auth::user()->location_id}}">
                                @endif
                            </div>
                            <div class="col-sm-3">
                                <label>Periode</label>
                                <div class="input-group w-100">
                                    <input name="start_date" type="text" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" required >
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">ke</div>
                                    </div>
                                    <input type="text" name="end_date" class="form-control datepicker" placeholder="mm/dd/yyyy" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-right">
                                <button type="submit" class="btn btn-danger mt-3">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>      

            <div class="collapse mB-20" id="export" aria-expanded="false">
                <form class="form-horizontal" action="{{ route('logistic.adjustment_stock.export')}}" method='POST'>
                    {{ csrf_field() }}
                    <div class="bgc-white bd bdrs-3 p-20">
                        <h6>Export Data</h6>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Lokasi</label>
                                @if(isAdministrator() || isAdministratorCompany())
                                    {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2', 'id'=>'location_id']) !!}
                                @elseif(isAdministratorLocation())
                                    <input type="text" readonly class="form-control" value="{{ getDataByID('locations',Auth::user()->location_id )->name }}">
                                    <input type="hidden" name="location_id" id="location_id" value="{{ Auth::user()->location_id }}">
                                @else
                                    <input type="text" readonly class="form-control" value="{{ getDataByID('locations',Auth::user()->location_id)->name }}">
                                    <input type="hidden" name="location_id" id="location_id" value="{{Auth::user()->location_id}}">
                                @endif
                            </div>
                            <div class="col-sm-6">
                                <label>Tanggal Input</label>
                                <div class="input-group w-100">
                                    <input type="text" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" required >
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">ke</div>
                                    </div>
                                    <input type="text" class="form-control datepicker" placeholder="mm/dd/yyyy" required>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <button type="submit" class="btn btn-danger mt-4">Export</button>
                            </div>
                        </div>
                    </div>
                  
                </form>
            </div>   
 


            <hr class="mB-30">
            <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Qty Awal</th>
                        <th>Qty Fisik</th>
                        <th style="width:300px">Reason</th>
                        <th>Tanggal Input</th>
                        <th>Input Oleh</th>
                    </tr>
                </thead>
            </table>
		</div>  
	</div>
</div>
	
@stop

@section('js')
    <script>
        $(document).ready(function() {
      
            $('#dataTables').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('logistic.adjustment_stock.datatables') }}',
                columns: [
                    {data: 'doc_no', name: 'doc_no'},
                    {data: 'productName', name: 'master_item_products.name'},
                    {data: 'qty_awal', name: 'qty_awal', searchable: false},
                    {data: 'qty_fisik', name: 'qty_fisik', searchable: false},
                    {data: 'reason', name: 'reason', searchable: false},
                    {data: 'created_at', name: 'created_at', searchable: false},
                    {data: 'created', name: 'created', searchable: false},
                ],
                "order": [[ 6, "desc" ]]
            });

        });
    </script>
@stop