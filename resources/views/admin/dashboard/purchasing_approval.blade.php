@extends('admin.default')

@section('content')

    <div class="row gap-20 masonry pos-r">
        <div class="masonry-sizer col-md-6"></div>
        <div class="masonry-item  w-100">
            <div class="row gap-20">
                <!-- #Toatl Visits ==================== -->
                <div class='col-md-3'>
                    <div class="layers bd bgc-white p-20">
                            <div class="layer w-100 mB-10">
                                <h6 class="mb-0">Purchase Requisition</h6>
                                <small>Total yang telah terbit</small>
                            </div>
                            <div class="layer w-100">
                                <div class="peers ai-sb fxw-nw">
                                    <div class="peer peer-greed">
                                        <i class="ti-file fa-2x"></i>
                                    </div>
                                    <div class="peer">
                                        <a href="{{ route('purchasing.pr') }}">
                                            <span class="d-ib lh-0 va-m fw-600 bdrs-10em pX-15 pY-15 bgc-green-50 c-green-500">{{ $countPR }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>

                <!-- #Total Page Views ==================== -->
                <div class='col-md-3'>
                    <div class="layers bd bgc-white p-20">
                        <div class="layer w-100 mB-10">
                            <h6 class="mb-0">Purchase Order</h6>
                            <small>Total yang telah terbit</small>
                        </div>
                        <div class="layer w-100">
                            <div class="peers ai-sb fxw-nw">
                                <div class="peer peer-greed">
                                    <i class="ti-shopping-cart fa-2x"></i>
                                </div>
                                <div class="peer">
                                    <a href="{{ route('purchasing.po.index') }}"> 
                                        <span class="d-ib lh-0 va-m fw-600 bdrs-10em pX-15 pY-15 bgc-red-50 c-red-500">{{ $countPO }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- #Unique Visitors ==================== -->
                <div class='col-md-3'>
                        <div class="layers bd bgc-white p-20">
                            <div class="layer w-100 mB-10">
                                <h6 class="mb-0">Supplier</h6>
                                <small>Total supplier Aktif</small>
                            </div>
                            <div class="layer w-100">
                                <div class="peers ai-sb fxw-nw">
                                    <div class="peer peer-greed">
                                        <i class="ti-truck fa-2x"></i>
                                    </div>
                                    <div class="peer">
                                        <a href="{{ route('purchasing.suppliers.index') }}">
                                            <span class="d-ib lh-0 va-m fw-600 bdrs-10em pX-15 pY-15 bgc-purple-50 c-purple-500">{{ $countSupplier }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>

                <!-- #Bounce Rate ==================== -->
                <div class='col-md-3'>
                    <div class="layers bd bgc-white p-20">
                        <div class="layer w-100 mB-10">
                            <h6 class="mb-0">Approval PO</h6>
                            <small>Total PO yang harus anda Approve</small>
                        </div>
                        <div class="layer w-100">
                            <div class="peers ai-sb fxw-nw">
                                <div class="peer peer-greed">
                                    <i class="ti-thumb-up fa-2x"></i>
                                </div>
                                <div class="peer">
                                    <a href="{{ route('approval.po.index') }}">
                                        <span class="d-ib lh-0 va-m fw-600 bdrs-10em pX-15 pY-15 bgc-blue-50 c-blue-500">{{ $countApproval }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="masonry-item col-12">
            <!-- #Site Visits ==================== -->
            <div class="bd bgc-white">
                <div class="peers fxw-nw@lg+ ai-s row">
                    <div class="peer peer-greed w-70p@lg+ w-100@lg- p-20 col-sm-8">
                        <div class="layers">
                            <div class="layer w-100 mB-10">
                                <div class="text-right">
                                    <a href="{{ route('approval.po.index') }}"> 
                                        <span class="d-ib lh-0 va-m fw-600 bdrs-10em pX-15 pY-15 bgc-red-50 c-red-500">Tampilkan Semua</span>
                                    </a>
                                </div>
                                <h6 class="lh-1">Purchase Order Pending Approval</h6>
                            </div>
                            <div class="layer w-100">
                                <div id="container" style="width: 100%;">
                                    <table class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>NO. PO</th>
                                                <th>AMOUNT</th>
                                                <th>SUPPLIER</th>
                                                <th>PURCHASER</th>
                                                <th>AKSI</th>
                                            </tr>
                                        </thead>
                                        @if (count($po) > 0)
                                            @foreach ($po as $val)
                                                <tr>
                                                    <td>
                                                        <?php
                                                        echo "<a href='".route('purchasing.po.show', ['id' => Hashids::encode($val->id)])."'>". $val->doc_no." </a>";
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                             echo "<span class='currency' data-content='".getCurrencySymbol($val->currency)."'>".number_format($val->payment_amount,2,".",',')."</span>";
                                                        ?>
                                                    </td>
                                                    <td>{{ $val->supplier }}</td>
                                                    <td>{{ $val->created }}</td>
                                                    <td>
                                                        <?php
                                                            echo "<div class='btn-group'>
                                                            <a href='".route('approval.po.set', ['id' => Hashids::encode($val->id)])."' title='Approval PO' data-toggle='tooltip' class='btn btn-outline'><span class='ti-thumb-up icon-lg'></span> </a>
                                                            </div>";
                                                        ?>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="peer bdL p-20 w-30p@lg+ w-100p@lg- col-sm-4">
                        <div class="layers">
                            <div class="layer w-100">
                                <h6 class="lh-1 mt-3">Jumlah Seluruh PO per Company</h6>
                                <div class="layers mt-4">
                                    @foreach ($loc as $key => $val)
                                        <div class="layer w-100 mB-20 border-bottom pb-3 row justify-content-between">
                                            <div class="layer w-100">
                                                <strong>{{ $key }}</strong>
                                            </div>
                                            <?php 
                                                foreach($val as $values)
                                                {
                                                    echo '<div class="col-sm-5 pt-2 pb-2 border border-info mt-2">';
                                                        echo "<span class='c-grey-600 text-capitalize'>".ucwords(strtolower($values->name)). "</span>";
                                                        echo "<span class='pull-right c-grey-600 font-weight-bold'>".$values->num."</span>";
                                                    echo "</div>";
                                                }
                                            ?>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    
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