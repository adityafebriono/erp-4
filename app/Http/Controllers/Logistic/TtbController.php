<?php

namespace App\Http\Controllers\Logistic;

use App\Models\Inventory;
use App\Models\InventoryHistory;
use App\Models\InventoryTtb;
use App\Models\InventoryTtbItem;
use App\Models\Company;
use App\Models\CostCentre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Exports\TtbExport;
use App\Exports\TtbExportCostCenter;
use App\Traits\UploadTrait;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use App\Mail\SendMailable;
use Illuminate\Support\Facades\Mail;
use Auth;
use Storage;
use Illuminate\Support\Facades\Redirect;


class TtbController extends Controller
{
   
    use UploadTrait;

    function __construct()
    {
        $this->middleware('permission:ttb');
    }

    /**
     * Display a listing of Items.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(isAdministrator() ){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $project  = DB::table('projects')
                ->selectRaw("CONCAT (projects.name,' - ', companies.alias) as name, projects.id")
                ->leftjoin('companies','companies.id','=','projects.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $project   = DB::table('projects')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $project   = DB::table('projects')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }
        
        return view('logistic.ttb.index',compact('location','department','project'));
    }


    public function datatables()
    {
       
        if(isAdministrator() || isAdmin() ){
            $result  = DB::table('inventory_ttbs')
            ->select(
                'inventory_ttbs.*','users.name AS created',
                'projects.name AS project',
                'departments.name AS department'
            )
            ->leftJoin('projects', 'projects.id', '=', 'inventory_ttbs.project_id')
            ->leftJoin('departments', 'departments.id', '=', 'inventory_ttbs.department_id')
            ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
            ->where('inventory_ttbs.is_local', false);
        }elseif(isAdministratorCompany() ){
            $result  = DB::table('inventory_ttbs')
            ->select(
                'inventory_ttbs.*',
                'users.name AS created',
                'projects.name AS project',
                'departments.name AS department'
            )
            ->leftJoin('projects', 'projects.id', '=', 'inventory_ttbs.project_id')
            ->leftJoin('departments', 'departments.id', '=', 'inventory_ttbs.department_id')
            ->leftJoin('locations', 'locations.id', '=', 'inventory_ttbs.location_id')
            ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
            ->where('inventory_ttbs.is_local', false)
            ->where('locations.company_id', Auth::user()->company_id);
        }else{
            $result  = DB::table('inventory_ttbs')
            ->select(
                'inventory_ttbs.*','users.name AS created',
                'projects.name AS project',
                'departments.name AS department'
            )
            ->leftJoin('projects', 'projects.id', '=', 'inventory_ttbs.project_id')
            ->leftJoin('departments', 'departments.id', '=', 'inventory_ttbs.department_id')
            ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
            ->where('inventory_ttbs.is_local', false)
            ->where('inventory_ttbs.location_id', Auth::user()->location_id);
        }

        return  DataTables::of($result)

        ->addColumn('action', function ($result) {
            $url = 'printExternal("/logistic/ttb_print/'.Hashids::encode($result->id).'")';
            $url_print = "<a onclick='".$url."' data-toggle='Print' class='btn btn-outline'><span class='ti-printer icon-lg'></span> </a>";  
            $url_show  = "<a href='".route('logistic.ttb.show',Hashids::encode($result->id))."' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";  
            $url_edit = "<a href='".route('logistic.ttb.edit', Hashids::encode($result->id))."' title='Edit' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";  
        
            if($result->status==0){
                return $url_edit.$url_show;
            }else{
                if(isAdministrator()) return $url_edit.$url_show.$url_print;
                else return $url_show.$url_print;
            }
        })
        ->addColumn('status', function ($result) {
            return getStatusData($result->status);
        })
        ->editColumn('created_at', function ($result) {
            return $result->created_at ? with(new Carbon($result->created_at))->format('d/m/Y') : '';
        })
        ->rawColumns(['action', 'status'])
        ->make(true);

    }


    public function create(Request $request)
    {
        if($request->get('inv_id')){

            $invID = explode(',',$request->get('inv_id'));

            $inventory = DB::table('inventories')
            ->select('inventories.*','locations.name AS locationName',
            'master_item_products.name AS productName', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber', 'master_item_brands.name AS productBrand',
            'measures.name AS unit')
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'inventories.product_id')
            ->leftJoin('locations', 'locations.id', '=', 'inventories.location_id')
            ->leftJoin('measures', 'measures.id', '=', 'inventories.measure_id')
            ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
            ->whereIn('inventories.id',$invID)
            ->get();  

            $location = $checkStock = [];
            foreach($inventory as $item){
                $location [] = $item->location_id;
                $checkStock[] = $item->stock_onhand;
                $locationID   = $item->location_id;
                $locationName = $item->locationName;
            }

            if(count(array_unique($location)) === 1 ){

                if (in_array(0, $checkStock)) return redirect()->back()->withErrors(['Terdapat item dengan Stock On Hand kosong']);

                $locationID = $locationID;
                $locationName = $locationName;

                if(isAdministrator()){
                    $department  = DB::table('departments')
                                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                                ->leftjoin('companies','companies.id','=','departments.company_id')
                                ->orderBy('name','ASC')
                                ->get()
                                ->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                    $project  = DB::table('projects')
                                ->selectRaw("CONCAT (projects.name,' - ', companies.alias) as name, projects.id")
                                ->leftjoin('companies','companies.id','=','projects.company_id')
                                ->where('status',1)
                                ->orderBy('name','ASC')
                                ->get()
                                ->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                }else{
                    $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                    $project   = DB::table('projects')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                }

                return view('logistic.ttb.create', compact('department','item','locationID','locationName', 'inventory','project'));
            }else{
                return redirect()->back()->withErrors(['Lokasi Stock Gudang berbeda pada Item yang dipilih']);
            }
        }else{
                return redirect()->back()
                ->withErrors(['Belum melakukan Checklist Item Inventory']);
        }
    }


    public function store(Request $request)
    {
        $location  = DB::table('locations')
        ->select('locations.name AS name','locations.alias AS code','companies.alias AS companyCode',
        'locations.email AS email'
        )
        ->leftJoin('companies','companies.id','=','locations.company_id')
        ->where("locations.id", $request->get('location_id'))->first();
       
        if ($request->get('status')==1) {
            $increment = DB::table('inventory_ttbs')
            ->whereYear("publish", date('Y'))
            ->where('is_local', false)
            ->where('status', '!=', 0)
            ->where('location_id',$request->get('location_id'))
            ->count();
            $num = sprintf("%'.05d", $increment + 1) ;
            $no = "TTB-".$location->companyCode."-".$location->code."-".date('my')."-".$num;
            $data['status']  = 1;
            $data['publish'] = date('Y-m-d');

        }else{
            $no = "TTB-".$location->companyCode."-".$location->code."-".date('my')."-DRAFT";
            $data['status'] = 0;
        }

        $data['operator']       = $request->get('operator');
        $data['project_id']            = $request->get('project_id');
        $data['received']       = $request->get('received');
        $data['department_id']  = $request->get('department_id');
        $data['location_id']    = $request->get('location_id');
        $data['doc_no']         = $no;
        $data['created_by']     = Auth::user()->id;   
        $data['date_transaction']  = $request->get('date_transaction');

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $name = 'ttb_'.time();
            $folder = '/uploads/inventory/'.date('Y').'/'.date('M').'/';
            $filePath = $folder . $name. '.' . $file->getClientOriginalExtension();
            $this->uploadOne($file, $folder, 'public', $name);
            $data['file'] = $filePath;
        }


        DB::beginTransaction();

        try {

            $ttb = InventoryTtb::create($data);

            $dataTTB = $invHistory = $productUrgentStock = [];
            $ids  = $update = $out = $status = [];

            $product = $request->get('inv_id');
            for($i=0;$i < count($product);$i++) {

                $inv = Inventory::find($request->get('inv_id')[$i]);

                $dataTTB[] = [
                    'inventory_ttb_id'  => $ttb->id,
                    'inventory_id'      => $request->get('inv_id')[$i],
                    'description'       => $request->get('notes')[$i],
                    'qty'               => $request->get('qty')[$i],
                    'qty_awal'          => $inv->stock_onhand,
                    'price'             => $inv->price,
                ];

                $invHistory[] = [
                    'inventory_id'  => $request->get('inv_id')[$i],
                    'qty_out'       => $request->get('qty')[$i],
                    'qty_awal'      => $inv->stock_onhand,
                    'message'       => $ttb->doc_no,
                    'description'   => $request->get('notes')[$i]
                ];

                $stock_onhand   = $inv->stock_onhand - $request->get('qty')[$i];
                $stock_out      = $inv->out +  $request->get('qty')[$i];
                $stock_status   = getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw');

                $ids[]          = $request->get('inv_id')[$i];
                $out[]          = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_out";
                $update[]       = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_onhand";
                $status[]       = "WHEN id = {$request->get('inv_id')[$i]} THEN '".$stock_status."'";

                if(getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw') == 'Urgent Order'){
                    $productUrgentStock [] = [
                        'productCode' => $inv->product->code,
                        'productName' => $inv->product->name,
                        'rack'        => $inv->code_rack,
                        'stock'       => $stock_onhand,
                        'min'         => $inv->stock_min,
                        'max'         => $inv->stock_max
                    ];

                    $email_inventory = config('app.mail_inventory');
                    $emailCC         = explode(",",$location->email);
                    $msgData = array(
                        'title'         => 'Informasi Stock Urgent Order',
                        'emailCC'       => $emailCC,
                        'no_ttb'        => $ttb->doc_no,
                        'email'         => $location->email,
                        'name'          => $location->name,
                        'product'       => $productUrgentStock
                    );
                }

            }
            InventoryTtbItem::insert($dataTTB);
          
            if ($request->get('status')==1) {
                $ids        = implode(',', $ids);
                $update     = implode(' ', $update);
                $out        = implode(' ', $out);
                $status     = implode(' ', $status);
    
                \DB::update("UPDATE inventories SET stock_onhand = CASE {$update} END, out = CASE {$out} END, stock_status = CASE {$status} END WHERE id in ({$ids})");

                InventoryHistory::insert($invHistory);

                if (config('app.mail_status')=='on' && count($productUrgentStock) > 0) {
                    Mail::send('emails.inv_stock', $msgData, function ($message) use ($msgData) {
                        $message->to($msgData['email'], $msgData['name'])
                        ->subject('Informasi Stock Urgent Order');
                        $message->cc($msgData['emailCC'], $name = null)
                        ->subject('Informasi Stock Urgent Order');
                     });
                }
            }

            DB::commit();
            return redirect()->route('logistic.ttb.show',Hashids::encode($ttb->id))->with(['success' => 'Berhasil melakukan TTB!']);
            
        } catch (\Exception $e) {

            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $id = Hashids::decode($id);
        $ttb      = InventoryTtb::getById($id['0']);
        $ttb_items= InventoryTtbItem::getByTtbId($ttb->id);
        return view('logistic.ttb.show', compact('ttb','ttb_items'));
    }


    public function edit($id)
    {
        $id = Hashids::decode($id);
        $ttb      = InventoryTtb::findOrFail($id['0']);
        $ttb_items= InventoryTtbItem::getByTtbId($ttb->id);

        if(isAdministrator()){
            $department  = DB::table('departments')
                    ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                    ->leftjoin('companies','companies.id','=','departments.company_id')
                    ->orderBy('name','ASC')
                    ->get()
                    ->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $project  = DB::table('projects')
                    ->selectRaw("CONCAT (projects.name,' - ', companies.alias) as name, projects.id")
                    ->leftjoin('companies','companies.id','=','projects.company_id')
                    ->where('status',1)
                    ->orderBy('name','ASC')
                    ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $project   = DB::table('projects')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }

        return view('logistic.ttb.edit', compact('ttb','ttb_items','department','project'));
    }

    
    public function update(Request $request, $id)
    {
        $ttb = InventoryTtb::findOrFail($id);
    
        if ($request->get('status')==1) {
            $increment = DB::table('inventory_ttbs')
            ->whereYear("publish", date('Y'))
            ->where('is_local', false)
            ->where('status', '!=', 0)
            ->where('location_id', $ttb->location_id)
            ->count();

            $num = sprintf("%'.05d", $increment + 1) ;
            $doc_no     = explode('-',$ttb->doc_no);
            $location   = $doc_no['2'];
            $company    = $doc_no['1'];
            $data['doc_no'] = "TTB-".$company."-".$location."-".date('my')."-".$num;
            $data['status']  = 1;
            $data['publish'] = date('Y-m-d');
        }else{
            $data['status'] = 0;
        }

        $data['operator']       = $request->get('operator');
        $data['received']       = $request->get('received');
        $data['date_transaction']  = $request->get('date_transaction');
        $data['project_id']     = $request->get('project_id');
        $data['department_id']  = $request->get('department_id');
        $data['created_by']     = Auth::user()->id;   

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $name = 'ttb_'.time();
            $folder = '/uploads/inventory/'.date('Y').'/'.date('M').'/';
            $filePath = $folder . $name. '.' . $file->getClientOriginalExtension();
            $this->uploadOne($file, $folder, 'public', $name);
            $data['file'] = $filePath;
        }
        $ttb->update($data);

        $ttb_itemID = $request->get('ttb_itemID');
        for($i=0;$i < count($ttb_itemID);$i++) {
            $ids[]      = $request->get('ttb_itemID')[$i];
            $notes[]    = "WHEN id = {$request->get('ttb_itemID')[$i]} THEN '".$request->get('notes')[$i]."'";
            $qty[]      = "WHEN id = {$request->get('ttb_itemID')[$i]} THEN ".$request->get('qty')[$i];
        }
        $ids    = implode(',', $ids);
        $notes  = implode(' ', $notes);
        $qty    = implode(' ', $qty);
        \DB::update("UPDATE inventory_ttb_items SET qty = CASE {$qty} END, description = CASE {$notes} END WHERE id in ({$ids})");


        if($request->get('inv_id_new')){

            $dataTTB = $ids = $update = $out =[];

            $product = $request->get('inv_id_new');
            for($i=0;$i < count($product);$i++) {
                $inv = Inventory::find($request->get('inv_id_new')[$i]);

                $dataTTB[] = [
                    'inventory_ttb_id'  => $ttb->id,
                    'inventory_id'      => $request->get('inv_id_new')[$i],
                    'description'       => $request->get('notes_new')[$i],
                    'qty'               => $request->get('qty_new')[$i],
                    'qty_awal'          => $inv->stock_onhand,
                    'price'             => $inv->price,
                ];

                $invHistoryNew[] = [
                    'inventory_id'  => $request->get('inv_id_new')[$i],
                    'qty_out'       => $request->get('qty_new')[$i],
                    'qty_awal'      => $inv->stock_onhand,
                    'message'       => $ttb->doc_no,
                    'description'   => $request->get('notes_new')[$i]
                ];

                $stock_onhand   = $inv->stock_onhand - $request->get('qty_new')[$i];
                $stock_out      = $inv->out +  $request->get('qty_new')[$i];
                $stock_status   = getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw');

                $ids[]          = $request->get('inv_id_new')[$i];
                $out[]          = "WHEN id = {$request->get('inv_id_new')[$i]} THEN $stock_out";
                $update[]       = "WHEN id = {$request->get('inv_id_new')[$i]} THEN $stock_onhand";
                $status[]       = "WHEN id = {$request->get('inv_id_new')[$i]} THEN '".$stock_status."'";

                if(getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw') == 'Urgent Order'){
                    $productUrgentStock [] = [
                        'productCode' => $inv->product->code,
                        'productName' => $inv->product->name,
                        'rack'        => $inv->code_rack,
                        'stock'       => $stock_onhand,
                        'min'         => $inv->stock_min,
                        'max'         => $inv->stock_max
                    ];

                    $email_inventory = config('app.mail_inventory');
                    $emailCC         = explode(",",$location->email);
                    $msgData = array(
                        'title'         => 'Informasi Stock Urgent Order',
                        'emailCC'       => $emailCC,
                        'no_ttb'        => $ttb->doc_no,
                        'email'         => $location->email,
                        'name'          => $location->name,
                        'product'       => $productUrgentStock
                    );
                }
            }
            InventoryTtbItem::insert($dataTTB);

            if ($request->get('status')==1) {
                $ids        = implode(',', $ids);
                $update     = implode(' ', $update);
                $out        = implode(' ', $out);
                $status     = implode(' ', $status);
    
                \DB::update("UPDATE inventories SET stock_onhand = CASE {$update} END, out = CASE {$out} END, stock_status = CASE {$status} END WHERE id in ({$ids})");

                InventoryHistory::insert($invHistory);

                if (config('app.mail_status')=='on' && count($productUrgentStock) > 0) {
                    Mail::send('emails.inv_stock', $msgData, function ($message) use ($msgData) {
                        $message->to($msgData['email'], $msgData['name'])
                        ->subject('Informasi Stock Urgent Order');
                        $message->cc($msgData['emailCC'], $name = null)
                        ->subject('Informasi Stock Urgent Order');
                     });
                }
            }
            
        }


        $ids = $update = $out =[];
        $product = $request->get('inv_id');
        for($i=0;$i < count($product);$i++) {
            $stock_onhand   = $request->get('qty_stock')[$i] -  $request->get('qty')[$i];
            $stock_out      = $request->get('stock_out')[$i] + ($request->get('qty')[$i]);
            $ids[]      = $request->get('inv_id')[$i];
            $update[]   = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_onhand";
            $out[]      = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_out";
        }
        $ids        = implode(',', $ids);
        $update     = implode(' ', $update);
        $out        = implode(' ', $out);


        if ($request->get('status')==1) {

            \DB::update("UPDATE inventories SET stock_onhand = CASE {$update} END,  out = CASE {$out} END WHERE id in ({$ids})");

            $location  = DB::table('locations')
            ->select('locations.name AS name','locations.alias AS code','companies.alias AS companyCode','locations.email AS email')
            ->leftJoin('companies','companies.id','=','locations.company_id')
            ->where("locations.id", $request->get('location_id'))->first();

            $productUrgentStock = [];
            for($i=0;$i < count($product);$i++) {
                $onhand   = $request->get('qty_stock')[$i] -  $request->get('qty')[$i];
                $max      = $request->get('stock_max')[$i];
                $min      = $request->get('stock_min')[$i];
               
                if(getStatusInventory($max, $min, $onhand,'raw') == 'Urgent Order'){
                    $productUrgentStock [] = [
                        'productCode' => $request->get('productCode')[$i],
                        'productName' => $request->get('productName')[$i],
                        'rack'        => $request->get('code_rack')[$i],
                        'stock'       => $onhand,
                        'min'         => $min,
                        'max'         => $max
                    ];
                    $email_inventory = config('app.mail_inventory');
                    $emailCC         = explode(",",$email_inventory);
                    $msgData = array(
                        'title'         => 'Informasi Stock Urgent Order',
                        'emailCC'       => $emailCC,
                        'no_ttb'        => $ttb->doc_no,
                        'email'         => $location->email,
                        'name'          => $location->name,
                        'product'       => $productUrgentStock
                    );
                }

                $invHistory[] = [
                    'inventory_id'  => $request->get('inv_id')[$i],
                    'qty_out'       => $request->get('qty')[$i],
                    'qty_awal'      => $request->get('qty_stock')[$i],
                    'message'       => $ttb->doc_no,
                    'description'   => $request->get('notes')[$i],
                ];
            }

            InventoryHistory::insert($invHistory);

            if (config('app.mail_status')=='on' && count($productUrgentStock) > 0) {
                Mail::send('emails.inv_stock', $msgData, function ($message) use ($msgData) {
                    $message->to($msgData['email'], $msgData['name'])
                    ->subject('Informasi Stock Urgent Order');
                    $message->cc($msgData['emailCC'], $name = null)
                    ->subject('Informasi Stock Urgent Order');
                });
            }
        }
       
        return redirect()->route('logistic.ttb.index')->with(['success' => 'Berhasil melakukan TTB!']);
    }


    public function delete(Request $request)
    {

        $ttb  = InventoryTtb::findOrFail($request->id);

        $ttb_items   = InventoryTtbItem::getByTtbId($request->id);

        $ids    = [];
        $data   = [];
        foreach($ttb_items as $val){
            $qty = $val->stock_onhand + $val->qty;
            $data = array (
                'stock_onhand'  => $qty
            );
            DB::table('inventories')
            ->where('id', $val->inventory_id)
            ->update($data);
        }

        $ttb->delete();
        return redirect()->route('logistic.ttb.index')->with(['success' => 'Delete Data Berhasil!']);

    }


    public function print($id, $type = null)
    { 
        $id = Hashids::decode($id);
        $ttb      = InventoryTtb::getById($id['0']);
        $ttb_items= InventoryTtbItem::getByTtbId($ttb->id);

        if($type =="pdf"){
            $data['ttb'] = $ttb;
            $data['ttb_items'] = $ttb_items;

            $pdf = PDF::loadView('logistic.ttb.pdf', $data);
            $pdf->setPaper('A4', 'landscape');
            return $pdf->download($ttb->doc_no.'.pdf');
        }else{
            return view('logistic.ttb.print', compact('ttb','ttb_items'));
        }

       
    }


    public function search(Request $request)
    { 
       
        $data = $request->all();
        $search = "Cari Berdasarkan: ";
        
        if($request->input('department_id')){
            $search .= "<strong> Kapal: </strong>".getDataByID('departments',$request->input('department_id'))->name;
            $department_id = $request->input('department_id');
        }else{
            $department_id = "";
        }
        if($request->input('project_id')){
            $search .= "<strong> Project: </strong>".getDataByID('projects',$request->input('project_id'))->name;
            $project_id = $request->input('project_id');
        }else{
            $project_id = "";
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
        

        $query = DB::table('inventory_ttbs')
        ->select(
            'inventory_ttbs.*',
            'departments.name AS department',
            'projects.name AS project'
        )
        ->leftJoin('departments', 'departments.id', '=', 'inventory_ttbs.department_id')
        ->leftJoin('projects', 'projects.id', '=', 'inventory_ttbs.project_id')
        ->where('inventory_ttbs.is_local', false)
        ->when(!empty($data['department_id']), function ($query) use ($data) {
            return $query->where('inventory_ttbs.department_id',$data['department_id']);
        })
        ->when(!empty($data['project_id']), function ($query) use ($data) {
            return $query->where('inventory_ttbs.project_id',$data['project_id']);
        })
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('inventory_ttbs.location_id',$data['location_id']);
        })
        ->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('inventory_ttbs.date_transaction', [$start , $end]);
            }else{
                return $query->where('inventory_ttbs.date_transaction', $data['start_date']);
            }
        })
        ->orderBy('inventory_ttbs.date_transaction','DESC')
        ->paginate(25);

        $data = $query->appends(array(
            'project_id'   => $project_id,
            'location_id'   => $location_id,
            'department_id' => $department_id,
            'start_date'    => $start_date,
            'end_date'      => $end_date,
        ));
        
        if(isAdministrator()){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $project  = DB::table('projects')
                ->selectRaw("CONCAT (projects.name,' - ', companies.alias) as name, projects.id")
                ->leftjoin('companies','companies.id','=','projects.company_id')
                ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $project   = DB::table('projects')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $project   = DB::table('projects')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }

        return view('logistic.ttb.search', compact('data','location','department','search','start_date','end_date','project'));
    }

    public function getJs($id)
    {
        $id = $id;
        return view('logistic.ttb.js', compact('id'));
    }

    public function export(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new TtbExport($request->get('department_id'), $request->get('location_id'),  $request->get('project_id'), $request->get('start_date'), $request->get('end_date')), 'Report-TTB-'.$date.'.xlsx');
    }


    public function remove_item(Request $request)
    {
        $ttb = InventoryTtbItem::findOrFail($request->get('ttb_id'));
        $ttb->delete();
        return redirect()->back()->with(['success' => 'Delete Data Berhasil!']);
    }


}
