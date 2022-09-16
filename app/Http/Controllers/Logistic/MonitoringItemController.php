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
use Box\Spout\Writer\Style\StyleBuilder;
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
      
        if(isAdministrator() || isAdmin() || isPurchasing() ){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorLocation()){
            $location   = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }

        return view('logistic.monitoring.item.index',compact('location','department'));
    }

    public function datatables()
    {
       
        if(isAdministrator() || isAdmin()  || isPurchasing() ){
            $result = DB::table('purchase_items')
            ->select(
                'purchase_items.*',
                'purchases.doc_no AS no_dpm',
                'purchases.created_at AS created',
                'purchases.status',
                'master_item_products.name AS product',
                'departments.name AS department'
            )
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->where('purchases.status', '!=' ,0);

        }elseif(isAdministratorCompany()){
            $result = DB::table('purchase_items')
            ->select(
                'purchase_items.*',
                'purchases.doc_no AS no_dpm',
                'purchases.created_at AS created',
                'purchases.status',
                'master_item_products.name AS product',
                'departments.name AS department'
            )
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->where('departments.company_id', Auth::user()->company_id)
            ->where('purchases.status', '!=' ,0);

        } elseif(isAdministratorLocation()){
            $result = DB::table('purchase_items')
            ->select(
                'purchase_items.*',
                'purchases.doc_no AS no_dpm',
                'purchases.created_at AS created',
                'purchases.status',
                'master_item_products.name AS product',
                'departments.name AS department'
            )
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->where('purchases.location_id', Auth::user()->location_id)
            ->where('purchases.status', '!=' ,0);

        } else{
            $result = DB::table('purchase_items')
            ->select(
                'purchase_items.*',
                'purchases.doc_no AS no_dpm',
                'purchases.created_at AS created',
                'purchases.status',
                'master_item_products.name AS product',
                'departments.name AS department'
            )
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->where('purchases.location_id', Auth::user()->location_id)
            ->where('purchases.status', '!=' ,0);
        }

       return  DataTables::of($result)
        ->addColumn('action', function ($result) {
            $url_view = "<a href='".route('logistic.monitoring.item.detail', ['id' => Hashids::encode($result->purchase_id)])."' title='".trans('app.show_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";
            return '<div class="btn-group">'.$url_view.'</div>';

        })
        ->editColumn('created_at', function ($result) {
            return $result->created_at ? with(new Carbon($result->created_at))->format('d/m/Y H:i:s') : '';
        })
        ->addColumn('status', function ($result) {
            return getStatusItemDPM($result->status, $result->pr_status, $result->po_status, $result->qty_parsial);
        })
        ->rawColumns(['action', 'status'])
        ->make(true);

    }


    public function detail($id)
    {
       
        $id = Hashids::decode($id);
        $dpm        = PurchaseRequest::getByID($id['0']);
        $dpm_items  = PurchaseRequest::getProductItem($id['0']);

        $pr         = PurchaseRequisition::getByDPM($id['0']);
        $po         = PurchaseOrder::getByDPM($id['0']);

        $lpb        = Lpb::getByDPM($id['0']);

        $lpb_id = [];
        $spb = [];
        foreach($lpb as $val){
            $lpb_id []= $val->id;
        }

        $spb    = Spb::getByLPBItem($lpb_id);

        $spb_data = [];
        $spb_item_id = [];
        foreach($spb as $val){
            $spb_item_id[] = $val->spb_item_id;
            $spb_data[$val->spb_id]['doc_no']  = $val->doc_no;
            $spb_data[$val->spb_id]['spb_id']  = $val->spb_id;
            $spb_data[$val->spb_id]['lpb_id']  = $val->lpb_id;
            $spb_data[$val->spb_id]['created'] = $val->created;
            $spb_data[$val->spb_id]['created_at'] = $val->created_at;
            $spb_data[$val->spb_id]['type']    = $val->type;
            $spb_data[$val->spb_id]['companyCode'] = $val->companyCode;
            $spb_data[$val->spb_id]['locationCode'] = $val->locationCode;
        }

        $bpb    = Bpb::getByLPBItem($spb_item_id);


        $bpb_data = [];
        $spb_kolis_id = [];
        foreach($bpb as $val){
            $spb_kolis_id[] = $val->spb_item_id;
            $bpb_data[$val->bpb_id]['doc_no']  = $val->doc_no;
            $bpb_data[$val->bpb_id]['bpb_id']  = $val->bpb_id;
            //$bpb_data[$val->bpb_id]['spb_item_id'] = $val->spb_item_id;
            $bpb_data[$val->bpb_id]['spb_item_id'] = $spb_kolis_id;
            $bpb_data[$val->bpb_id]['spb_no']  = $val->spb_no;
            $bpb_data[$val->bpb_id]['created'] = $val->created;
            $bpb_data[$val->bpb_id]['created_at'] = $val->created_at;
            $bpb_data[$val->bpb_id]['received_by']    = $val->received_by;
            $bpb_data[$val->bpb_id]['companyCode'] = $val->companyCode;
            $bpb_data[$val->bpb_id]['locationCode'] = $val->locationCode;
        }

        return view('logistic.monitoring.item.show', compact('dpm','dpm_items','pr','po','lpb','spb_data','bpb_data'));

    }


    public function search(Request $request)
    {
       
        $data = $request->all();
        $search = "Cari Berdasarkan: ";
        if($request->input('product_name')){
            $search .= "<strong> Nama Product: </strong> ".$request->input('product_name');
            $product_name = $request->input('product_name');
        }else{
            $product_name = "";
        }


        if($request->input('dpm_no')){
            $search .= "<strong> No. DPM: </strong> ".$request->input('dpm_no');
            $dpm_no = $request->input('dpm_no');
        }else{
            $dpm_no = "";
        }

        if($request->input('location_id')){
            $search .= "<strong> Lokasi: </strong>".getDataByID('locations',$request->input('location_id'))->name;
            $location_id = $request->input('location_id');
        }else{
            $location_id = "";
        }
        if($request->input('start_date') || $request->input('end_date')){
            $search .= "<strong> Periode: </strong>".$request->input('start_date'). " - ". $request->input('end_date');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
        }else{
            $start_date = "";
            $end_date = "";
        }

        $query = DB::table('purchases')
        ->select('purchases.*','departments.name AS department')
        ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
        ->when(!empty($data['product_name']), function ($query) use ($data) {
            return $query->leftJoin('purchase_items', 'purchase_items.purchase_id', '=', 'purchases.id')
                ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
                ->where('master_item_products.name','like', '%' . $data['product_name'] . '%');
        })
        ->when(!empty($data['doc_no']), function ($query) use ($data) {
            return $query->where('purchases.doc_no',$data['doc_no']);
        })->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('purchases.location_id',$data['location_id']);
        })->when(!empty($data['start_date']), function ($query) use ($data) {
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
            'product_name' => $product_name,
            'dpm_no' => $dpm_no,
            'location_id' => $location_id,
            'start_date' => $start_date,
            'end_date' => $end_date,
        ));

        if(isAdministrator()){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorLocation()){
            $location   = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }

        return view('logistic.monitoring.item.search', compact('pr','location', 'search'));
    }


    public function export(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new MonitoringExport($request->get('location_id'), $request->get('department_id'), $request->get('start_date'), $request->get('end_date')), 'Report-Monitoring-DPM-'.$date.'.xlsx');
    }

}
