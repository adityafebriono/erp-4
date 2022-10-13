@extends('admin.default')

@section('page-header')
  Surat Pengantar Barang
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Surat Pengantar Barang</li>
    </ol>
@endsection

@section('content')
<div class="bgc-white bd bdrs-3 p-20 mB-20">

    <div class="mB-20">
        <a href="{{ route('logistic.spb.list') }}" class="btn btn-success text-uppercase fsz-sm fw-600">
            <i class="ti-plus"></i> Input SPB
        </a>
        <a  href="#" data-toggle="collapse" data-target="#filter" class="btn btn-outline border float-right text-uppercase fsz-sm fw-600">
            FILTER | EXPORT DATA
        </a>
    </div>

    <div class="collapse mB-20" id="filter" aria-expanded="false">
        <form class="form-horizontal"id="form" method='GET'>
            {{ csrf_field() }}
            <div class="bgc-white bd bdrs-3 p-20">
                <h6>Pencarian Data</h6>
                <hr>
                <div class="form-group row">
                    <div class="col-sm-3">
                        <label>Tipe SPB</label>
                        <select class="form-control select2" name="type">
                            <option value=""></option>
                            <option value="SPB Cargo">SPB Cargo</option>
                            <option value="SPB Vendor">SPB Vendor</option>
                            <option value="SPB Vendor-Cargo">SPB Vendor-Cargo</option>
                        </select>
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
                        <label>Periode</label>
                        <div class="input-group w-100">
                            <input type="text" name="start_date"  class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" id="inlineDate" value="{{ date('m/d/Y') }}">
                            <div class="input-group-prepend">
                                <div class="input-group-text">ke</div>
                            </div>
                            <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" id="inlineDate" value="{{ date('m/d/Y') }}">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" class="btn btn-info mt-4" id="btn-filter">FILTER</button>
                        <button type="submit" class="btn btn-danger mt-4" id="btn-export">EXPORT</button>
                    </div>
                </div>
            </div>

        </form>
    </div>

    <div class="alert alert-info">
        <b>INFORMASI</b>: Halaman ini menampilkan Data SPB tahun berjalan. Gunakan fitur pencarian untuk melihat Histori SPB dengan status lainnya.
    </div>

    <div class="table-responsive mt-5">
        <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No. SPB</th>
                    <th>Tipe</th>
                    <th>Dibuat Oleh</th>
                    <th>Tgl Input</th>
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
                ajax: '{{ route('logistic.spb.datatables') }}',
                "pageLength": 50,
                columns: [
                    {data: 'doc_no', name: 'doc_no'},
                    {data: 'type', name: 'type', searchable: false},
                    {data: 'created', name: 'created', searchable: false},
                    {data: 'status', name: 'status', searchable: false},
                    {data: 'created_at', name: 'created_at', searchable: false},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ],
                "order": [[ 5, "DESC" ]]
            });


            $('#btn-filter').click( function() {
                $('form#form').attr('action',"{{ route('logistic.spb.search') }}");
                if($('form#form').valid()){
                    $('form#form').submit();
                }
            });

            $('#btn-export').click( function(e) {
                e.preventDefault();
                $('form#form').attr('action',"{{ route('logistic.spb.export') }}");
                if($('form#form').valid()){
                    $('form#form').submit();
                }
            });

        });
    </script>
@stop