@extends('layouts.app')

@section('content')

<div class="row gap-20 pos-r">
    <!-- Kolom pertama (col-4) dan responsif -->
    <div class="col-lg-4 col-12">
        <div class="layers bd bgc-white mb-3">
            <div class="p-20 w-100">
                <div class="layer w-100" style="overflow-x: auto; white-space: nowrap;">
                    <div>
                        <h6>
                            <strong>
                                PENGUMUMAN
                            </strong>
                        </h6>
                    </div>
                    <br>
                    <div>
                        <strong>
                            Welcome,
                        </strong>
                    </div>
                    <div>
                        Selamat datang {!! Auth::user()->name !!} di Shipping ERP System.
                    </div>
                </div>
            </div>
        </div>

        <div class="layers bd bgc-white mb-3">
            <div class="layer w-100 text-end" style="padding-left: 20px; padding-top:20px;">
                <h6><strong>JUMLAH REQUEST ITEM COMPANY</strong></h6>
            </div>
            <div class="layer w-100 p-20" style="display: flex; justify-content: center; align-items: center; flex-direction: column;">
                @foreach ($dataCompany as $data)
                    <div class="pt-2 pb-2 border border-info mt-2" style="box-sizing: border-box; width: 100%; display: flex; justify-content: space-between; align-items: center; background-color: rgba(128, 128, 128, 0.1); width:100%">
                        <span style='padding-left:10px;' class='c-grey-600 text-capitalize'><strong>{{strtoupper($data->company)}}</strong></span>
                        <span style='padding-right:10px;' class='c-grey-600 font-weight-bold'>{{ number_format($data->total, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Kolom kedua (col-8) dan responsif -->
    <div class="col-lg-8 col-12">
        <div class="layers bd bgc-white p-20 mb-3">
            <div class="layer w-100 mt-1">
                <h6><strong>DAFTAR REQUEST ITEM</strong></h6>
                <div class="table-responsive mt-4" style="overflow-y: hidden !important;">
                    <table id="dataTablesItem" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>NAMA PRODUK</th>
                                <th>NO DPM</th>
                                <th>KAPAL/DEPARTMENT</th>
                                <th>TGL PEMBUATAN DPM</th>
                                <th>STATUS</th>
                                <th class="text-center">#</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalMd" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMdTitle">TIMELINE ITEM DPM</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="modalError"></div>
                <div id="modalMdContent"></div>
            </div>
        </div>
    </div>
</div>

@section('js')
    <script>
    $(document).ready(function() {
        $('#dataTablesItem').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('logistic.monitoring.item.datatables') }}',
            "pageLength": 10,
            columns: [
                {data: 'product', name: 'master_item_products.name'},
                {data: 'no_dpm', name: 'purchases.doc_no'},
                {data: 'department', name: 'departments.name'},
                {data: 'created', name: 'purchases.created_at'},
                {data: 'status', name: 'status', searchable: true},
                {data: 'action', name: 'action', orderable: false, searchable: false},
                {data: 'part_number', name: 'master_item_products.part_number', visible:false },
                {data: 'brand', name: 'master_item_brands.name', visible:false },
            ],
            "order": [[ 3, "desc" ]]
        });

        $(document).on('click', '.modalMd', function (e) {
            e.preventDefault();
            var url = $(this).attr('value');
            $('#modalMdContent').html('');
            $('.modalError').html('');
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'html',
                success: function (response) {
                    $('#modalMdContent').html(response);
                    $('#modalMd').modal('show');
                },
                error: function (xhr, status, error) {
                    $('.modalError').html('<div class="alert alert-danger">Failed to load history item. Please try again later.</div>');
                }
            });
        });
    });
</script>
@stop
@endsection
