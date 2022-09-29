@extends('admin.default')

@section('page-header')
    Purchase Requisition
@endsection

@section('breadcrumbs')
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route(ADMIN . '.dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('purchasing.pr') }}">Purchase Requisition</a></li>
        <li class="breadcrumb-item active" aria-current="page">Search</li>
    </ol>
@endsection

@section('content')

    <div class="bgc-white bd bdrs-3 p-20 mB-20">
        <div class="row">
            <div class="col-sm-6 ">
                <a href="{{ route('purchasing.pr') }}" class="btn btn-outline btn-lg">
                    <i class="ti-arrow-left"></i> Kembali
                </a>
                <a href="#" class="btn btn-info ml-2" data-toggle="collapse" data-target="#filter">
                    <i class="ti-search"></i> Pencarian
                </a>

            </div>
            <div class="col-sm-6">
                <form class="form-horizontal" target="_blank" action="{{ route('purchasing.pr.print.merge')}}" method='POST'>
                    {{ csrf_field() }}
                    <input type="hidden" name="pr_id">
                    <button type="submit" class="btn  btn-outline border float-right  border ml-2" id="btnPrint"> <i class="ti-printer icon-lg"></i> PRINT</button>
                </form>
                <a href="#" data-toggle="collapse" data-target="#export"  class="btn  btn-outline border ml-2 float-right">
                    <i class="fa fa-file-excel-o text-success icon-lg"></i> Export Data
                </a>


            </div>
        </div>

        <div class="collapse mB-20" id="filter" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('purchasing.pr.search')}}" method='GET'>
                {{ csrf_field() }}
                <div class="bd p-20">

                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label>Nomor PR</label>
                            <input type="text" name="pr_no" class="form-control">
                        </div>
                        <div class="col-sm-3">
                            <label>Kategori</label>
                            {!! Form::select('category_id', $category, old('category_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Lokasi</label>
                            {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Periode</label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-right">
                                <button type="submit" class="btn btn-danger">CARI</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="collapse mB-20" id="export" aria-expanded="false">
            <form class="form-horizontal" action="{{ route('purchasing.pr.export')}}" method='POST'>
                {{ csrf_field() }}
                <div class="bd p-20">

                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label>Kategori</label>
                            {!! Form::select('category_id', $category, old('category_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Lokasi</label>
                            {!! Form::select('location_id', $location, old('location_id'), ['class' => 'form-control select2']) !!}
                        </div>
                        <div class="col-sm-3">
                            <label>Periode</label>
                            <div class="input-group w-100">
                                <input type="text" name="start_date" class="form-control datepicker m-r-n-1" placeholder="mm/dd/yyyy">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">ke</div>
                                </div>
                                <input type="text" name="end_date"  class="form-control datepicker" placeholder="mm/dd/yyyy">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-right">
                                <button type="submit" class="btn btn-danger">EXPORT</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive mT-30">
            <p>{!! $search !!}</p>
            <table id="dataTables" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th style="width:50px" class="text-center">
                            <input class="magic-checkbox" name="checkedAll" id="checkedAll" type="checkbox"> <label for="checkedAll"></label>
                        </th>
                        <th>No. PR</th>
                        <th>No. DPM</th>
                        <th>Kapal/Departemen</th>
                        <th>Kategori</th>
                        <th>Purchaser</th>
                        <th>Status</th>
                        <th>Tgl Buat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @if(count($pr) > 0)
                    @foreach ($pr as $item)
                        <tr >
                            <td  class="text-center">
                                <input type='checkbox' name='pr_id[]' class='pr_id checkSingle magic-checkbox'  value='{{ $item->id }}' id="checkbox_{{ $item->id }}"><label for="checkbox_{{ $item->id }}"></label>
                            </td>
                            <td>{{ $item->doc_no }}</td>
                            <td>{{ $item->dpm_no }}</td>
                            <td>{{ $item->department }}</td>
                            <td>{{ $item->category }}</td>
                            <td>{{ $item->purchaser }}</td>
                            <td>{!! getStatusPR($item->status) !!}</td>
                            <td>{{ Carbon\Carbon::parse($item->created_at)->formatLocalized('%d %B %Y') }}</td>
                            <td>
                                <?php
                                    if($item->status != 5 && $item->status != 4 && (getPRWithLPBisPublish($item->doc_no)->lpb_status == NULL || getPRWithLPBisPublish($item->doc_no)->lpb_status != 1)){
                                        echo "<div class='btn-group'>
                                            <a href='".route('purchasing.pr.show', Hashids::encode($item->id))."' title='Detail PR' data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>
                                            <a href='".route('purchasing.po.create', ['id' => Hashids::encode($item->id)])."' title='Pembuatan PO' data-toggle='tooltip' class='btn btn-outline'><span class='ti-file icon-lg'></span> </a>
                                            <a data-id='$item->id' data-toggle='modal' data-target='#modalBlock' title='Tutup PR' class='btn btn-outline'><span class='ti-power-off text-danger icon-lg'></span> </a>
                                        </div>";
                                    }else{
                                        echo "<div class='btn-group'>
                                            <a href='".route('purchasing.pr.show', Hashids::encode($item->id))."' title='Detail PR' data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>
                                        </div>";
                                    }
                                ?>
                            </td>
                        </tr>
                    @endforeach
                    @else
                        <tr>
                            <td colspan="8" class="text-center">Data tidak ditemukan</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            {{ $pr->links() }}
        </div>
    </div>

    <div class="modal fade" tabindex="-1" role="dialog" id="modalBlock">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="blockForm" action="" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Alasan Penutupan PR</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <textarea name="reason" class="form-control" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="pr_id" id="pr_id">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection


@section('js')
    <script>
    $(document).ready(function() {

        $(document).on("click", "#btnPrint", function(e) {
            var arr_id = [];
            $('.pr_id:checkbox:checked').each(function() {
                var value = $(this).val();
                arr_id.push(value);
            });
            var id = arr_id;
            $('input[name="pr_id"]').val(id);
        });

        $(document).on('click', "form.close button", function(e) {
            var _this = $(this);
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi', // Opération Dangereuse
                text: 'Apakah anda yakin untuk menutup PR ini?', // Êtes-vous sûr de continuer ?
                type: 'error',
                showCancelButton: true,
                confirmButtonColor: 'null',
                cancelButtonColor: 'null',
                confirmButtonClass: 'btn btn-danger',
                cancelButtonClass: 'btn btn-primary',
                confirmButtonText: 'Ya, tutup!', // Oui, sûr
                cancelButtonText: 'Batal', // Annuler
            }).then(res => {
                if (res.value) {
                    _this.closest("form").submit();
                }
            });
        });

        $('#modalBlock').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            $('#blockForm').attr("action", "{{ route('purchasing.pr.close') }}");
            $('#pr_id').attr("value",id);
        });


        $("#checkedAll").change(function(){
            if(this.checked){
                $(".checkSingle").each(function(){
                    this.checked=true;
                })
            }else{
                $(".checkSingle").each(function(){
                    this.checked=false;
                })
            }
        });

        $(".checkSingle").click(function () {
            if ($(this).is(":checked")){
            var isAllChecked = 0;
            $(".checkSingle").each(function(){
                if(!this.checked)
                isAllChecked = 1;
            })
            if(isAllChecked == 0){
                $("#checkedAll").prop("checked", true);
            }
            }else {
                $("#checkedAll").prop("checked", false);
            }
        });

    });
</script>
@stop
