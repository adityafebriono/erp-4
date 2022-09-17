@extends('admin.default')

@section('page-header')
   Bukti Penerimaan Barang
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Bukti Penerimaan Barang</li>
    </ol>
@endsection

@section('content')

<div class="bgc-white bd bdrs-3 p-20 mB-20">
        <div class="mB-20">
            <a href="{{ route('logistic.bpb.list') }}" class="btn btn-success">
                Input BPB
            </a>
           
            <a  href="#" data-toggle="collapse" data-target="#export" class="btn btn-outline border float-right">
                <i class="fa fa-file-excel-o text-success icon-lg"></i> Export Data
            </a>
            <a href="#" class="btn btn-outline border float-right mr-2" data-toggle="collapse" data-target="#filter">
                <i class="ti-search"></i> Pencarian
            </a>
        </div>

        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('logistic.bpb.search')}}" method='GET'>
                {{ csrf_field() }}
                <div class="bgc-white bd bdrs-3 p-20">
                    <h6>Pencarian Data</h6>
                    <hr>
                
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label>No. BPB</label>
                            <input type="text" name="doc_no" class="form-control">
                        </div>
                        <div class="col-sm-3">
                            <label>No. SPB</label>
                            <input type="text" name="spb_no" class="form-control">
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
                        <div class="col-sm-3">
                            <label>Periode </label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date"  class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" required>
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" required>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="float-right">
                            <button type="submit" class="btn btn-danger mt-3">CARI DATA</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="collapse mB-20" id="export" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('logistic.bpb.export')}}" method='POST'>
                {{ csrf_field() }}
                <div class="bgc-white bd bdrs-3 p-20">
                    <h6>Export Data</h6>
                    <hr>
                
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label>No. BPB</label>
                            <input type="text" name="doc_no" class="form-control">
                        </div>
                        <div class="col-sm-3">
                            <label>No. SPB</label>
                            <input type="text" name="spb_no" class="form-control">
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
                        <div class="col-sm-3">
                            <label>Location </label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date"  class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" required>
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" required>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="float-right">
                            <button type="submit" class="btn btn-danger mt-4">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>


        <div class="table-responsive mT-40">
     
            <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>No. BPB</th>
                        <th>No. SPB</th>
                        <th>Penerima</th>
                        <th>Status</th>
                        <th>Tgl Input</th>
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
                ajax: '{{ route('logistic.bpb.datatables') }}',
                "pageLength": 50,
                columns: [
                    {data: 'doc_no', name: 'doc_no'},
                    {data: 'noSPB',  name: 'spb.doc_no'},
                    {data: 'received_by', name: 'received_by', searchable: false},
                    {data: 'status', name: 'status', searchable: false},
                    {data: 'created_at', name: 'created_at', searchable: false},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                'columnDefs': [
                    { className: 'text-right', targets: [2] },
                ],
                "order": [[ 5, "DESC" ]]
            });
            
        });
    </script>
@stop