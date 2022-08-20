@extends('admin.default')

@section('page-header')
   Laporan Penerimaan Barang
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Laporan Penerimaan Barang</li>
    </ol>
@endsection

@section('content')

<div class="bgc-white bd bdrs-3 p-20 mB-20">

    <div class="mB-20">
        <a href="{{ route('logistic.lpb.list') }}" class="btn btn-success text-uppercase fsz-sm fw-600">
            <i class="ti-plus"></i> Input LPB
        </a>
       
        <a  href="#" data-toggle="collapse" data-target="#export" class="btn btn-outline border float-right text-uppercase fsz-sm fw-600">
            <i class="fa fa-file-excel-o text-success icon-lg"></i> Export Data
        </a>
        <a href="#" class="btn btn-outline border float-right mr-2" data-toggle="collapse" data-target="#filter">
            <i class="ti-search"></i> Pencarian
        </a>
    </div>

    <div class="collapse mB-20" id="filter" aria-expanded="false">
        <form class="form-horizontal" action="{{ route('logistic.lpb.search')}}" method='GET'>
            {{ csrf_field() }}

            <div class="bgc-white bd bdrs-3 p-20">
                <h6>Pencarian Data</h6>
                <hr>
                <div class="form-group row">
                    <div class="col-sm-3">
                        <label>No. LPB</label>
                        <input type="text" name="doc_no" class="form-control">
                    </div>
                    <div class="col-sm-3">
                        <label>No. PO</label>
                        <input type="text" name="po_no" class="form-control">
                    </div>
                    <div class="col-sm-3">
                        <label>No. PR</label>
                        <input type="text" name="pr_no" class="form-control">
                    </div>
                    <div class="col-sm-3">
                        <label>No. DPM</label>
                        <input type="text" name="dpm_no" class="form-control">
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-sm-3">
                        <label>Location </label>
                        @if(isAdministrator() || isAdministratorCompany() || isAdmin())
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
                            <input type="text" name="start_date"  class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" id="inlineDate">
                            <div class="input-group-prepend">
                                <div class="input-group-text">ke</div>
                            </div>
                            <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" id="inlineDate">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="float-right">
                        <button type="submit" class="btn btn-danger mt-3 text-uppercase fsz-sm fw-600">CARI</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="collapse mB-20" id="export" aria-expanded="false">
        <form class="form-horizontal" action="{{ route('logistic.lpb.export')}}" method='POST'>
            {{ csrf_field() }}
            <div class="bgc-white bd bdrs-3 p-20">
                <h6>Export Data</h6>
                <hr>
             
                <div class="form-group row">
                     <div class="col-sm-3">
                        <label>No. PO</label>
                        <input type="text" name="po_no" class="form-control">
                    </div>
                    <div class="col-sm-3">
                        <label>No. PR</label>
                        <input type="text" name="pr_no" class="form-control">
                    </div>
                    <div class="col-sm-3">
                        <label>No. DPM</label>
                        <input type="text" name="dpm_no" class="form-control">
                    </div>
                    <div class="col-sm-3">
                        <label>Location </label>
                        @if(isAdministrator() || isAdministratorCompany() || isAdmin())
                            {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2', 'id'=>'location_id']) !!}
                        @elseif(isAdministratorLocation())
                            <input type="text" readonly class="form-control" value="{{ getDataByID('locations',Auth::user()->location_id )->name }}">
                            <input type="hidden" name="location_id" id="location_id" value="{{ Auth::user()->location_id }}">
                        @else
                            <input type="text" readonly class="form-control" value="{{ getDataByID('locations',Auth::user()->location_id)->name }}">
                            <input type="hidden" name="location_id" id="location_id" value="{{Auth::user()->location_id}}">
                        @endif
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-4">
                        <label>Periode </label>
                        <div class="input-group w-100">
                            <input type="text" name="start_date"  class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" id="inlineDate">
                            <div class="input-group-prepend">
                                <div class="input-group-text">ke</div>
                            </div>
                            <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" id="inlineDate">
                        </div>
                    </div>
                </div>
                  
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="float-right">
                        <button type="submit" class="btn btn-danger mt-3 text-uppercase fsz-sm fw-600">Export</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <div class="alert alert-info">
        <b>INFORMASI</b>: Halaman ini menampilkan Data LPB tahun berjalan. Gunakan fitur pencarian untuk melihat Histori LPB dengan status lainnya.
    </div>

    <div class="tbl-responsive mt-5">
        <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No. LPB</th>
                    <th>No. PO</th>
                    <th>No. PR</th>
                    <th>No. DPM</th>
                    <th>Penerima</th>
                    <th>Dibuat</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
        </table>
    </div>
</div>


@endsection



	

@section('js')
    <script>
        $(document).ready(function() {
            $('#dataTables').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('logistic.lpb.datatables') }}',
                "pageLength": 50,
                columns: [
                    {data: 'doc_no', name: 'doc_no'},
                    {data: 'po_no', name: 'po.doc_no'},
                    {data: 'pr_no', name: 'purchase_requisitions.doc_no'},
                    {data: 'dpm_no', name: 'purchase_requisitions.dpm_no'},
                    {data: 'received_by', name: 'received_by', searchable: false},
                    {data: 'created_at', name: 'created_at', searchable: false},
                    {data: 'status', name: 'status', searchable: false},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                "order": [[ 5, "DESC" ]]
            });

        });
    </script>
@stop