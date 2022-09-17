@extends('admin.default')

@section('page-header')
    Adjustment Stock
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.adjustment_stock.index') }}">Adjustment Stock</a></li>
        <li class="breadcrumb-item active" aria-current="page">Search</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
        <div class="row">
            <div class="col-sm-6 ">
                <a href="{{ route('logistic.adjustment_stock.index') }}" class="nav-link" >
                    <i class="ti-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="col-sm-6">
                <a href="#" class="btn btn-info float-right" data-toggle="collapse" data-target="#filter">
                    <i class="ti-search"></i> Pencarian
                </a>
            </div>
        </div>

        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('logistic.adjustment_stock.search')}}" method='GET'>
                {{ csrf_field() }}
                <div class="bgc-white bd bdrs-3 p-20">
                    <h6>Pencarian Data</h6>
                    <hr>
                    <div class="form-group row">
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
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-danger mt-4">Submit</button>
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
                            {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-6">
                            <label>Tanggal Input</label>
                            <div class="input-group w-100">
                                <input type="text" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" required>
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

        <hr>


        <p>{!! $search !!}</p>
        <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Rak</th>
                    <th>Produk</th>
                    <th>Qty Awal</th>
                    <th>Qty Fisik</th>
                    <th>Reason</th>
                    <th>Input Oleh</th>
                    <th>Tanggal Input</th>
                </tr>
            </thead>

            <tbody>
                @if(count($data) > 0)
                    @foreach ($data as $item)
                        <tr >
                            <td>{{ $item->doc_no }}</td>
                            <td>{{ $item->code_rack }}</td>
                            <td>{{ $item->productName }} <br><small>Kode: {{ $item->productCode }} </small></td>
                            <td>{{ $item->qty_awal }}</td>
                            <td>{{ $item->qty_fisik }}</td>
                            <td>{{ $item->reason }}</td>
                            <td>{{ $item->created }}</td>
                            <td>{{ date('d/m/Y',strtotime( $item->created_at)) }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr><td colspan="8" class="text-center"> Data tidak ditemukan</td></tr>
                @endif
            </tbody>
        </table>
        {{ $data->links() }}
    </div>

@endsection
