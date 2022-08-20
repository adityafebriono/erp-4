@extends('admin.default')

@section('page-header')
    Produk
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Master Logistik</li>
    </ol>
@endsection

@section('content')

<div class="row mB-40">
    <div class="col-sm-12">
        <div class="bgc-white p-20 bd">
            @include('master.menulogistik')
            <div class="mB-20">
                <a  href="#" data-toggle="collapse" data-target="#filter" class="btn btn-md btn-success mR-10 float-right text-uppercase fsz-sm fw-600">
                    <i class="ti-search"></i> Pencarian
                </a> 
                <a href="{{ route('master.item_products.index') }}" class="nav-link" >
                    <i class="ti-arrow-left"></i> Kembali
                </a>
             </div>
             <hr class="mB-30">


            <div class="collapse mB-20" id="filter" aria-expanded="false">
                <form class="form-horizontal" action="{{ route('master.item_products.search')}}" method='GET'>
                    {{ csrf_field() }}
                    <div class="bgc-white bd bdrs-3 p-20">
                        <h6>Form Pencarian </h6>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3">
                                <label>Kategori Produk</label>
                                {!! Form::select('item_id', $item, old('item_id'), ['class' => 'form-control select2 item']) !!}
                            </div>
                        
                            <div class="col-sm-3">
                                <label>Brand</label>
                                {!! Form::select('brand_id', $brand, old('brand_id'), ['class' => 'form-control select2 brand']) !!}
                            </div>
                            <div class="col-sm-3">
                                <button type="submit" class="btn btn-danger mt-4">Cari</button>
                            </div>
                        </div>
                    </div>
                   
                </form>
            </div> 

            <p>{!! $search !!}</p>

            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Part Number</th>
                            <th>Brand</th>
                            <th>Satuan</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Tgl Input</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if(count($data) > 0)
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $item->productCode }}</td>
                                <td>{{ $item->productName }}</td>
                                <td>{{ $item->productPartNumber }}</td>
                                <td>{{ $item->productBrand }}</td>
                                <td>
                                    @if($item->satuan == NULL)
                                        {{ $item->unit }}
                                    @else
                                        {{ $item->satuan}} 
                                    @endif
                                </td>
                                <td>
                                    <?php
                                        if($item->status==1){
                                            echo "<span class='badge badge-success'>Aktif</span>";
                                        }else{
                                            echo "<span class='badge badge-danger'>Non Aktif</span>";
                                        }
                                    ?>
                                </td>
                                <td>{{ $item->created_by }}</td>
                                <td>{{ date('d/m/Y',strtotime( $item->created_at)) }}</td>
                                <td>
                                <?php 
                                    $url_edit = "<a href='".route('master.item_products.edit', ['id' => Hashids::encode($item->id)])."' title='".trans('app.edit_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";  
                                    $url_view = "<a href='".route('master.item_products.show', ['id' => Hashids::encode($item->id)])."' title='Tampilkan' data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";  
                                    $url_delete = "<form class='delete' action='".route('master.item_products.delete', ['id' => $item->id])."' method='POST'>
                                        ".csrf_field()."
                                            <button class='btn btn-outline text-danger' title='".trans('app.delete_title')."' data-toggle='tooltip'><i class='ti-trash icon-lg'></i></button>
                                        </form>";
                                    echo '<div class="btn-group">'
                                            .$url_edit .$url_view .$url_delete.
                                            '</div>';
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
        </div>
    </div>
</div>
@endsection

@section('js')
    <script>
    $(document).ready(function() {


    });
</script>
@stop