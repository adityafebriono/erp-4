@extends('admin.default')

@section('page-header')
    Tanda Terima Barang (TTB)
@stop

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
        <li class="breadcrumb-item"><a href="{{ route('logistic.ttb.index') }}">Tanda Terima Barang (TTB)</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
@endsection


@section('content')
<div class="row mB-40">

	<div class="col-sm-12">
        <div class="bgc-white p-30 bd">
            <div class="float-right">
                    <a class="btn btn-outline float-right" href="#" title="Print Data" onclick='printExternal("/logistic/ttb_print/{{ Hashids::encode($ttb->id) }}")'><i class="ti-printer icon-lg"></i></a>
            </div>
            <h6><a class="float-left" href="{{ route('logistic.ttb.index') }}"><i class="ti-arrow-left mR-10"></i></a> Kembali</h6>
            <hr class="mB-30">

            <h6 class="text-center font-weight-bold mB-40" style="text-decoration:underline">{{ $ttb->doc_no }}</h6>

            <div class="row">
                <div class="col-sm-6">
                    <div class="row">
                        <label class="col-sm-3">Operator</label>
                        <div class="col-sm-8">
                            : {{ $ttb->operator }}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3">Penerima</label>
                        <div class="col-sm-8">
                            : {{ $ttb->received }}
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="row">
                        <label class="col-sm-3">Kapal</label>
                        <div class="col-sm-8">
                            : {{ $ttb->department }}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3">Cost Center</label>
                        <div class="col-sm-8">
                            : {{ $ttb->coa }} - {{ $ttb->cost_center }}
                        </div>
                    </div>
                </div>
            </div>

            <h6 class=" mt-5">Daftar Item </h6>
            <hr>

            <table class="table table-bordered mt-2">
                <thead>
                    <th class="text-uppercase" style="width:80px">No. Rak</th>
                    <th class="text-uppercase" >Item</th>
                    <th class="text-uppercase text-center" style="width:100px" colspan="2">QTY</th>
                    <th class="text-uppercase" style="width:250px !important">Catatan</th>
                </thead>
                <tbody class="item_form" id="itemDPM">
                    @php
                        $no = 1;
                    @endphp
                    @foreach($ttb_items as $item) 
                        <tr class="product_1">
                            <td>{{ $no }}</td>
                            <td>
                                {{ $item->productCode }} -  {{ $item->productName }} <br>
								{!! $item->productPartNumber != NULL ? '<small> PN: '.$item->productPartNumber.'</small>' : '' !!}
                            </td>
                            <td class="text-right"style="border-right:0 !important">{{ $item->qty }}</td>
                            <td class="text-left" style="border-left:0 !important">{{ $item->unit }}</td>
                            <td>{{ $item->description }}</td>
                        </tr>
                        @php
                            $no++;
                        @endphp
                    @endforeach
                </tbody>
            </table>

            @if ($ttb->status == '0'  )

                <div class="mt-4 btn-group">

                    <a href="{{ route('logistic.ttb.edit',['id' => Hashids::encode($ttb->id)]) }}" class="btn btn-info mr-1 text-uppercase fsz-sm fw-600">Edit Draft</a>

                    <form class='delete' action="{{ route('logistic.ttb.delete', ['id' => $ttb->id]) }}" method='POST'>
                        {{ csrf_field() }}
                        <button class='btn btn-danger mr-1 text-uppercase fsz-sm fw-600' title='Hapus'>Hapus Draft</button>
                    </form>

                    {!! Form::model($ttb, [
                                'action' => ['Logistic\TtbController@publish', $ttb->id],
                                'method' => 'post', 
                            ])
                        !!}
                        <input type="hidden" name="location_id" value="{{ $ttb->location_id }}">

                        @foreach($ttb_items as $item) 
                            <input type="hidden" value="{{ $item->id }}" name="ttb_itemID[]">
                            <input type="hidden" value="{{ $item->inventory_id }}" name="inv_id[]">
                            <input type="hidden" value="{{ $item->stock_min }}" name="stock_min[]">
                            <input type="hidden" value="{{ $item->stock_max }}" name="stock_max[]">
                            <input name="qty_stock[]" type="hidden" value="{{$item->stock_onhand + $item->qty}}">
                            <input type="hidden" name="qty_ttb[]" class="form-control text-right" value="{{$item->qty}}" >
                        </tr>
                    @endforeach
                        <input type="hidden" value="1" name="status">
                        <input class="btn btn-success text-uppercase fsz-sm fw-600"  type="submit" name="publish" id="btn-submit" value="Publish">
                    {!! Form::close() !!}
                </div>

            @endif
		</div>  
	</div>
</div>
	
@stop

@section('js')
	<script  type='text/javascript'>
	    function printExternal(url) {
			var printWindow = window.open(url, 'Print', 'left=200, top=200, width=950, height=800, toolbar=0, resizable=0');
			printWindow.addEventListener('load', function() {
				printWindow.print();
			}, true);
		}
	</script>
@stop