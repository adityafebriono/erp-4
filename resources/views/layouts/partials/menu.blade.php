@php
    use Illuminate\Support\Facades\Gate;
    $r = \Route::current()->getAction();
    $route = (isset($r['as'])) ? $r['as'] : '';
@endphp

<nav class="navbar navbar-expand-lg bg-white">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">

            @canany(['dpm',
                'dpm_monitoring',
                'dpm_monitoring_item',
                'approval_dpm',
                'lpb',
                'spb',
                'bpb',
                'asuransi',
                'master_brand',
                'master.product-action',
                'master_measure',
                'master_item',
                'master_expedition',
                'master_approval',
                'master_setting'
                ])
                <li class="dropdown nav-item">
                    <a class="dropdown-toggle nav-link {{ str_starts_with($route, ADMIN . '.logistic') ? 'active' : '' }}" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="title">Supply Chain</span>
                    </a>
                    <ul class="dropdown-menu multi-level">
                        @canany(['dpm'])
                            <li class="dropdown-submenu dropdown-item">
                                <a href="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">DPM </a>
                                <ul class="dropdown-menu">
                                    @if ( Gate::allows('dpm'))
                                        <li class="dropdown-item"><a href="{{ route('purchase_request.index') }}">DPM</a></li>
                                        <li class="dropdown-item"><a href="{{ route('purchase_revision.index') }}">Revisi DPM</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endcanany

                        @canany(['dpm_monitoring','dpm_monitoring_item','bpb'])
                            <li class="dropdown-submenu dropdown-item">
                                <a href="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Monitoring </a>
                                <ul class="dropdown-menu">
                                    @if ( Gate::allows('dpm_monitoring'))
                                        <li class="dropdown-item"><a href="{{ route('logistic.monitoring.dpm') }}">DPM</a></li>
                                    @endif
                                    @if ( Gate::allows('dpm_monitoring_item'))
                                        <li class="dropdown-item"><a href="{{ route('logistic.monitoring.item') }}">Item DPM</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endcanany

                        @canany([ 'lpb','spb','bpb'])
                            <li class="dropdown-submenu dropdown-item">
                                <a href="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Delivery</a>
                                <ul class="dropdown-menu">
                                    @if ( Gate::allows('lpb'))
                                        <li class="dropdown-item"><a href="{{ route('logistic.lpb.index') }}">Laporan Penerimaan Barang (LPB)</a></li>
                                    @endif
                                    @if ( Gate::allows('spb'))
                                        <li class="dropdown-item"><a href="{{ route('logistic.spb.index') }}">Surat Pengantar Barang (SPB)</a></li>
                                    @endif
                                    @if ( Gate::allows('bpb'))
                                        <li class="dropdown-item"><a href="{{ route('logistic.bpb.index') }}">Bukti Penerimaan Barang (BPB) Jakarta</a></li>
                                        <li class="dropdown-item"><a href="{{ route('logistic.bpb_franco.index') }}">Bukti Penerimaan Barang (BPB) Lokal</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endcanany
               

                        @if ( Gate::allows('asuransi'))
                            <li class="dropdown-submenu dropdown-item">
                                <a href="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Asuransi</a>
                                <ul class="dropdown-menu">
                                    <li class="dropdown-item"><a href="{{ route('logistic.insurance_cargo.index') }}">Cargo</a></li>
                                    <li class="dropdown-item"><a href="{{ route('logistic.insurance_unit.index') }}">Unit</a></li>
                                </ul>
                            </li>
                        @endif

                        @canany([
                            'master_brand',
                            'master.product-view',
                            'master_measure',
                            'master_item',
                            'master_expedition',
                            'master_approval',
                            'master_setting',
                            'master_project',
                        ])
                            <li class="dropdown-submenu dropdown-item">
                                <a href="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Master</a>
                                <ul class="dropdown-menu">
                                    @if ( Gate::allows('master_project'))
                                        <li class="dropdown-item"><a href="{{ route('master.project.index') }}">Project</a></li>
                                    @endif
                                    @if ( Gate::allows('master_item'))
                                        <li class="dropdown-item"><a href="{{ route('master.items.index') }}">Kategori Produk</a></li>
                                    @endif
                                    @if ( Gate::allows('master.product-view'))
                                        <li class="dropdown-item"><a href="{{ route('master.item_products.index') }}">Produk</a></li>
                                    @endif
                                    @if ( Gate::allows('master_brand'))
                                        <li class="dropdown-item"><a href="{{ route('master.brands.index') }}">Merk</a></li>
                                    @endif
                                    @if ( Gate::allows('master_measure'))
                                        <li class="dropdown-item"><a href="{{ route('master.measures.index') }}">Satuan</a></li>
                                    @endif
                                    @if ( Gate::allows('master_expedition'))
                                        <li class="dropdown-item"><a  href="{{ route('master.expeditions.index') }}">Ekspedisi</a></li>
                                    @endif
                                    @if ( Gate::allows('master_setting'))
                                        <li class="dropdown-item"><a  href="{{ route('master.setting.index') }}"> Setting </a></li>
                                    @endif
                                </ul>
                            </li>
                        @endcanany

                        @if ( Gate::allows('approval_dpm'))
                            <li class="dropdown-item">
                                <a  href="{{ route('approval.purchase.index') }}">Approval DPM</a>
                            </li>
                        @endif

                    </ul>
                </li>
            @endcanany

            @canany([
                'inventory',
                'inventory_monitoring',
                'mutation',
                'adjustment',
                'return',
                'writeoff',
                'stock_opname',
                'conversion',
                'transfer'
                ])        
                <li class="dropdown nav-item">
                    <a class="dropdown-toggle nav-link {{ str_starts_with($route, ADMIN . '.logistic') ? 'active' : '' }}" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="title">Inventory</span>
                    </a>
                    <ul class="dropdown-menu">
                        @if ( Gate::allows('inventory'))
                            <li class="dropdown-item"><a href="{{ route('logistic.inventory.index') }}">Inventory</a></li>
                        @endif
                        @if ( Gate::allows('inventory_monitoring'))
                            <li class="dropdown-item"><a href="{{ route('logistic.monitoring.inv') }}">Monitoring</a></li>
                        @endif
                        @if ( Gate::allows('mutation'))
                            <li class="dropdown-item"><a href="{{ route('logistic.inventory.mutation') }}">Mutasi Barang</a></li>
                        @endif
                        @if ( Gate::allows('conversion'))
                            <li class="dropdown-item"><a href="{{ route('logistic.conversion.index') }}">Konversi</a></li>
                        @endif
                        @if ( Gate::allows('adjustment'))
                            <li class="dropdown-item"><a href="{{ route('logistic.adjustment_stock.index') }}">Adjustment Stock</a></li>
                        @endif
                        @if ( Gate::allows('writeoff'))
                            <li class="dropdown-item"><a href="{{ route('logistic.write_off.index') }}">Write Off (WO)</a></li>
                        @endif
                        @if ( Gate::allows('return'))
                            <li class="dropdown-item"><a href="{{ route('logistic.return_out.index') }}">Return Out</a></li>
                            <li class="dropdown-item"><a href="{{ route('logistic.return_in.index') }}">Return In</a></li>
                        @endif
                        @if ( Gate::allows('ttb'))
                            <li class="dropdown-item"><a href="{{ route('logistic.ttb.index') }}">Tanda Terima Barang (TTB)</a></li>
                        @endif
                        @if ( Gate::allows('stock_opname'))
                            <li class="dropdown-item"><a href="{{ route('logistic.stock_opname') }}">Stock Opname</a></li>
                        @endif
                        @if ( Gate::allows('transfer'))
                            <li class="dropdown-item"><a href="{{ route('logistic.transfer_out.index') }}">Warehouse Transfer Out</a></li>
                            <li class="dropdown-item"><a href="{{ route('logistic.transfer_in.index') }}">Warehouse Transfer In</a></li>
                        @endif
                    </ul>
                </li>
            @endcanany
            
            @canany([
                'approval_po',
                'supplier',
                'purchase_setting',
                'purchase_requisition',
                'purchase_order',
                ])

                <li class="dropdown nav-item">
                    <a class="dropdown-toggle nav-link {{ str_starts_with($route, ADMIN . '.users') ? 'active' : '' }}" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="title">Purchase</span>
                    </a>
                    <ul class="dropdown-menu multi-level">
                        @if ( Gate::allows('purchase_requisition'))
                            <li class="dropdown-item"><a href="{{ route('purchasing.pr') }}">Purchase Requisition (PR)</a></li>
                        @endif
                        @if ( Gate::allows('purchase_order'))
                            <li class="dropdown-item"><a href="{{ route('purchasing.po.index') }}">Purchase Order (PO)</a></li>
                        @endif
                        @if ( Gate::allows('monitoring_pr'))
                            <li class="dropdown-item"><a href="{{ route('purchasing.monitoring_pr') }}">Monitoring Item PR</a></li>
                        @endif
                        @if ( Gate::allows('approval_po'))
                            <li class="dropdown-item"><a href="{{ route('approval.po.index') }}">Approval</a></li>
                        @endif
                        @if ( Gate::allows('supplier'))
                            <li class="dropdown-item"><a href="{{ route('purchasing.suppliers.index') }}">Supplier</a></li>
                        @endif
                        @if ( Gate::allows('purchase_setting'))
                            <li class="dropdown-item"><a href="{{ route('purchasing.payment_terms.index') }}">Master</a></li>
                        @endif
                        <li class="dropdown-item"><a href="{{ route('purchasing.itemslatestprice.index') }}">Daftar Harga Terakhir</a></li>
                    </ul>
                </li>
            @endcanany

            @canany([
                'asset-list',
                'asset_category-list',
                ])
                <li class="dropdown nav-item">
                    <a class="dropdown-toggle nav-link {{ str_starts_with($route, ADMIN . '.users') ? 'active' : '' }}" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="title">Accounting</span>
                    </a>
                    <ul class="dropdown-menu multi-level">
                        @canany(['asset-list',
                        'asset_category-list',])
                            <li class="dropdown-submenu dropdown-item">
                                <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Asset Management</a>
                                <ul class="dropdown-menu">
                                    <li class="dropdown-item"><a href="{{ route('accounting.asset.index') }}">Aset</a></li>
                                    <li class="dropdown-item"><a href="{{ route('accounting.asset_category.index') }}">Category</a></li>
                                </ul>
                            </li>
                        @endcanany
                    </ul>
                </li>
            @endcanany

            @canany([
                'users_management',
                'setting_company',
                ])
                <li class="dropdown nav-item">
                    <a class="dropdown-toggle nav-link {{ str_starts_with($route, ADMIN . '.users') ? 'active' : '' }}" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="title">Setting</span>
                    </a>
                    <ul class="dropdown-menu multi-level">
                        @if ( Gate::allows('setting_company'))
                            <li class="dropdown-item"> <a href="{{ route('company.index') }}">Company</a> </li>
                        @endif
                        <?php if ( Gate::allows('users_management')) { ?>
                            <li class="dropdown-item"> <a href="{{ route(ADMIN . '.users.index') }}">Users Management</a></li>
                            <li class="dropdown-item"> <a href="{{ route(ADMIN . '.roles.index') }}">Role Based</a></li>
                            <li class="dropdown-item"> <a href="{{ route(ADMIN . '.permissions.index') }}">Permissions</a></li>
                        <?php } ?>
                    </ul>
                </li>
            @endcanany

        </ul>
    </div>
</nav>

