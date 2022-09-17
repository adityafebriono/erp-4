@extends('admin.default')

@section('page-header')
    Inventory   
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}"> Inventory </a></li>
        <li class="breadcrumb-item active" aria-current="page">Search</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
        <div class="row">
            <div class="col-sm-6 ">
                <a href="{{ route('logistic.inventory.index') }}" class="nav-link" >
                    <i class="ti-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="col-sm-6">
                <a href="#" class="btn btn-info float-right text-uppercase fsz-sm fw-600" data-toggle="collapse" data-target="#filter">
                    <i class="ti-search"></i> Pencarian
                </a>
            </div>
        </div>

        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('logistic.inventory.search')}}" method='GET'>
                {{ csrf_field() }}
                <div class="bgc-white bd bdrs-3 p-20">
                    <h6>Form Pencarian </h6>
                    <hr>
                    <div class="form-group row">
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
                        <div class="col-sm-3">
                            <label>Status</label>
                            <select name="status" class="form-control select2">
                                <option value="">Silahkan Pilih</option>                                
                                <option value="Max Stock">Max Stock</option>                                
                                <option value="Over Stock">Over Stock</option>                                
                                <option value="Urgent Order">Urgent Order</option>                                
                                <option value="Safe Stock">Safe Stock</option>                                
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="float-right">
                            <button type="submit" class="btn btn-danger mt-3 text-uppercase fsz-sm fw-600">Cari</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <hr>

        <p>{!! $search !!}</p>

        <div class="table-responsive">
            <table id="dataTables" class="table table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Rak</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Part Number</th>
                        <th>Unit</th>
                        @if(isAdministrator() || isAdministratorCompany() || isLocationAdministrator() ||  isEmployeeAdministrator() )
                            <th>Location</th>
                        @endif
                        <th>Awal</th>
                        <th>In</th>
                        <th>Out</th>
                        <th>SOH</th>
                        <th>Min</th>
                        <th>Max</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($data) > 0)
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $item->code_rack }}</td>
                                <td>{{ $item->productCode }}</td>
                                <td>{{ $item->productName }} <br>Brand: {{ $item->productBrand }}</small></td>
                                <td>{{ $item->productPartNumber }}</td>
                                <td>{{ $item->unit }}</td>
                                @if(isAdministrator() || isAdministratorCompany() || isLocationAdministrator() ||  isEmployeeAdministrator() )
                                    <td>{{ $item->location }}</td>
                                @endif
                                <td>{{ $item->initial }}</td>
                                <td>{{ $item->in }}</td>
                                <td>{{ $item->out }}</td>
                                <td>{{ $item->stock_onhand }}</td>
                                <td>{{ $item->stock_min }}</td>
                                <td>{{ $item->stock_max }}</td>
                                <td>{!! statusInventory($item->stock_status) !!}</td>
                                <td>{{ date('d/m/Y',strtotime( $item->updated_at )) }}</td>
                                <td>
                                    <a class="btn bd dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown" >
                                        Aksi
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" >
                                        <a href="{{ route('logistic.inventory.edit', Hashids::encode($item->id)) }}" class="dropdown-item"><span class="ti-pencil icon-lg mr-2"></span>  Edit</a>
                                        @if ( Gate::allows('adjustment'))
                                            <a href="{{ route('logistic.inventory.adjustment', ['id' => Hashids::encode($item->id)]) }}" class="dropdown-item"><span class="ti-write icon-lg mr-2"></span>  Adjustment</a>
                                        @endif
                                        @if ( Gate::allows('writeoff'))
                                        <a href="{{ route('logistic.inventory.writeoff', ['id' => Hashids::encode($item->id)]) }}" class="dropdown-item"><span class="fa fa-eraser text-danger icon-lg mr-2"></span> Write Off</a>
                                        @endif

                                        <a href='#' title='Print Data' onclick="printExternal('{{ route('logistic.inventory.print_qr',['id' => Hashids::encode($item->id) ] ) }}')" class='dropdown-item' ><span class='ti-search mr-2'></span> Print QR</a>

                                        <div class="dropdown-divider"></div>
                                        <a href="{{ route('logistic.inventory.history', ['id' => Hashids::encode($item->id)]) }}" class="dropdown-item"><span class="ti-server icon-lg mr-2"></span>  Kartu Stock</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td colspan="12" class="text-center"> Data tidak ditemukan</td></tr>
                    @endif
                </tbody>
            </table>
            {{ $data->links() }}
        </div>
    </div>

@endsection


@section('js')
    <script>
        function printExternal(url) {
            var printWindow = window.open(url, 'Print', 'left=200, top=200, width=950, height=800, toolbar=0, resizable=0');
            printWindow.addEventListener('load', function() {
                printWindow.print();
            }, true);
        }
    </script>
@endsection
