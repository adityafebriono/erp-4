<?php

namespace App\Http\Controllers\Logistic;

use App\Models\PurchaseRequest;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequestItem;
use App\Models\PurchaseRequisition;
use App\Models\Lpb;
use App\Models\Spb;
use App\Models\Bpb;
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

class MonitoringItemController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:dpm_monitoring_item');
    }
    /**
     * Display a listing of User.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $company   = DB::table('companies')->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        if(isAdministrator() || isAdmin() || isPurchasing() ){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->where('departments.status','=',1)
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('status','=',1)->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorLocation()){
            $location   = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('status','=',1)->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('status','=',1)->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }
        $type = array(
            "po" => "PO",
            "im" => "IM",
            "petty_cash" => "Petty Cash",
        );
        return view('logistic.monitoring.item.index',compact('location','department','type','company'));
    }

    public function datatables()
    {

        if(isAdministrator() || isAdmin()  || isPurchasing() ){
            $result = DB::table('purchase_items')
            ->select(
                'purchase_items.*',
                'purchases.doc_no AS no_dpm',
                'purchases.type',
                'master_item_products.part_number',
                'purchases.created_at AS created',
                'purchases.status AS statusDPM',
                'master_item_products.name AS product',
                'users.name AS approval',
                'departments.name AS department',
                'master_item_brands.name AS brand',
                'purchase_requisitions.status AS statusPr'
            )
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('purchase_requisitions','purchase_requisitions.id','=','purchase_items.pr_id')
            ->leftJoin('users', 'users.id', '=', 'purchase_items.position')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->where('purchases.status', '!=' ,0);

        }elseif(isAdministratorCompany()){
            $result = DB::table('purchase_items')
            ->select(
                'purchase_items.*',
                'purchases.doc_no AS no_dpm',
                'purchases.type',
                'master_item_products.part_number',
                'purchases.created_at AS created',
                'purchases.status AS statusDPM',
                'master_item_products.name AS product',
                'users.name AS approval',
                'departments.name AS department',
                'master_item_brands.name AS brand',
                'purchase_requisitions.status AS statusPr'
            )
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('purchase_requisitions','purchase_requisitions.id','=','purchase_items.pr_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->leftJoin('users', 'users.id', '=', 'purchase_items.position')
            ->where('departments.company_id', Auth::user()->company_id)
            ->where('purchases.status', '!=' ,0);

        } else{
            $result = DB::table('purchase_items')
            ->select(
                'purchase_items.*',
                'purchases.doc_no AS no_dpm',
                'purchases.type',
                'master_item_products.part_number',
                'purchases.created_at AS created',
                'purchases.status AS statusDPM',
                'master_item_products.name AS product',
                'departments.name AS department',
                'users.name AS approval',
                'master_item_brands.name AS brand',
                'purchase_requisitions.status AS statusPr'
            )
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('purchase_requisitions','purchase_requisitions.id','=','purchase_items.pr_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->leftJoin('users', 'users.id', '=', 'purchase_items.position')
            ->where('purchases.location_id', Auth::user()->location_id)
            ->where('purchases.status', '!=' ,0);
        }

        return  DataTables::of($result)
        ->addColumn('action', function ($result) {
            $url_view = "<a href='" . route('logistic.monitoring.dpm.detail', ['id' => Hashids::encode($result->purchase_id)]) . "'
                            title='" . trans('app.show_title') . "'
                            data-toggle='tooltip'
                            target='_blank'
                            class='btn btn-outline'>
                            <span class='ti-eye icon-lg'></span>
                        </a>";
            $url_view .= "<a value='" . route('logistic.monitoring.item.log', ['id' => $result->id]) . "' class='icon-lg modalMd'
                            style='padding-top: 5px;padding-left: 5px;'
                            title='Show Timeline ".$result->product."'
                            data-toggle='modal'
                            data-target='#modalMd'>
                            <span class='ti-signal text-primary'></span>
                        </a>";



            return '<div class="btn-group">' . $url_view . '</div>';
        })
        ->editColumn('created_at', function ($result) {
            return $result->created_at ? with(new Carbon($result->created_at))->format('d/m/Y H:i:s') : '';
        })
        ->addColumn('approval', function ($result) {
            return ( $result->status == 1 && $result->statusDPM == 1) ? $result->approval : '-';
        })
        ->filterColumn('approval', function($query, $keyword) {
            $keyword = strtolower($keyword);
            $query->where('purchase_items.status', 1)
                ->where('purchases.status', 1)
                ->whereRaw('LOWER(users.name) LIKE ?', ["%{$keyword}%"]);
        })
        ->addColumn('status', function ($result) {
            return getStatusItemByQty($result->type, $result->status, $result->statusDPM, $result->pr_status, $result->po_status, $result->statusPr, getTypePoByPurchaseItem($result->id)->type ?? null , getQtyAllPoItemByPurchaseItem($result->id), getQtyAllLpbItemByPurchaseItem($result->id), getQtyAllSpbItemByPurchaseItem($result->id), getQtyAllBpbItemByPurchaseItem($result->id), $result->qty, (($result->qty - getQtyItemPoByPrItemId($result->id) == $result->qty ? 0 : ($result->qty - getQtyItemPoByPrItemId($result->id)))) ?? 0 );
        })
        ->addColumn('product', function ($result) {
            return $result->product.'<br><small>'. ($result->part_number? 'PN : '.$result->part_number : 'PN : -') .' <br> '.($result->brand? 'Brand : '.$result->brand : 'Brand : -').' </small>';
        })
        ->rawColumns(['action', 'status','product'])
        ->make(true);

    }



    public function search(Request $request)
    {

        $data = $request->all();
        $search = "Cari Berdasarkan: ";

        if($request->input('company_id')){
            $search .= "<strong> Company: </strong> ".getDataByID('companies',$request->input('company_id'))->name;
            $company_id = $request->input('company_id');
        }else{
            $company_id = "";
        }

        if($request->input('location_id')){
            $search .= "<strong> Lokasi: </strong>".getDataByID('locations',$request->input('location_id'))->name;
            $location_id = $request->input('location_id');
        }else{
            $location_id = "";
        }

        if($request->input('department_id')){
            $search .= "<strong> Lokasi: </strong>".getDataByID('departments',$request->input('department_id'))->name;
            $department_id = $request->input('department_id');
        }else{
            $department_id = "";
        }


        if($request->input('type_dpm')){
            $search .= "<strong> Tipe DPM: </strong> ".strtoupper($request->input('type_dpm'));
            $type_dpm = $request->input('type_dpm');
        }else{
            $type_dpm = "";
        }
        if($request->input('start_date') || $request->input('end_date')){
            $search .= "<strong> Periode: </strong>".$request->input('start_date'). " - ". $request->input('end_date');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
        }else{
            $start_date = "";
            $end_date = "";
        }

        $query = DB::table('purchase_items')
        ->select(
            'purchase_items.*',
            'purchases.doc_no AS no_dpm',
            'purchases.type',
            'master_item_products.part_number',
            'purchases.created_at AS created',
            'purchases.status AS statusDPM',
            'master_item_products.name AS product',
            'departments.name AS department',
            'master_item_brands.name AS brand',
            'purchase_requisitions.status AS statusPr'
        )
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
        ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
        ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
        ->leftJoin('purchase_requisitions','purchase_requisitions.id','=','purchase_items.pr_id')
        ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
        ->leftJoin('locations','locations.id','=','purchases.location_id')
        ->when(!empty($data['company_id']), function ($query) use ($data) {
            return $query->where('locations.company_id',$data['company_id']);
        })
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('purchases.location_id',$data['location_id']);
        })
        ->when(!empty($data['department_id']), function ($query) use ($data) {
            return $query->where('purchases.department_id',$data['department_id']);
        })
        ->when(!empty($data['type_dpm']), function ($query) use ($data) {
            return $query->where('purchases.type',$data['type_dpm']);
        })
        ->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('purchases.created_at', [$start , $end]);
            }else{
                return $query->where('purchases.created_at', $data['start_date']);
            }
        })

        ->orderBy('purchases.created_at','DESC')
        ->paginate(25);

        $pr = $query->appends(array(
            'company_id'  => $company_id,
            'location_id' => $location_id,
            'department_id' => $department_id,
            'type_dpm' => $type_dpm,
            'start_date' => $start_date,
            'end_date' => $end_date,
        ));

        if(isAdministrator()){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->where('departments.status','=',1)
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('status','=',1)->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorLocation()){
            $location   = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('status','=',1)->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('status','=',1)->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }

        $type = array(
            "po" => "PO",
            "im" => "IM",
            "petty_cash" => "Petty Cash",
        );

        $company   = DB::table('companies')->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');

        return view('logistic.monitoring.item.search', compact('pr','location', 'search','type','type_dpm','company','department'));
    }


    public function export(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new MonitoringExport($request->get('location_id'), $request->get('department_id'), $request->get('start_date'), $request->get('end_date')), 'Report-Monitoring-DPM-'.$date.'.xlsx');
    }

    public function getLogItems($pid)
    {
        return view('logistic.monitoring.item.log',compact('pid'))->renderSections()['content'];
    }

}
