@extends('admin.default')

@section('page-header')
    Bukti Penerimaan Barang (BPB)
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.bpb.index') }}">Bukti Penerimaan Barang</a></li>
        <li class="breadcrumb-item active" aria-current="page">Search</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
        <div class="row">
            <div class="col-sm-6 ">
                <a href="#" class="btn btn-info" data-toggle="collapse" data-target="#filter">
                    <i class="ti-search"></i> Pencarian
                </a>
            </div>
            <div class="col-sm-6">
                <a href="{{ route('purchasing.po.create') }}" class="btn btn-outline border float-right">
                    <i class="fa fa-file-excel-o text-success icon-lg"></i> Export Data
                </a>
            </div>
        </div>

        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('logistic.bpb.search')}}" method='GET'>
                {{ csrf_field() }}
                <div class="bgc-white bd bdrs-3 p-20">
                    <h6>Pencarian BPB</h6>
                    <hr>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group row">
                                <label class="col-form-label col-sm-3">No. BPB</label>
                                <div class="col-sm-6">
                                    <input type="text" name="doc_no" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-form-label col-sm-3">No. SPB</label>
                                <div class="col-sm-6">
                                    <input type="text" name="spb_no" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Location </label>
                                <div class="col-sm-6">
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
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group row">
                                <label class="col-form-label col-sm-3">Periode</label>
                                <div class="col-sm-9">
                                    <div class="input-group w-100">
                                        <input type="text" name="start_date"  class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" id="inlineDate">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">ke</div>
                                        </div>
                                        <input type="text"  name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy" id="inlineDate">
                                    </div>
                                </div>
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
                    <th>No. BPB</th>
                    <th>No. SPB</th>
                    <th>Penerima</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @foreach ($po as $item)
                    <tr >
                        <td>{{ $item->doc_no }}</td>
                        <td>{{ $item->noSPB }}</td>
                        <td>{{ $item->received_by }}</td>
                        <td>
                            <a href="{{ route('logistic.bpb.show', ['id' => Hashids::encode($item->id)]) }}" title="{{ trans('app.show_title') }}" data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $po->links() }}
    </div>

@endsection
