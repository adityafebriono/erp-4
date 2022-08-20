@extends('admin.default')

@section('page-header')
  Asuransi Cargo
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.insurance_cargo.index') }}">Asuransi Cargo</a></li>
        <li class="breadcrumb-item active" aria-current="page">Search</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
    <div class="row">
            <div class="col-sm-6 ">
                <a href="{{ route('logistic.insurance_cargo.index') }}" class="nav-link" >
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
            <form class="form-horizontal" action="{{ route('logistic.insurance_cargo.search')}}" method='GET'>
                {{ csrf_field() }}
                <div class="bgc-white bd bdrs-3 p-20">
                    <h6>Pencarian Data</h6>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <label>No. Dokumen</label>
                            <input type="text" name="doc_no" class="form-control">
                        </div>
                        <div class="col-sm-3">
                            <label>No. SPB</label>
                            <input type="text" name="spb_no" class="form-control">
                        </div>
                        <div class="col-sm-4">
                            <label>Tanggal Input</label>
                            <div class="input-group w-100">
                                <input type="text" class="form-control datepicker m-r-n-1" name="start_date" placeholder="mm/dd/yyyy">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date" class="form-control datepicker" placeholder="mm/dd/yyyy">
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
        <hr>

        <p>{!! $search !!}</p>
        <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Delivery Number</th>
                    <th>No. SPB</th>
                    <th>Periode</th>
                    <th>Risk Location</th>
                    <th>Tgl Input</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @if(count($insurance_cargo) > 0)
                    @foreach ($insurance_cargo as $item)
                        <tr >
                            <td>{{ $item->doc_no }}</td>
                            <td>{{ $item->noSPB }}</td>
                            <td>{{ $item->period }}</td>
                            <td>{{ $item->risk_location }}</td>
                            <td>{{ $item->created }}</td>
                            <td>{{ date('d/m/Y',strtotime( $item->created_at)) }}</td>
                            <td>
                                <a href="{{ route('logistic.insurance_cargo.show', ['id' => Hashids::encode($item->id)]) }}" title="{{ trans('app.show_title') }}" data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr><td colspan="7" class="text-center"> Data tidak ditemukan</td></tr>
                @endif
            </tbody>
        </table>
        {{ $insurance_cargo->links() }}
    </div>

@endsection
