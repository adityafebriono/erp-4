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
use Box\Spout\Writer\Style\StyleBuilder;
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
        $item = DB::table('master_items')->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        
        return view('logistic.ttb.index',compact('location','department','item'));
    }


    public function datatables()
    {
       
        if(isAdministrator() || isAdmin() ){
            $result  = DB::table('inventory_ttbs')
            ->select('inventory_ttbs.*','users.name AS created','cost_centre.name AS cost_center')
            ->leftJoin('cost_centre', 'cost_centre.id', '=', 'inventory_ttbs.coa')
            ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
            ->where('inventory_ttbs.is_local', false)
            ->orderBy('inventory_ttbs.created_at', 'DESC');
        }elseif(isAdministratorCompany() ){
            $result  = DB::table('inventory_ttbs')
            ->select('inventory_ttbs.*','users.name AS created','cost_centre.name AS cost_center')
            ->leftJoin('cost_centre', 'cost_centre.id', '=', 'inventory_ttbs.coa')
            ->leftJoin('locations', 'locations.id', '=', 'inventory_ttbs.location_id')
            ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
            ->where('inventory_ttbs.is_local', false)
            ->where('locations.company_id', Auth::user()->company_id)
            ->orderBy('inventory_ttbs.created_at', 'DESC');
        }elseif(isAdministratorLocation()){
            $result  = DB::table('inventory_ttbs')
            ->select('inventory_ttbs.*','users.name AS created','cost_centre.name AS cost_center')
            ->leftJoin('cost_centre', 'cost_centre.id', '=', 'inventory_ttbs.coa')
            ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
            ->where('inventory_ttbs.is_local', false)
            ->where('inventory_ttbs.location_id', Auth::user()->location_id)
            ->orderBy('inventory_ttbs.created_at', 'DESC');
        }else{
            $result  = DB::table('inventory_ttbs')
            ->select('inventory_ttbs.*','users.name AS created','cost_centre.name AS cost_center')
            ->leftJoin('cost_centre', 'cost_centre.id', '=', 'inventory_ttbs.coa')
            ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
            ->where('inventory_ttbs.is_local', false)
            ->where('inventory_ttbs.location_id', Auth::user()->location_id)
            ->orderBy('inventory_ttbs.created_at', 'DESC');
        }

        return  DataTables::of($result)

        ->addColumn('action', function ($result) {
            $url = 'printExternal("/logistic/ttb_print/'.Hashids::encode($result->id).'")';
            $url_print = "<a onclick='".$url."' data-toggle='Print' class='btn btn-outline'><span class='ti-printer icon-lg'></span> </a>";  
            $url_excel = "<a href='".route('logistic.ttb.print',['id' => Hashids::encode($result->id),'type' => 'excel'])."' data-toggle='Download Excel' class='btn btn-outline text-success'><span class='fa fa-file-excel-o icon-lg'></span> </a>";  
            $url_show  = "<a href='".route('logistic.ttb.show',['id' => Hashids::encode($result->id)])."' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";  
            $url_edit = "<a href='".route('logistic.ttb.edit', ['id' => Hashids::encode($result->id)])."' title='Edit' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";  
           
            $url_download = '';
            if($result->file != NULL){
                $path = Storage::url($result->file);
                $url_download = "<a download href='".$path ."' data-toggle='Download BA' class='btn btn-outline'><span class='fa fa-file-pdf-o icon-lg text-danger'></span> </a>";  
            }

            if($result->status==0){
                return $url_edit.$url_show.$url_download;
            }else{
                return $url_show.$url_print.$url_download.$url_excel;
            }
        })
        ->addColumn('status', function ($result) {
            return getStatusData($result->status);
        })
        ->editColumn('coa', function ($result) {
            return $result->coa.'-'. $result->cost_center;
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
            ->leftJoin('measures', 'measures.id', '=', 'master_item_products.measure_id')
            ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
            ->whereIn('inventories.id',$invID)
            ->get();  

            $location = [];
            foreach($inventory as $item){
                $location [] = $item->location_id;
                $locationID   = $item->location_id;
                $locationName = $item->locationName;
            }

            if(count(array_unique($location)) === 1 ){


                $locationID = $locationID;
                $locationName = $locationName;

                if(isAdministrator()){
                    $department  = DB::table('departments')
                                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                                ->leftjoin('companies','companies.id','=','departments.company_id')
                                ->get()->pluck('name', 'id')->prepend('Choose something…', '');
                    $coa  = DB::table('cost_centre')
                                ->selectRaw("CONCAT (cost_centre.name,' - ', companies.alias) as name, cost_centre.id")
                                ->leftjoin('companies','companies.id','=','cost_centre.company_id')
                                ->get()->pluck('name', 'id')->prepend('Choose something…', '');        
                }else{
                    $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
                    $coa = DB::table('cost_centre')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
                }

                return view('logistic.ttb.create', compact('department','item','locationID','locationName', 'inventory','coa'));
            }else{
                return redirect()->back()
                ->withErrors(['Lokasi Stock Gudang berbeda pada Item yang dipilih']);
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
        $data['coa']            = $request->get('coa');
        $data['received']       = $request->get('received');
        $data['department_id']  = $request->get('department_id');
        $data['location_id']    = $request->get('location_id');
        $data['doc_no']         = $no;
        $data['created_by']     = Auth::user()->id;   

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $name = 'inv_ba_'.time();
            $folder = 'uploads/inventory/'.date('Y').'/'.date('M').'/';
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
                    'description'   => $request->get('notes')[$i]. '  - Digunakan oleh: '. $request->get('coa'),
                ];

                $stock_onhand   = $inv->stock_onhand -  $request->get('qty')[$i];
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

            $ids        = implode(',', $ids);
            $update     = implode(' ', $update);
            $out        = implode(' ', $out);
            $status     = implode(' ', $status);

            \DB::update("UPDATE inventories SET stock_onhand = CASE {$update} END, out = CASE {$out} END, stock_status = CASE {$status} END WHERE id in ({$ids})");

            if ($request->get('status')==1) {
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
            return redirect()->route('logistic.ttb.show',['id' => Hashids::encode($ttb->id)])->with(['success' => 'Berhasil melakukan TTB!']);
            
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
        $ttb      = InventoryTtb::getById($id['0']);
        $ttb_items= InventoryTtbItem::getByTtbId($ttb->id);

        if(isAdministrator()){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department  = DB::table('departments')
                        ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                        ->leftjoin('companies','companies.id','=','departments.company_id')
                        ->get()->pluck('name', 'id')->prepend('Choose something…', '');
             $coa  = DB::table('cost_centre')
                        ->selectRaw("CONCAT (cost_centre.name,' - ', companies.alias) as name, cost_centre.id")
                        ->leftjoin('companies','companies.id','=','cost_centre.company_id')
                        ->get()->pluck('name', 'id')->prepend('Choose something…', '');   
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
            $coa = DB::table('cost_centre')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }

        return view('logistic.ttb.edit', compact('ttb','ttb_items','department','location','coa'));
    }

    
    public function update(Request $request, $id)
    {
        $ttb = InventoryTtb::findOrFail($id);
    
        if ($request->get('status')==1) {
            $increment = DB::table('inventory_ttbs')
            ->whereYear("publish", date('Y'))
            ->where('is_local', false)
            ->where('status', '!=', 0)
            ->where('location_id',$request->get('location_id'))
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
        $data['coa']            = $request->get('coa');
        $data['department_id']  = $request->get('department_id');
        $data['location_id']    = $request->get('location_id');
        $data['created_by']     = Auth::user()->id;   

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $name = 'inv_ba_'.time();
            $folder = 'uploads/inventory/'.date('Y').'/'.date('M').'/';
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

        $ids = $update = $out =[];
        $product = $request->get('inv_id');
        for($i=0;$i < count($product);$i++) {

            if($request->get('qty')[$i] > $request->get('qty_ttb')[$i]){
                $stock_onhand   = $request->get('qty_stock')[$i] -  $request->get('qty')[$i];
                $stock_out      = $request->get('stock_out')[$i] + ($request->get('qty')[$i] - $request->get('qty_ttb')[$i]);
            }elseif($request->get('qty')[$i] < $request->get('qty_ttb')[$i]){
                $qty_retur      = $request->get('qty_ttb')[$i] - $request->get('qty')[$i];
                $stock_onhand   = $request->get('qty_real')[$i] + $qty_retur;
                $stock_out      = $request->get('stock_out')[$i] - ($request->get('qty_ttb')[$i] - $request->get('qty')[$i]);
            }else{
                $stock_onhand   = $request->get('qty_real')[$i];
                $stock_out      = $request->get('stock_out')[$i];
            }
            $ids[]      = $request->get('inv_id')[$i];
            $update[]   = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_onhand";
            $out[]      = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_out";

        }
        $ids        = implode(',', $ids);
        $update     = implode(' ', $update);
        $out        = implode(' ', $out);

        \DB::update("UPDATE inventories SET stock_onhand = CASE {$update} END,  out = CASE {$out} END WHERE id in ({$ids})");

        if ($request->get('status')==1) {
            $location  = DB::table('locations')
            ->select('locations.name AS name','locations.alias AS code','companies.alias AS companyCode','locations.email AS email')
            ->leftJoin('companies','companies.id','=','locations.company_id')
            ->where("locations.id", $request->get('location_id'))->first();

            $productUrgentStock = [];
            for($i=0;$i < count($ttb_itemID);$i++) {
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
                    'description'   => $request->get('notes')[$i]. '  - Digunakan oleh: '.  $request->get('coa'),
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

    public function publish(Request $request, $id)
    {
        
        $ttb = InventoryTtb::findOrFail($id);

        $data = $request->all();

        $increment = DB::table('inventory_ttbs')
            ->whereDate("publish", Carbon::today()->toDateString())
            ->where('is_local', false)
            ->where('status', '!=', 0)
            ->where('location_id',$request->get('location_id'))
            ->count();
        $num = sprintf("%'.05d", $increment + 1) ;
        $doc_no     = explode('-',$ttb->doc_no);
        $location   = $doc_no['2'];
        $company    = $doc_no['1'];
        $data['doc_no'] = "TTB-".$company."-".$location."-".date('dmy')."-".$num;
        $data['status']  = 1;
        $data['publish'] = date('Y-m-d');
        $data['updated_by']  = Auth::user()->id;
        $ttb->update($data);

        $location  = DB::table('locations')
        ->select('locations.name AS name','locations.alias AS code','companies.alias AS companyCode','locations.email AS email')
        ->leftJoin('companies','companies.id','=','locations.company_id')
        ->where("locations.id", $request->get('location_id'))->first();
        
        $ttb_itemID = $request->get('ttb_itemID');

        $productUrgentStock = [];
        $invHistory = [];

        for($i=0;$i < count($ttb_itemID);$i++) {
            $onhand   = $request->get('qty_stock')[$i] -  $request->get('qty_ttb')[$i];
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
                'qty_out'       => $request->get('qty_ttb')[$i],
                'qty_awal'      => $request->get('qty_stock')[$i],
                'message'       => $ttb->doc_no,
                'description'   => $request->get('notes')[$i]. '  - Digunakan oleh: '.$request->get('coa'),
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

        return redirect()->route('logistic.ttb.show',['id' => Hashids::encode($ttb->id)])->with(['success' => 'Publish Data Berhasil!']);
        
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

        $result = [];
        $result_item = [];

        foreach ($ttb_items as $element) {
            $result_item[$element->item_code] = [
                'item_name'     => $element->item_name,
                'item_code'     => $element->item_code,
            ];
            $result[$element->item_code][] =  $element ;
        }
   
        if($type =="excel" || $type =="pdf"){

            $styleArrayTabel = array(
            'alignment' => array(
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'rotation'   => 0,
                        'wrap'       => true
            ),
            'borders' => array(
                'allBorders' => array(
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, //BORDER_THIN BORDER_MEDIUM BORDER_HAIR
                        'color' => array('rgb' => '000000')
                )
                )
            );

            $styleArrayBorder = array(
                'borders' => array(
                    'allBorders' => array(
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, //BORDER_THIN BORDER_MEDIUM BORDER_HAIR
                            'color' => array('rgb' => '000000')
                    )
                    )
                );

            $spreadsheet = new Spreadsheet();
            $drawing = new Drawing();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
            $sheet->getPageSetup()->setScale(80);
            

            $sheet->getPageMargins()->setTop(0.24);
            $sheet->getPageMargins()->setRight(0.2);
            $sheet->getPageMargins()->setLeft(0.2);
            $sheet->getPageMargins()->setBottom(0.24);

            $sheet->getColumnDimension('A')->setWidth(4);
            $sheet->getColumnDimension('B')->setWidth(15);
            $sheet->getColumnDimension('C')->setAutoSize(true);
            $sheet->getColumnDimension('D')->setWidth(12);
            $sheet->getColumnDimension('E')->setWidth(12);
            $sheet->getColumnDimension('F')->setAutoSize(true);
            $sheet->getColumnDimension('G')->setAutoSize(true);

            $drawing->setPath('storage'.$ttb->companyLogo); 
            $drawing->setCoordinates('B2');
            $drawing->setWorksheet($spreadsheet->getActiveSheet());
            $drawing->setWidthAndHeight(80, 80);

            $sheet->setCellValue('A2', strtoupper($ttb->company));
            $sheet->mergeCells('A2:G2');
            $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(16);
            $sheet->getStyle('A2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $sheet->setCellValue('A3', $ttb->companyAddress);
            $sheet->mergeCells('A3:G3');
            $sheet->getStyle('A3')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $sheet->setCellValue('A4', 'Telp: '. $ttb->companyTelp. ' Fax: '.$ttb->companyFax);
            $sheet->mergeCells('A4:G4');
            $sheet->getStyle('A4')->getFont()->setBold(true);
            $sheet->getStyle('A4')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);


            $sheet->setCellValue('A6',  "NOTA DEBET");
            $sheet->mergeCells('A6:G6');
            $sheet->getStyle('A6')->getFont()->setBold(true)->setUnderline(true);
            $sheet->getStyle('A6')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A6')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $sheet->setCellValue('A7',  "NOMOR: ". $ttb->doc_no);
            $sheet->mergeCells('A7:G7');
            $sheet->getStyle('A7')->getFont()->setBold(true);
            $sheet->getStyle('A7')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $sheet->setCellValue('A11',  "Dengan ini kami sampaikan data pengambilan Barang dari ".$ttb->company." melalui logistik ".ucwords(strtolower($ttb->location)). " sebagai berikut:");

            $sheet->setCellValue('A13',  "Kapal: ".$ttb->coa." (". $ttb->coa ."-".$ttb->cost_center.")");
            $sheet->mergeCells('A13:G13');

          
            $sheet->getStyle('A15:G15')->getFont()->setBold(true);
            $sheet->getStyle('A15:G15')->applyFromArray($styleArrayTabel);

            $sheet->setCellValue('A15', 'NO');
            $sheet->setCellValue('B15', 'KODE BARANG');
            $sheet->setCellValue('C15', 'NAMA BARANG/SPESIFIKASI');
            $sheet->setCellValue('D15', 'STN');
            $sheet->setCellValue('E15', 'QTY');
            $sheet->setCellValue('F15', 'CATATAN');
            $rows = 16;

            foreach($result_item as $val){

                $sheet->setCellValue('A' . $rows, $val['item_code']." - ".$val['item_name']);
                $sheet->getStyle('A'. $rows.':G'. $rows)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                $sheet->getStyle('A'. $rows.':G'. $rows)->getFill()->getStartColor()->setARGB('E6EDF5');
                $sheet->getStyle('A'. $rows.':G'. $rows)->applyFromArray($styleArrayBorder);
                $sheet->mergeCells('A'. $rows.':G'. $rows);
                $sheet->getStyle('A'. $rows)->getFont()->setBold(true);
    
                $rows_item = $rows + 1;
                $no = 1;
    
                foreach($result[$val['item_code']] as $item){

                    $partnumber = '';
                    if($item->productPartNumber!=''){
                        $partnumber =' PN: '. $item->productPartNumber;
                    }
             
                    $sheet->setCellValue('A' . $rows_item, $no);
                    $sheet->setCellValue('B' . $rows_item, $item->productCode);
                    $sheet->setCellValue('C' . $rows_item, $item->productName.$partnumber);
                    $sheet->setCellValue('D' . $rows_item, $item->unit);
                    $sheet->setCellValue('E' . $rows_item, $item->qty);
                    $sheet->setCellValue('F' . $rows_item, $item->description);

                    $sheet->getStyle('A'.$rows_item)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('B'.$rows_item)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle('D'.$rows_item)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('E'.$rows_item)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('F'.$rows_item)->getAlignment()->setWrapText(true);

                    $sheet->getStyle('A' . $rows_item.':G'.$rows_item)->applyFromArray($styleArrayBorder);
                    $rows_item++;
                    $no++;
                }
                $rows_end = $rows_item;
                $rows = $rows_end;
            }

            $row_next = $rows+3;

            $sheet->setCellValue('G'.$row_next,  ucfirst(strtolower($ttb->location)).", ".date('d F Y',strtotime( $ttb->publish)));

            $row_ttd = $row_next+1;

            $sheet->setCellValue('B'.$row_ttd ,  "Disetujui Oleh:");
            $sheet->setCellValue('D'.$row_ttd ,  "Diperiksa Oleh:");
            $sheet->setCellValue('G'.$row_ttd ,  "Dibuat Oleh:");

            $row_ttd_name = $row_next+5;

            $sheet->setCellValue('B'.$row_ttd_name,  $ttb->received );
            $sheet->setCellValue('D'.$row_ttd_name,  "");
            $sheet->setCellValue('G'.$row_ttd_name,  $ttb->operator);

            $row_ttd_jbtn = $row_next+6;

            $sheet->setCellValue('B'.$row_ttd_jbtn,  "Project Manager ");
            $sheet->setCellValue('D'.$row_ttd_jbtn,  "Spt. Logistik");
            $sheet->setCellValue('G'.$row_ttd_jbtn,  "Logistik");

            $sheet->setShowGridLines(false);

            if ($type =="excel") {
                $writer = new Xlsx($spreadsheet);
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment; filename="'.$ttb->doc_no.'.xlsx"');
                header('Cache-Control: max-age=0');
                $writer->save("php://output");
                die();
            }else{
                $data['pr'] = $pr;
                $data['pr_items'] = $pr_items;

                $pdf = PDF::loadView('logistic.dpm.pdf', $data);
                $pdf->setPaper('A4', 'landscape');
                return $pdf->download($ttb->doc_no.'.pdf');
            }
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
        ->select('inventory_ttbs.*','departments.name AS department','users.name AS created')
        ->leftJoin('locations', 'locations.id', '=', 'inventory_ttbs.location_id')
        ->leftJoin('departments', 'departments.id', '=', 'inventory_ttbs.department_id')
        ->leftJoin('users', 'users.id', '=', 'inventory_ttbs.created_by')
        ->where('inventory_ttbs.is_local', false)
        ->when(!empty($data['doc_no']), function ($query) use ($data) {
            return $query->where('inventory_ttbs.doc_no',$data['doc_no']);
        })
        ->when(!empty($data['department_id']), function ($query) use ($data) {
            return $query->where('inventory_ttbs.department_id',$data['department_id']);
        })
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('inventory_ttbs.location_id',$data['location_id']);
        })
        ->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('inventory_ttbs.created_at', [$start , $end]);
            }else{
                return $query->where('inventory_ttbs.created_at', $data['start_date']);
            }
        })
        ->orderBy('inventory_ttbs.created_at','DESC')
        ->paginate(25);

        $data = $query->appends(array(
            'doc_no'        => $doc_no,
            'location_id'   => $location_id,
            'department_id'   => $department_id,
            'start_date'    => $start_date,
            'end_date'      => $end_date,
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

        return view('logistic.ttb.search', compact('data','location','department','search'));
    }

    

    public function export(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new TtbExport($request->get('item_id'),  $request->get('location_id'), $request->get('start_date'), $request->get('end_date')), 'Report-TTB-'.$date.'.xlsx');
    }

}
