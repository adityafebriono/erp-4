<?php

namespace App\Http\Controllers\Logistic;

use App\Models\PurchaseRequest;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequestItem;
use App\Models\PurchaseRequestHistory;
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

class MonitoringController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:dpm_monitoring', ['only' => ['index','export']]);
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
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorLocation()){
            $location   = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }

        $type = array(
            "im" => "IM",
            "petty_cash" => "Petty Cash",
            "po" => "PO",
        );

        return view('logistic.monitoring.dpm.index',compact('location','department','type'));
    }

    public function datatables()
    {
       
        if(isAdministrator() || isAdmin() ){
            $result = DB::table('purchases')
            ->select('purchases.*','departments.name AS department','projects.name AS project')
            ->leftJoin('projects', 'projects.id', '=', 'purchases.project_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->where('purchases.status', '!=' ,0);
        }elseif(isAdministratorCompany()){
            $result = DB::table('purchases')
            ->select('purchases.*','departments.name AS department','projects.name AS project')
            ->leftJoin('projects', 'projects.id', '=', 'purchases.project_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
            ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
            ->where('companies.id', Auth::user()->company_id)
            ->where('purchases.status', '!=' ,0);
        } else{
            $result = DB::table('purchases')
            ->select('purchases.*','departments.name AS department','projects.name AS project')
            ->leftJoin('projects', 'projects.id', '=', 'purchases.project_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->where('purchases.location_id', Auth::user()->location_id)
            ->where('purchases.status', '!=' ,0);
        }

       return  DataTables::of($result)
        ->addColumn('action', function ($result) {
            $url_view = "<a href='".route('logistic.monitoring.dpm.detail', ['id' => Hashids::encode($result->id)])."' title='".trans('app.show_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";
            return '<div class="btn-group">'.$url_view.'</div>';

        })
        ->editColumn('created_at', function ($result) {
            return $result->created_at ? with(new Carbon($result->created_at))->format('d/m/Y H:i:s') : '';
        })
        ->rawColumns(['action', 'status'])
        ->make(true);

    }


    public function detail($id)
    {
       
        $id = Hashids::decode($id);
        $dpm        = PurchaseRequest::getByID($id['0']);
        $dpm_items  = PurchaseRequest::getProductItem($id['0']);
        $pr_history = PurchaseRequestHistory::where('purchase_id',$dpm->id)->where('jenis','hold')->latest()->first();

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

        return view('logistic.monitoring.dpm.show', compact('dpm','dpm_items','pr','po','lpb','spb_data','bpb_data','pr_history'));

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

        if($request->input('type_dpm')){
            $search .= "<strong> Tipe DPM: </strong> ".strtoupper($request->input('type_dpm'));
            $type_dpm = $request->input('type_dpm');
        }else{
            $type_dpm = "";
        }

        if($request->input('pr_no')){
            $search .= "<strong> No. PR: </strong> ".$request->input('pr_no');
            $pr_no = $request->input('pr_no');
        }else{
            $pr_no = "";
        }

        if($request->input('description')){
            $search .= "<strong> Deskripsi: </strong> ".$request->input('description');
            $description = $request->input('description');
        }else{
            $description = "";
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
        ->select(
            'purchases.*',
            'departments.name AS department',
            'projects.name AS project'
        )
        ->leftJoin('projects', 'projects.id', '=', 'purchases.project_id')
        ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
        ->when(!empty($data['product_name']), function ($query) use ($data) {
            return $query->leftJoin('purchase_items', 'purchase_items.purchase_id', '=', 'purchases.id')
                ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
                ->where('master_item_products.name','ilike', '%' . $data['product_name'] . '%');
        })
        ->when(!empty($data['pr_no']), function ($query) use ($data) {
            return $query->leftJoin('purchase_requisitions', 'purchase_requisitions.purchase_id', '=', 'purchases.id')
                ->where('purchase_requisitions.doc_no','ilike', '%' . $data['pr_no'] . '%');
        })
        ->when(!empty($data['description']), function ($query) use ($data) {
            return $query->where('purchases.description','ilike', '%' . $data['description'] . '%');
        })
        ->when(!empty($data['type_dpm']), function ($query) use ($data) {
            return $query->where('purchases.type',$data['type_dpm']);
        })
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('purchases.location_id',$data['location_id']);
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
            'product_name' => $product_name,
            'description' => $description,
            'type_dpm' => $type_dpm,
            'pr_no' => $pr_no,
            'location_id' => $location_id,
            'start_date' => $start_date,
            'end_date' => $end_date,
        ));

        if(isAdministrator() || isAdmin()){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorLocation()){
            $location   = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }
        $type = array(
            "im" => "IM",
            "petty_cash" => "Petty Cash",
            "po" => "PO",
        );
        return view('logistic.monitoring.dpm.search', compact('pr','location', 'search','start_date','end_date','type','type_dpm'));
    }


    public function export(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new MonitoringExport($request->get('location_id'), $request->get('department_id'), $request->get('start_date'), $request->get('end_date')), 'Report-Monitoring-DPM-'.$date.'.xlsx');
    }

}
