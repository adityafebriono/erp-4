@extends('admin.default')

@section('page-header')
    Tanda Terima Barang (TTB)
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.ttb.index') }}">Tanda Terima Barang (TTB) </a></li>
        <li class="breadcrumb-item active" aria-current="page">Search</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
        <div class="row">
            <div class="col-sm-6 ">
                <a href="{{ route('logistic.ttb.index') }}" class="nav-link" >
                    <i class="ti-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="col-sm-6">
                <a href="#" data-toggle="collapse" data-target="#export" class="btn btn-outline border float-right">
                    FILTER | EXPORT DATA
               </a>
            </div>
        </div>

        <hr>

        <div class="collapse mB-20" id="export" aria-expanded="false">
            <form class="form-horizontal" id="form">
                {{ csrf_field() }}
                <div class="bgc-white bd bdrs-3 p-20">
                    <h6>Filter | Export Data</h6>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <label>Lokasi</label>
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
                            <label>Kapal/Departemen</label>
                            {!! Form::select('department_id', $department, old('department_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Project</label>
                            {!! Form::select('project_id', $project, old('project_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Tanggal Input</label>
                            <div class="input-group w-100">
                                <input type="text" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy" name="start_date" required value="{{ $start_date }}">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" class="form-control datepicker" placeholder="mm/dd/yyyy" name="end_date" required value="{{ $end_date }}">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn btn-info mt-4" id="btn-filter">FILTER</button>
                            <button type="submit" class="btn btn-success mt-4" id="btn-export">EXPORT</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>  



        <p>{!! $search !!}</p>
        <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Operator</th>
                    <th>Penerima</th>
                    <th>Kapal/Departemen</th>
                    <th>Project</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @if(count($data) > 0)
                    @foreach ($data as $item)
                        <tr >
                            <td>{{ $item->doc_no }}</td>
                            <td>{{ $item->operator }}</td>
                            <td>{{ $item->received }}</td>
                            <td>{{ $item->department }}</td>
                            <td>{{ $item->project }}</td>
                            <td>{{ date('d/m/Y',strtotime( $item->date_transaction)) }}</td>
                            <td>
                                <?php

                                $url = 'printExternal("/logistic/ttb_print/'.Hashids::encode($item->id).'")';
                                $url_print = "<a onclick='".$url."' data-toggle='Print' class='btn btn-outline'><span class='ti-printer icon-lg'></span> </a>";  
                                $url_show  = "<a href='".route('logistic.ttb.show', Hashids::encode($item->id))."'class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";  
                                $url_edit = "<a href='".route('logistic.ttb.edit',  Hashids::encode($item->id))."' title='Edit' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";  

                                $url_download = '';
                                if($item->file != NULL){
                                    $path = Storage::url($item->file);
                                    $url_download = "<a download href='".$path ."' data-toggle='Download BA' class='btn btn-outline'><span class='fa fa-file-pdf-o icon-lg text-danger'></span> </a>";  
                                }

                                if($item->status==0){
                                    echo $url_edit.$url_show.$url_download;
                                }else{
                                    echo $url_show.$url_print.$url_download;
                                }
                                ?>

                            </td>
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



@section('js')
    <script>
        $(document).ready(function() {
      

            $('#btn-filter').click( function() {
                $('form#form').attr('action',"{{ route('logistic.ttb.search') }}");
                if($('form#form').valid()){
                    $('form#form').submit();
                }
            });

            $('#btn-export').click( function(e) {
                e.preventDefault();
                $('form#form').attr('action',"{{ route('logistic.ttb.export') }}");
                if($('form#form').valid()){
                    $('form#form').submit();
                }
            });
        });

        function printExternal(url) {
			var printWindow = window.open(url, 'Print', 'left=200, top=200, width=950, height=800, toolbar=0, resizable=0');
			printWindow.addEventListener('load', function() {
				printWindow.print();
			}, true);
		}
    </script>
@stop