<?php

namespace App\Http\Controllers\Logistic;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Traits\UploadTrait;
use Vinkla\Hashids\Facades\Hashids;
use App\Models\Notification;
use App\Exports\MonitoringExport;
use Auth;
use Storage;
use Rap2hpoutre\FastExcel\FastExcel;
use Maatwebsite\Excel\Facades\Excel;
use OpenSpout\Common\Entity\Style\Style;
use PhpOffice\PhpSpreadsheet\Worksheet\ColumnDimension;


class MonitoringItemTtbController extends Controller
{

    public function index()
    {
        return view('logistic.monitoring.item_ttb.index');
    }

    public function datatables(Request $request)
    {
        $result = DB::table('inventory_ttb_items')
            ->select(
                    'inventory_ttbs.id AS TTBID',
                    'inventory_ttbs.doc_no', 
                    'inventory_ttbs.created_by',
                    'inventory_ttbs.created_at',
                    'inventory_ttbs.operator as operator',
                    'inventory_ttbs.received as penerima',
                    'inventory_ttb_items.qty as quantity',
                    'master_item_products.name AS product',
                    'master_item_products.part_number AS part_number',
                    'master_item_products.code AS code',
                    'master_item_products.id as product_id',
                    'master_item_brands.name AS brand',
                    'companies.name AS company',
                    'users.name as creator_name',
                    'measures.name AS satuan',
                    'departments.name as department',
                    'projects.name as project'
            )
            ->leftJoin('inventory_ttbs', 'inventory_ttbs.id', '=', 'inventory_ttb_items.inventory_ttb_id')
            ->leftJoin('inventories', 'inventories.id', '=', 'inventory_ttb_items.inventory_id')
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'inventories.product_id')
            ->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
            ->leftJoin('measures', 'measures.id', '=', 'master_item_products.measure_id')
            ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
            ->leftJoin('locations', 'locations.id', '=', 'inventory_ttbs.location_id')
            ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
            ->leftJoin('departments', 'departments.id', '=', 'inventory_ttbs.department_id')
            ->leftJoin('projects', 'projects.id', '=', 'inventory_ttbs.project_id')
            ->orderBy('inventory_ttbs.created_at', 'DESC');

            return datatables()->of($result)

            ->addColumn('product', function ($result) {
            return '[' . $result->code . '] ' . $result->product . '<br><small>' . 
                ($result->part_number ? ('PN: ' . $result->part_number) : 'PN: -') . '<br>' .
                ($result->brand ? ('Brand: ' . $result->brand) : 'Brand: -') . '</small>';
            })

            ->addColumn('action', function ($result) {
                $hash_id = \Vinkla\Hashids\Facades\Hashids::encode($result->TTBID);
                $url_show = url('/logistic/ttb/' . $hash_id);

                return '<div style="text-align:center">
                            <a href="' . $url_show . '" target="_blank">
                                <span class="ti-eye icon-lg"></span>
                            </a>
                        </div>';
            })

            ->rawColumns(['action', 'product'])
            ->make(true);
    }

}
