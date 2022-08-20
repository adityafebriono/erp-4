<?php

namespace App\Http\Controllers\Logistic;

use App\Models\Inventory;
use App\Models\InventoryHistory;
use App\Models\InventoryTransferOut;
use App\Models\InventoryTransferOutItem;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;
use Rap2hpoutre\FastExcel\FastExcel;
use Box\Spout\Writer\Style\StyleBuilder;
use App\Exports\InventoryTransferOutExport;
use App\Traits\UploadTrait;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use App\Mail\SendMailable;
use Illuminate\Support\Facades\Mail;
use Auth;
use Storage;
use Illuminate\Support\Facades\Redirect;


class InventoryTransferOutController extends Controller
{
    
    function __construct()
    {
        $this->middleware('permission:transfer');
    }

    use UploadTrait;
    /**
     * Display a listing of Items.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      
        if(isAdministrator()){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorLocation()){
            $location   = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }
        
        return view('logistic.transfer_out.index',compact('location'));
    }

    public function datatables()
    {
        if(isAdministrator()){
            $result  = DB::table('inventory_transfer_out')
            ->select('inventory_transfer_out.*','users.name AS created')
            ->leftJoin('users', 'users.id', '=', 'inventory_transfer_out.created_by')
            ->orderBy('inventory_transfer_out.created_at', 'DESC');
        }elseif(isAdministratorCompany() ){
            $result  = DB::table('inventory_transfer_out')
            ->select('inventory_transfer_out.*','users.name AS created')
            ->leftJoin('locations', 'locations.id', '=', 'inventory_transfer_out.location_id')
            ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
            ->leftJoin('users', 'users.id', '=', 'inventory_transfer_out.created_by')
            ->where('companies.id', Auth::user()->company_id)
            ->orderBy('inventory_transfer_out.created_at', 'DESC');
        }elseif(isAdministratorLocation()){
            $result  = DB::table('inventory_transfer_out')
            ->select('inventory_transfer_out.*','users.name AS created')
            ->leftJoin('users', 'users.id', '=', 'inventory_transfer_out.created_by')
            ->where('inventory_transfer_out.location_id', Auth::user()->location_id)
            ->orderBy('inventory_transfer_out.created_at', 'DESC');
        }else{
            $result  = DB::table('inventory_transfer_out')
            ->select('inventory_transfer_out.*','users.name AS created')
            ->leftJoin('users', 'users.id', '=', 'inventory_transfer_out.created_by')
            ->where('inventory_transfer_out.location_id', Auth::user()->location_id)
            ->orderBy('inventory_transfer_out.created_at', 'DESC');
        }

        return  DataTables::of($result)
        ->addColumn('action', function ($result) {
            $url = 'printExternal("'.route('logistic.transfer_out.print', ['id' => Hashids::encode($result->id)]).'")';
            $url_print = "<a onclick='".$url."' data-toggle='Print' class='btn btn-outline' title='Cetak' data-toggle='tooltip'><span class='ti-printer icon-lg'></span> </a>";  
            $url_show  = "<a href='".route('logistic.transfer_out.show',['id' => Hashids::encode($result->id)])."'class='btn btn-outline' title='Detail' data-toggle='tooltip'><span class='ti-eye icon-lg'></span> </a>";  
            $url_edit = "<a href='".route('logistic.transfer_out.edit', ['id' => Hashids::encode($result->id)])."' title='Edit' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";  
            $url_approval = "<a href='".route('logistic.transfer_out.approval', ['id' => Hashids::encode($result->id)])."' title='Approval' data-toggle='tooltip' class='btn btn-outline'><span class='ti-thumb-up icon-lg'></span> </a>";  
            if($result->status==0){
                return $url_edit.$url_show;
            }else if($result->status==1){
                if (Gate::allows('inventory_transfer_approval')) {
                    return $url_approval.$url_show.$url_print;
                }else{
                    return $url_show.$url_print;
                }
            }else{
                return $url_show.$url_print;
            }
        })
        ->addColumn('status', function ($result) {
            return getStatusTransferInventory($result->status);
        })
        ->editColumn('created_at', function ($result) {
            return $result->created_at ? with(new Carbon($result->created_at))->format('d/m/Y H:i:s') : '';
        })
        ->rawColumns(['action', 'status'])
        ->make(true);

    }

    public function create(Request $request)
    {
        
        $invID = explode(',',$request->get('inv_id'));

        $inventory = DB::table('inventories')
        ->select('inventories.*','locations.name AS locationName','locations.company_id', 'locations.alias AS locationCode', 'companies.alias AS companyCode',
        'master_item_products.name AS productName', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber',
        'measures.name AS unit')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'inventories.product_id')
        ->leftJoin('locations', 'locations.id', '=', 'inventories.location_id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->leftJoin('measures', 'measures.id', '=', 'master_item_products.measure_id')
        ->whereIn('inventories.id',$invID)
        ->get();  

        $location = [];
        foreach($inventory as $item){
            $location [] = $item->location_id;
            $locationID  = $item->location_id;
            $companyCode = $item->companyCode;
            $companyID   = $item->company_id;
            $locationCode= $item->locationCode;
            $locationName= $item->locationName;
        }

        if(count(array_unique($location)) === 1 ){
            $location  = DB::table('locations')
            ->where('locations.company_id',$companyID)
            ->where("locations.id",'!=' , $locationID)->get()->pluck('name', 'id')->prepend('Choose something…', '');
            return view('logistic.transfer_out.create', compact('location','inventory','locationName','locationCode','companyCode','locationID'));
        }else{
            return redirect()->back()
            ->withErrors(['Lokasi Stock Gudang berbeda pada Item yang dipilih']);
        }
    }


    public function store(Request $request)
    {

        if ($request->get('status')==1) {
            $increment = InventoryTransferOut::whereDate("publish", Carbon::today()->toDateString())
            ->where('status', '!=', 0)
            ->where('location_id',$request->get('location_id'))
            ->count();

            $num = sprintf("%'.05d", $increment + 1) ;
            $no = "WTO-".$request->get('companyCode')."-".$request->get('locationCode')."-".date('dmy')."-".$num;
            $data['publish'] = date('Y-m-d');
            $data['status']    = 1;
            $data['publish']   = date('Y-m-d');
        }else{
            $no = "WTO-".$request->get('companyCode')."-".$request->get('locationCode')."-".date('dmy')."-DRAFT";
            $data['status']        = 0;
            $dataHistory['jenis']  = 'draft';
        }

        $data['operator']       = $request->get('operator');
        $data['location_id']    = $request->get('location_id');
        $data['location_destination']    = $request->get('location_destination');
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

            $trf = InventoryTransferOut::create($data);
            $dataTRF = [];
            $product = $request->get('inv_id');

            for($i=0;$i < count($product);$i++) {
                $dataTRF[] = [
                    'inventory_transfer_id'  => $trf->id,
                    'inventory_id'  => $request->get('inv_id')[$i],
                    'qty'           => $request->get('qty')[$i],
                    'notes'         => $request->get('notes')[$i],
                ];
            }
            InventoryTransferOutItem::insert($dataTRF);

            if ($request->get('status')==1) {

                $ids    = [];
                $onhand = [];
                $out    = [];
                $status = [];
                $invHistory = [];
                
                for($i=0;$i < count($product);$i++) {
                    $inv        = Inventory::find($request->get('inv_id')[$i]);
                    $stock_onhand   = $inv->stock_onhand - $request->get('qty')[$i];
                    $stock_out      = $inv->out + $request->get('qty')[$i];
                    $stock_status   = getStatusInventory($inv->stock_max, $inv->stock_min, $onhand,'raw');

                    $ids[]          = $request->get('inv_id')[$i];
                    $out[]          = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_out";
                    $onhand[]       = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_onhand ";
                    $status[]       = "WHEN id = {$request->get('inv_id')[$i]} THEN '".$stock_status."'";

                    $invHistory[] = [
                        'inventory_id'  => $request->get('inv_id')[$i],
                        'qty_out'       => $request->get('qty')[$i],
                        'qty_awal'      => $inv->stock_onhand,
                        'message'       => $trf->doc_no,
                        'description'   => '',
                    ];
                }
                $ids        = implode(',', $ids);
                $onhand     = implode(' ', $onhand);
                $out        = implode(' ', $out);
                $status     = implode(' ', $status);

                \DB::update("UPDATE inventories SET stock_onhand = CASE {$onhand} END, out = CASE {$out} END, stock_status = CASE {$status} END WHERE id in ({$ids})");

                InventoryHistory::insert($invHistory);
            }

            DB::commit();
            return redirect()->route('logistic.transfer_out.show',['id' => Hashids::encode($trf->id)])->with(['success' => 'Berhasil melakukan Konversi!']);
        } catch (\Exception $e) {

            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {

        $id = Hashids::decode($id);

        $transfer      = InventoryTransferOut::getById($id['0']);
        $transfer_items= InventoryTransferOutItem::getByTransferId($id['0']);
        return view('logistic.transfer_out.show', compact('transfer','transfer_items'));
    }


    public function edit($id)
    {
        $id = Hashids::decode($id);

        $transfer      = InventoryTransferOut::getById($id['0']);
        $transfer_items= InventoryTransferOutItem::getByTransferId($transfer->id);

        $location  = DB::table('locations')
        ->where('locations.company_id',$transfer->companyID)
        ->where("locations.id",'!=' , $transfer->location_id)->get()->pluck('name', 'id')->prepend('Choose something…', '');
    
        return view('logistic.transfer_out.edit', compact('transfer','transfer_items','location'));
    }

    
    public function update(Request $request, $id)
    {

        $transfer = InventoryTransferOut::findOrFail($id);
    
        if ($request->get('status')==1) {
            $increment = DB::table('inventory_transfer_out')
            ->whereDate("publish", Carbon::today()->toDateString())
            ->where('status', '!=', 0)
            ->where('location_id',$request->get('location_id'))
            ->count();

            $num = sprintf("%'.05d", $increment + 1) ;
            $doc_no     = explode('-',$transfer->doc_no);
            $location   = $doc_no['2'];
            $company    = $doc_no['1'];
            $document_no = "WTO-".$company."-".$location."-".date('dmy')."-".$num;
            $data['doc_no'] = $document_no;
            $data['status']  = 1;
            $data['publish'] = date('Y-m-d');
        }else{
            $data['status'] = 0;
        }

        $data['operator']               = $request->get('operator');
        $data['location_destination']   = $request->get('location_destination');
        $data['created_by']             = Auth::user()->id;   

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
            $transfer->update($data);

            $transfer_itemID = $request->get('transfer_itemID');
            for($i=0;$i < count($transfer_itemID);$i++) {
                $ids[]      = $request->get('transfer_itemID')[$i];
                $notes[]    = "WHEN id = {$request->get('transfer_itemID')[$i]} THEN '".$request->get('notes')[$i]."'";
                $qty[]      = "WHEN id = {$request->get('transfer_itemID')[$i]} THEN ".$request->get('qty')[$i];
            }

            $ids    = implode(',', $ids);
            $notes  = implode(' ', $notes);
            $qty    = implode(' ', $qty);

            \DB::update("UPDATE inventory_transfer_out_items SET qty = CASE {$qty} END, notes = CASE {$notes} END WHERE id in ({$ids})");
           
            if ($request->get('status')==1) {

                $ids    = [];
                $onhand = [];
                $out    = [];
                $status = [];
                $invHistory = [];
                $productUrgentStock = [];
                $product = $request->get('inv_id');
                
                for($i=0;$i < count($product);$i++) {
                    $inv  = Inventory::getByID($request->get('inv_id')[$i]);
                    $stock_onhand   = $inv->stock_onhand - $request->get('qty')[$i];
                    $stock_out      = $inv->out + $request->get('qty')[$i];
                    $stock_status   = getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw');

                    $ids[]          = $request->get('inv_id')[$i];
                    $out[]          = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_out";
                    $onhand[]       = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_onhand ";
                    $status[]       = "WHEN id = {$request->get('inv_id')[$i]} THEN '".$stock_status."'";

                    $invHistory[] = [
                        'inventory_id'  => $request->get('inv_id')[$i],
                        'qty_out'       => $request->get('qty')[$i],
                        'qty_awal'      => $inv->stock_onhand,
                        'message'       => $document_no,
                        'description'   => '',
                    ];
                }
                
                $ids        = implode(',', $ids);
                $onhand     = implode(' ', $onhand);
                $out        = implode(' ', $out);
                $status     = implode(' ', $status);

                \DB::update("UPDATE inventories SET stock_onhand = CASE {$onhand} END, out = CASE {$out} END, stock_status = CASE {$status} END WHERE id in ({$ids})");

                InventoryHistory::insert($invHistory);
                for($i=0;$i < count($product);$i++) {
                    $inv  = Inventory::getByID($request->get('inv_id')[$i]);
                    if($inv->status == 'Urgent Order'){
                        $productUrgentStock [] = [
                            'productCode' => $inv->productCode,
                            'productName' => $inv->productName,
                            'rack'        => $inv->code_rack,
                            'stock'       => $inv->stock_onhand,
                        ];
                    }
                    $locationEmail = $inv->locationEmail;
                    $locationName  = $inv->location;
                }
                if (config('app.mail_status')=='on' && count($productUrgentStock) > 0) {

                    $email_inventory = config('app.mail_inventory');
                    $emailCC         = explode(",",$email_inventory);
                    $msgData = array(
                        'title'         => 'Informasi Stock Urgent Order',
                        'emailCC'       => $emailCC,
                        'email'         => $locationEmail,
                        'name'          => $locatioName,
                        'product'       => $productUrgentStock
                    );

                    Mail::send('emails.inv_stock', $msgData, function ($message) use ($msgData) {
                        $message->to($msgData['email'], $msgData['name'])
                        ->subject('Informasi Stock Urgent Order');
                        $message->cc($msgData['emailCC'], $name = null)
                        ->subject('Informasi Stock Urgent Order');
                    });
                }
            }

            DB::commit();
            return redirect()->route('logistic.transfer_out.show',['id' => Hashids::encode($transfer->id)])->with(['success' => 'Berhasil melakukan Warehouse Transfer Stock!']);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }


    public function delete(Request $request)
    {

        $transfer  = InventoryTransferOut::findOrFail($request->id);
        $transfer->delete();
        return redirect()->route('logistic.transfer_out.index')->with(['success' => 'Delete Data Berhasil!']);

    }


    public function print($id)
    {

        $id = Hashids::decode($id);
        $transfer      = InventoryTransferOut::getById($id['0']);
        $transfer_items= InventoryTransferOutItem::getByTransferId($transfer->id);
   
        return view('logistic.transfer_out.print', compact('transfer','transfer_items'));
    }


    public function search(Request $request)
    { 
        
        $data = $request->all();
        $search = "Cari Berdasarkan: ";
        
        if($request->input('doc_no')){
            $search .= "<strong> No. Konversi: </strong> ".$request->input('doc_no');
            $doc_no = $request->input('doc_no');
        }else{
            $doc_no = "";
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
        

        $query = DB::table('inventory_transfer_out')
        ->select('inventory_transfer_out.*','users.name AS created')
        ->leftJoin('locations', 'locations.id', '=', 'inventory_transfer_out.location_id')
        ->leftJoin('users', 'users.id', '=', 'inventory_transfer_out.created_by')
        ->when(!empty($data['doc_no']), function ($query) use ($data) {
            return $query->where('inventory_transfer_out.doc_no',$data['doc_no']);
        })
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('inventory_transfer_out.location_id',$data['location_id']);
        })
        ->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('inventory_transfer_out.created_at', [$start , $end]);
            }else{
                return $query->where('inventory_transfer_out.created_at', $data['start_date']);
            }
        })
        ->orderBy('inventory_transfer_out.created_at','DESC')
        ->paginate(25);

        $data = $query->appends(array(
            'doc_no'        => $doc_no,
            'location_id'   => $location_id,
            'start_date'    => $start_date,
            'end_date'      => $end_date,
        ));
        
        if(isAdministrator()){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorCompany()){
            $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorLocation()){
            $location   = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }

        return view('logistic.transfer_out.search', compact('data','location','search'));
    }

    public function export(Request $request)
    {
        return Excel::download(new InventoryTransferOutExport($request->get('location_id'), $request->get('start_date'), $request->get('end_date')), 'Report-Warehous-Transfer-Out.xlsx');
    }


    public function approval(Request $request)
    {
        if($request->isMethod('get')){
            $id            = Hashids::decode($request->get('id'));
            $transfer      = InventoryTransferOut::getById($id['0']);
            $transfer_items= InventoryTransferOutItem::getByTransferId($id['0'],0);
            return view('logistic.transfer_out.approval', compact('transfer','transfer_items'));
        }else{
            $data['approved_at'] = date('Y-m-d H:i:s');
            $data['approved_by'] = Auth::user()->id;
            $inventory = InventoryTransferOut::findOrFail($request->get('transfer_id'));

            if($request->get('status')==2){
                $data['status'] = 2;
                $inventory->update($data);
                return redirect()->route('logistic.transfer_out.index')->with(['success' => 'Berhasil melakukan Approval Warehouse Transfer Stock!']);
            }else{
                $data['status'] = 6;

                DB::beginTransaction();
                try {
        
                    $ids    = [];
                    $onhand = [];
                    $in     = [];
                    $status = [];
                    $invHistory = [];
                    
                    $product = $request->get('inv_id');
                    
                    for($i=0;$i < count($product);$i++) {
                        $inv  = Inventory::getByID($request->get('inv_id')[$i]);
                        $stock_onhand   = $inv->stock_onhand + $request->get('qty')[$i];
                        $stock_in       = $inv->in + $request->get('qty')[$i];
                        $stock_status   = getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw');
    
                        $ids[]          = $request->get('inv_id')[$i];
                        $in[]           = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_in";
                        $onhand[]       = "WHEN id = {$request->get('inv_id')[$i]} THEN $stock_onhand ";
                        $status[]       = "WHEN id = {$request->get('inv_id')[$i]} THEN '".$stock_status."'";
    
                        $invHistory[] = [
                            'inventory_id'  => $request->get('inv_id')[$i],
                            'qty_in'        => $request->get('qty')[$i],
                            'qty_awal'      => $inv->stock_onhand,
                            'message'       => $request->get('doc_no'),
                            'description'   => 'Pembatalan Warehouse Transfer Out dari '. $request->get('doc_no'),
                        ];
                    }
                    
                    $ids        = implode(',', $ids);
                    $onhand     = implode(' ', $onhand);
                    $in         = implode(' ', $in);
                    $status     = implode(' ', $status);
    
                    \DB::update('UPDATE inventories SET stock_onhand = CASE '.$onhand.' END, 
                    "in" = CASE '.$in.' END, 
                    stock_status = CASE '.$status.' END 
                    WHERE id in ('.$ids.')');
    
                    InventoryHistory::insert($invHistory);

                    $inventory->update($data);

                    DB::commit();
                    return redirect()->route('logistic.transfer_out.index')->with(['success' => 'Berhasil melakukan Reject Warehouse Transfer Stock!']);
                } catch (\Exception $e) {
                    DB::rollback();
                    return redirect()->back()->withErrors(['error' => $e->getMessage()]);
                }
            }
        }
    }
    

}
