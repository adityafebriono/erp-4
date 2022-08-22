<?php

namespace App\Http\Controllers\Logistic;

use App\Models\Bpb;
use App\Models\Spb;
use App\Models\SpbKoli;
use App\Models\BpbItem;
use App\Models\BpbHistory;
use App\Models\Inventory;
use App\Models\InventoryHistory;
use Illuminate\Http\Request;
use App\Models\InventoryProcess;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Vinkla\Hashids\Facades\Hashids;
use App\Models\Notification;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Exports\BpbExport;
use Illuminate\Support\Str;

use Auth;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use Box\Spout\Writer\Style\StyleBuilder;

class BpbController extends Controller
{

    /**
     * Display a listing of User.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }
        if(isAdministrator() || isAdmin() ){
            $location    = DB::table('locations')
            ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
            ->leftjoin('companies','companies.id','=','locations.company_id')
            ->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorCompany()){
            $location = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorLocation()){
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }

        return view('logistic.bpb.index',compact('location'));
    }

    public function datatables()
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }

        if(isAdministratorCompany() || isLocationAdministrator()){
            $result = DB::table('bpb')
            ->select('bpb.*','spb.doc_no AS noSPB')
            ->leftJoin('spb', 'spb.id', '=', 'bpb.spb_id')
            ->leftJoin('locations', 'locations.id', '=', 'bpb.location_id')
            ->where('locations.company_id', Auth::user()->company_id)
            ->orderBy('bpb.created_at', 'DESC');
        }elseif(isAdministratorLocation()){
            $result = DB::table('bpb')
            ->select('bpb.*','spb.doc_no AS noSPB')
            ->leftJoin('spb', 'spb.id', '=', 'bpb.spb_id')
            ->where('bpb.location_id', Auth::user()->location_id)
            ->orderBy('bpb.publish', 'DESC');
        }
        else{
            $result = DB::table('bpb')
            ->select('bpb.*','spb.doc_no AS noSPB')
            ->leftJoin('spb', 'spb.id', '=', 'bpb.spb_id')
            ->orderBy('bpb.created_at', 'DESC');
        }

       return  DataTables::of($result)
        ->addColumn('action', function ($result) {
            $url_edit = "<a href='".route('logistic.bpb.edit', Hashids::encode($result->id))."' title='".trans('app.edit_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";
            $url_view = "<a href='".route('logistic.bpb.show', Hashids::encode($result->id))."' title='".trans('app.show_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";
            $url_delete = "<form class='delete' action='".route('logistic.bpb.delete', ['id' => $result->id])."' method='POST'>
                                ".csrf_field()."
                                <button class='btn btn-outline text-danger' title='".trans('app.delete_title')."' data-toggle='tooltip'><i class='ti-trash icon-lg'></i></button>
                            </form>";
            if($result->status==0){
                return '<div class="btn-group">'.$url_edit .$url_view .$url_delete.'</div>';
            }else{
                return '<div class="btn-group">'.$url_view.'</div>';
            }
        })
        ->editColumn('status', function ($result) {
            return getStatusData($result->status);
        })
        ->editColumn('created_at', function ($result) {
            return $result->created_at  ? with(new Carbon($result->created_at ))->format('d/m/Y H:i:s' ) : '';
        })
        ->rawColumns(['action', 'status'])
        ->make(true);

    }

    /**
     * Show the form for creating new User.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id = Hashids::decode($request->id);

        $spb = DB::table('spb')
        ->select('spb.*','locations.alias AS locationCode','locations.id AS locationID','companies.alias AS companyCode', 'companies.id AS companyID')
        ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->where('spb.id', $id['0'])
        ->first();

        $spb_items   = Spb::getBPBItem($id['0']);

        return view('logistic.bpb.create', compact('spb','spb_items'));
    }

    /**
     * Store a newly created User in storage.
     *
     * @param  \App\Http\Requests\StoreUsersRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }

        if ($request->get('status')==1) {
            $increment = DB::table('bpb')
            ->whereYear("publish", date('Y'))
            ->where('location_id', $request->get('locationID'))
            ->where('status','!=', 0)
            ->get();

            $num = sprintf("%'.05d", count($increment) + 1) ;

            $no_bpb = "BPB-". $request->get('companyCode')."-". $request->get('locationCode')."-".date('my')."-".$num;

            $data['status']    = 1;
            $data['publish']   = date('Y-m-d');

        }else{
            $no_bpb = "BPB-". $request->get('companyCode')."-". $request->get('locationCode')."-".date('my')."-DRAFT";
            $data['status']        = 0;
            $dataHistory['jenis']  = 'draft';
        }

        $data['received_by']            = $request->get('received_by');
        $data['doc_no']                 = $no_bpb;
        $data['location_id']            = $request->get('locationID');
        $data['notes']                  = $request->get('notes');
        $data['spb_id']                 = $request->get('spb_id');
        $data['created_by']             = Auth::user()->id;

        DB::beginTransaction();

        try {

            $bpb = Bpb::create($data);

            $dataBPB = [];
            $cases  = [];
            $parsial = [];
            $parsialItem = [];
            $qty_parsial = [];
            $ids = [];

            $item = $request->get('spb_item_id');

            for($i=0;$i < count($item);$i++) {

                if (in_array($request->get('spb_item_id')[$i], $request->get('iscreateBPB'))) {
                    $dataBPB[] = [
                        'bpb_id'        => $bpb->id,
                        'spb_item_id'   => $request->get('spb_item_id')[$i],
                        'pr_item_id'    => $request->get('pr_item_id')[$i],
                        'qty'           => $request->get('qty_bpb')[$i],
                        'description'   => $request->get('description')[$i],
                    ];

                    $ids[] = $request->get('spb_item_id')[$i];

                    if($request->get('qty_spb')[$i] == $request->get('qty_bpb')[$i]){
                        $cases[]        = "WHEN id = {$request->get('spb_item_id')[$i]} THEN 1";
                        $qty_parsial [] = "WHEN id = {$request->get('spb_item_id')[$i]} THEN 0";
                        $parsial[]      = '1';
                    }else{
                        $qtyParsial     = $request->get('qty_spb')[$i] - $request->get('qty_bpb')[$i];
                        $cases[]        = "WHEN id = {$request->get('spb_item_id')[$i]} THEN 2";
                        $qty_parsial [] = "WHEN id = {$request->get('spb_item_id')[$i]} THEN ".$qtyParsial;
                        $parsial[]      = '2';
                    }
                    $parsialItem[]  = '1';
                }else{
                    $parsialItem[]  = '2';
                }

            }

            $ids        = implode(',', $ids);
            $cases      = implode(' ', $cases);
            $qty_parsial= implode(' ', $qty_parsial);

            \DB::update("UPDATE spb_kolis SET bpb_status = CASE {$cases} END, qty_parsial = CASE {$qty_parsial} END WHERE id in ({$ids})");

            if (in_array('2', $parsial) || in_array('2', $parsialItem)) {
                $dataSPB['status'] = '2';
            } else {
                $dataSPB['status'] = '3';
            }

            $bpb_items = BpbItem::insert($dataBPB);

            $spb = Spb::findOrFail($request->get('spb_id'));
            $spb->update($dataSPB);

            if ($request->get('status')==1) {
                $dataInv = [];
                $dataInvMutation = [];
                $invHistory = [];
                for($i=0;$i < count($item);$i++) {
                    if (in_array($request->get('spb_item_id')[$i], $request->get('iscreateBPB'))) {

                        $inv  = Inventory::where('location_id',$request->get('locationID'))
                                ->where('product_id',$request->get('product_id')[$i])
                                ->first();

                        $price_item = $request->get('price')[$i] - ($request->get('price')[$i] * $request->get('discount')[$i]/100);

                        $notes = array(
                            'po'    => $request->get('no_po')[$i],
                            'price' => $price_item,
                        );

                        if($inv){
                            $invHistory = [
                                'inventory_id'  => $inv->id,
                                'qty_in'        => $request->get('qty_bpb')[$i],
                                'qty_awal'      => $inv->stock_onhand,
                                'message'       => $no_bpb,
                                'notes'         => json_encode($notes)
                            ];

                            InventoryHistory::insert($invHistory);

                            if ($inv->stock_onhand == 0 ){
                                $data['price'] = $price_item;
                            }else{
                                $data['price'] = ( $price_item + $inv->price) / 2;
                            }

                            $data['in']           = $inv->in + $request->get('qty_bpb')[$i];
                            $stock_onhand         = $inv->stock_onhand + $request->get('qty_bpb')[$i];
                            $data['stock_onhand'] = $stock_onhand;
                            $data['stock_status'] = getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw');
                            $inv->update($data);

                        }else{
                            $dataInv = [
                                'product_id'    => $request->get('product_id')[$i],
                                'location_id'   => $request->get('locationID'),
                                'stock_onhand'  => $request->get('qty_bpb')[$i],
                                'initial'       => 0,
                                'in'            => $request->get('qty_bpb')[$i],
                                'stock_status'  => 'Over Stock',
                                'uuid'          => Str::uuid(),
                                'price'         => $request->get('price')[$i]
                            ];
                            $inv = Inventory::create($dataInv);

                            $invHistory = [
                                'inventory_id'  => $inv->id,
                                'qty_in'        => $request->get('qty_bpb')[$i],
                                'qty_awal'      => 0,
                                'message'       => $no_bpb,
                                'notes'         => json_encode($notes)
                            ];
                            InventoryHistory::insert($invHistory);

                        }

                    }
                }
            }

            DB::commit();

            return redirect()->route('logistic.bpb.show',['id' => Hashids::encode($bpb->id) ])->with(['success' => 'Input BPB Berhasil!']);
        } catch (\Exception $e) {

            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }



    public function show($id)
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }
        $id = Hashids::decode($id);

        $bpb         = Bpb::getByID($id['0']);
        $bpb_items   = Bpb::getProductItem($id['0']);

        return view('logistic.bpb.show', compact('bpb', 'bpb_items'));
    }

    /**
     * Show the form for editing User.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }

        $id = Hashids::decode($id);

        $bpb_items  = Bpb::getProductItem($id['0']);
        $bpb        = Bpb::getByID($id['0']);
        $spbID      = explode(',',$bpb->spb_id);

        $spb = DB::table('spb')
        ->select('spb.*')
        ->whereIn('spb.id', $spbID)
        ->get();

        return view('logistic.bpb.edit', compact('bpb','bpb_items','spb'));
    }

    /**
     * Update User in storage.
     *
     * @param  \App\Http\Requests\  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }

        $bpb = Bpb::findOrFail($id);

        $data = $request->all();

        if ($request->get('status')==1) {

            $increment = DB::table('bpb')
            ->whereYear("publish", date('Y'))
            ->where('location_id', $request->get('locationID'))
            ->where('status','!=', 0)
            ->get();
            $num = sprintf("%'.05d", count($increment) + 1) ;

            $doc_no     = explode('-',$bpb->doc_no);
            $location   = $doc_no['2'];
            $company    = $doc_no['1'];
            $no_bpb = "BPB-".$company."-".$location."-".date('my')."-".$num;
            $data['doc_no']    = $no_bpb;
            $data['status']    = 1;
            $data['publish']   = date('Y-m-d');
        }else{
            $data['status']        = 0;
            $dataHistory['jenis']  = 'draft';
        }

        $data['received_by']    = $request->get('received_by');
        $data['notes']          = $request->get('notes');
        $data['updated_by']     = Auth::user()->id;

        $bpb->update($data);

        $dataBPB = [];
        $cases  = [];
        $parsial = [];
        $parsialItem = [];
        $qty_parsial = [];
        $ids = [];

        $item = $request->get('spb_item_id');

        $bpb_items_delete = BpbItem::where('bpb_id',$id)->delete();

        for($i=0;$i < count($item);$i++) {

            $dataBPB[] = [
                'bpb_id'        => $bpb->id,
                'spb_item_id'   => $request->get('spb_item_id')[$i],
                'pr_item_id'    => $request->get('pr_item_id')[$i],
                'qty'           => $request->get('qty_bpb')[$i],
                'description'   => $request->get('description')[$i],
            ];

            $ids[]          = $request->get('spb_item_id')[$i];

            if($request->get('qty_spb')[$i] == $request->get('qty_bpb')[$i]){
                $cases[]        = "WHEN id = {$request->get('spb_item_id')[$i]} THEN 1";
                $qty_parsial [] = "WHEN id = {$request->get('spb_item_id')[$i]} THEN 0";
                $parsial[]      = '1';
            }else{
                $qtyParsial     = $request->get('qty_spb')[$i] - $request->get('qty_bpb')[$i];
                $cases[]        = "WHEN id = {$request->get('spb_item_id')[$i]} THEN 2";
                $qty_parsial [] = "WHEN id = {$request->get('spb_item_id')[$i]} THEN ".$qtyParsial;
                $parsial[]      = '2';
            }

        }

        $ids        = implode(',', $ids);
        $cases      = implode(' ', $cases);
        $qty_parsial= implode(' ', $qty_parsial);

        \DB::update("UPDATE spb_kolis SET bpb_status = CASE {$cases} END, qty_parsial = CASE {$qty_parsial} END WHERE id in ({$ids})");

        BpbItem::insert($dataBPB);

        if (in_array('2', $parsial)) {
            $dataSPB['status'] = '2';
        } else {
            $dataSPB['status'] = '3';
        }
        $spb = Spb::findOrFail($request->get('spb_id'));
        $spb->update($dataSPB);


        if ($request->get('status')==1) {
            $dataInv = [];
            $invHistory = [];

            for($i=0;$i < count($item);$i++) {
                $inv  = Inventory::where('location_id',$request->get('locationID'))
                        ->where('product_id',$request->get('product_id')[$i])->first();

                $price_item = $request->get('price')[$i] - ($request->get('price')[$i] * $request->get('discount')[$i]/100);

                $notes = array(
                    'po'    => $request->get('no_po')[$i],
                    'price' => $price_item,
                );

                if($inv){
                    $invHistory[] = [
                        'inventory_id'  => $inv->id,
                        'qty_in'        => $request->get('qty_bpb')[$i],
                        'qty_awal'      => $inv->stock_onhand,
                        'message'       => $no_bpb,
                        'notes'         => json_encode($notes)
                    ];

                    if ($inv->stock_onhand == 0 ){
                        $dataInvExist['price'] = $price_item;
                    }else{
                        $dataInvExist['price'] = ($price_item + $inv->price) / 2;
                    }

                    $dataInvExist['in']           = $inv->in + $request->get('qty_bpb')[$i];
                    $stock_onhand                 = $inv->stock_onhand + $request->get('qty_bpb')[$i];
                    $dataInvExist['stock_onhand'] = $stock_onhand;
                    $dataInvExist['stock_status'] = getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw');

                    $inv->update($dataInvExist);

                }else{
                    $dataInv = [
                        'product_id'    => $request->get('product_id')[$i],
                        'location_id'   => $request->get('locationID'),
                        'stock_onhand'  => $request->get('qty_bpb')[$i],
                        'initial'       => 0,
                        'in'            => $request->get('qty_bpb')[$i],
                        'stock_status'  => 'Over Stock',
                        'uuid'          => Str::uuid(),
                        'price'         => $request->get('price')[$i]
                 ];
                    $inv = Inventory::create($dataInv);

                    $invHistory[] = [
                        'inventory_id'  => $inv->id,
                        'qty_in'        => $request->get('qty_bpb')[$i],
                        'qty_awal'      => 0,
                        'message'       => $no_bpb,
                        'notes'         => json_encode($notes)
                    ];
                }
            }
            InventoryHistory::insert($invHistory);
        }

        return redirect()->route('logistic.bpb.show',['id' => Hashids::encode($bpb->id)])->with(['success' => 'Pembuatan BPB  Berhasil!']);

    }


    public function delete(Request $request)
    {

        if (! Gate::allows('bpb')) {
            return abort(401);
        }
        $bpb  = Bpb::findOrFail($request->id);

        $bpb_item = DB::table('bpb_items')
        ->select('*')
        ->where('bpb_id', $bpb->id)
        ->get();


        $ids = [];
        $dataKoli = [];
        foreach($bpb_item as $val){
            $kolis = SpbKoli::findOrFail($val->spb_item_id);

            $item = DB::table('bpb_items')
            ->select('*')
            ->where('spb_item_id',$val->spb_item_id)
            ->where('bpb_id', $bpb->id)
            ->where('id','!=',$val->id )
            ->get()
            ->count();

            if($item > 0){
                $qty_parsial = $val->qty + $kolis->qty_parsial;
                $dataKoli = array (
                    'bpb_status'  => '2',
                    'qty_parsial' => $qty_parsial
                );
                $dataSPB['status'] = '2';
            }else{
                $qty_parsial = 0;
                $dataKoli = array (
                    'bpb_status'  => '0',
                    'qty_parsial' => $qty_parsial
                );
                $dataSPB['status'] = '1';
            }
            DB::table('spb_kolis')
            ->where('id', $val->spb_item_id)
            ->update($dataKoli);
        }

        $spb = Spb::findOrFail($bpb->spb_id);
        $spb->update($dataSPB);

        $bpb->delete();
        return redirect()->route('logistic.bpb.index')->with(['success' => 'Delete Data Berhasil!']);

    }


    public function publish(Request $request, $id)
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }

        $bpb = Bpb::findOrFail($id);

        $data = $request->all();

        $increment = DB::table('bpb')
        ->whereDate("created_at", Carbon::today()->toDateString())
        ->where('location_id', $request->get('locationID'))
        ->where('status','!=', 0)
        ->get();
        $num = sprintf("%'.05d", count($increment) + 1) ;

        $doc_no     = explode('-',$bpb->doc_no);
        $location   = $doc_no['2'];
        $company    = $doc_no['1'];
        $no_bpb = "BPB-".$company."-".$location."-".date('dmy')."-".$num;
        $data['doc_no']    = $no_bpb;
        $data['status']    = 1;
        $data['publish']   = date('Y-m-d');

        $dataInv = [];
        $invHistory = [];
        $item = $request->get('spb_item_id');

        DB::beginTransaction();

        try {

            for($i=0;$i < count($item);$i++) {
                $inv  = Inventory::where('location_id',$request->get('locationID'))
                        ->where('product_id',$request->get('product_id')[$i])->first();

                $price_item = $request->get('price')[$i] - ($request->get('price')[$i] * $request->get('discount')[$i]/100);

                $notes = array(
                    'po'    => $request->get('no_po')[$i],
                    'price' => $price_item,
                );

                if($inv){
                    $invHistory[] = [
                        'inventory_id'  => $inv->id,
                        'qty_in'        => $request->get('qty')[$i],
                        'qty_awal'      => $inv->stock_onhand,
                        'message'       => $no_bpb,
                        'notes'         => json_encode($notes)
                    ];
                    if ($inv->stock_onhand == 0 ){
                        $dataInvExist['price'] = $price_item;
                    }else{
                        $dataInvExist['price'] = ($price_item + $inv->price) / 2;
                    }

                    $dataInvExist['in']           = $inv->in + $request->get('qty')[$i];
                    $stock_onhand                 = $inv->stock_onhand + $request->get('qty')[$i];
                    $dataInvExist['stock_onhand'] = $stock_onhand;
                    $dataInvExist['stock_status'] = getStatusInventory($inv->stock_max, $inv->stock_min, $stock_onhand,'raw');
                    $inv->update($dataInvExist);
                }else{
                    $dataInv = [
                        'product_id'    => $request->get('product_id')[$i],
                        'location_id'   => $request->get('locationID'),
                        'stock_onhand'  => $request->get('qty')[$i],
                        'initial'       => 0,
                        'in'            => $request->get('qty')[$i],
                        'stock_status'  => 'Over Stock',
                        'uuid'          => Str::uuid(),
                        'price'         => $request->get('price')[$i]

                    ];
                    $inv = Inventory::create($dataInv);

                    $invHistory[] = [
                        'inventory_id'  => $inv->id,
                        'qty_in'        => $request->get('qty')[$i],
                        'qty_awal'      => 0,
                        'message'       => $no_bpb,
                        'notes'         => json_encode($notes)
                    ];
                }
            }

            InventoryHistory::insert($invHistory);

            $data['updated_by']  = Auth::user()->id;
            $bpb->update($data);

            DB::commit();
            return redirect()->route('logistic.bpb.show',['id' => Hashids::encode($bpb->id)])->with(['success' => 'Publish Data Berhasil!']);
        } catch (\Exception $e) {

            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function search(Request $request)
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }

        $data = $request->all();
        $search = "Cari Berdasarkan: ";

        if($request->input('doc_no')){
            $search .= "<strong> No. BPB: </strong> ".$request->input('doc_no');
            $doc_no = $request->input('doc_no');
        }else{
            $doc_no = "";
        }
        if($request->input('spb_no')){
            $search .= "<strong> No. SPB: </strong> ".$request->input('spb_no');
            $spb_no = $request->input('spb_no');
        }else{
            $spb_no = "";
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

        $query = DB::table('bpb')
        ->select('bpb.*', 'locations.name AS location','spb.doc_no AS noSPB')
        ->leftJoin('spb', 'spb.id', '=', 'bpb.spb_id')
        ->leftJoin('locations', 'locations.id', '=', 'bpb.location_id')
        ->when(!empty($data['doc_no']), function ($query) use ($data) {
            return $query->where('bpb.doc_no',$data['doc_no']);
        })
        ->when(!empty($data['spb_no']), function ($query) use ($data) {
            return $query->where('spb.doc_no',$data['spb_no']);
        })
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('bpb.location_id',$data['location_id']);
        })
        ->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('bpb.created_at', [$start , $end]);
            }else{
                return $query->where('bpb.created_at', $data['start_date']);
            }
        })
        ->orderBy('bpb.created_at','DESC')
        ->paginate(25);

        $po = $query->appends(array(
            'doc_no'        => $doc_no,
            'spb_no'        => $spb_no,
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
            $location = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorLocation()){
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }

        return view('logistic.bpb.search', compact('po','location', 'search'));
    }


    public function list()
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }
        $month = date('m');
        $year = date('Y');

        if(isAdministrator()){
            $cek = true;
        }else{
            $cek = InventoryProcess::where('location_id',Auth::user()->location_id)
            ->where('month',$month)
            ->where('year',$year)->first();

        }

        if($cek){
           return view('logistic.bpb.list');
        } else{
            $location = Auth::user()->location_id;
            return view('logistic.inventory.process',compact('location'));
        }
    }

    public function listDatatables()
    {
        if (! Gate::allows('bpb')) {
            return abort(401);
        }

        if(isAdministrator() || isAdmin() ){
            $location    = DB::table('locations')
            ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
            ->leftjoin('companies','companies.id','=','locations.company_id')
            ->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorCompany()){
            $location = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }elseif(isAdministratorLocation()){
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }else{
            $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        }

        if (isAdministratorCompany() || isLocationAdministrator() || isEmployeeAdministrator() ) {
            $result = DB::table('spb')
            ->select('spb.*', 'locations.name AS location')
            ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
            ->where('locations.company_id', Auth::user()->company_id)
            ->whereIn('spb.status', [1,2])
            ->orderBy('spb.created_at', 'DESC')
            ->get();
        }elseif(isAdministratorLocation()){
            $result = DB::table('spb')
            ->select('spb.*', 'locations.name AS location')
            ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
            ->where('spb.location_id', Auth::user()->location_id)
            ->whereIn('spb.status', [1,2])
            ->orderBy('spb.created_at', 'DESC')
            ->get();
        } else{
            $result = DB::table('spb')
            ->select('spb.*', 'locations.name AS location')
            ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
            ->whereIn('spb.status', [1,2])
            ->orderBy('spb.created_at', 'DESC')
            ->get();
        }

        return  DataTables::of($result)
        ->editColumn('updated_at', function ($result) {
            return $result->updated_at ? with(new Carbon($result->updated_at))->format('d/m/Y') : '';
        })
        ->addColumn('action', function ($result) {
            $vrl = "<a href='#' value='".action('Logistic\SpbController@popup',['id'=>Hashids::encode($result->id)])."' title='Detail' data-toggle='modal' data-target='#modal' class='btn btn-success btn-sm font-weight-bold modalDoc'><span class='ti-eye icon-lg'></span> </a>";
            $url_add = "<a href='".route('logistic.bpb.create', ['id' => Hashids::encode($result->id)])."' data-toggle='tooltip' class='btn btn-danger btn-sm font-weight-bold mr-1'><span class='ti-file'></span> BUAT BPB </a>";
            return '<div>'.$url_add.$vrl.'</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
    }


    public function print($id, $type)
    {

        $id = Hashids::decode($id);

        $bpb = DB::table('bpb')
        ->select('bpb.*', 'spb.doc_no AS noSPB','users.name AS created')
        ->leftJoin('spb', 'spb.id', '=', 'bpb.spb_id')
        ->leftJoin('users', 'users.id', '=', 'bpb.created_by')
        ->where('bpb.id', $id['0'])
        ->first();

        $location = explode('-',$bpb->doc_no);

        $company = DB::table('companies')
        ->select('companies.*',
        'locations.address AS locationAddress',
        'locations.telp AS locationTelp',
        'locations.name AS locationName'
        )
        ->leftJoin('locations', 'companies.id', '=', 'locations.company_id')
        ->where('locations.alias', $location[2])
        ->first();

        $bpb_items   = Bpb::getProductItem($id['0']);

        return view('logistic.bpb.print', compact('bpb', 'bpb_items','company'));

    }


    public function getBpb()
    {
        $result = Bpb::
        selectRaw('bpb.*')
        ->whereHas('BpbItem', function($q){
            $q->where('status', 1);
        })
        ->distinct('id')->pluck('bpb.doc_no','bpb.id');
        return $result;
    }

    public function export(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new BpbExport($request->get('doc_no'),$request->get('location_id'), $request->get('department_id'), $request->get('start_date'), $request->get('end_date')), 'Report-BPB-'.$date.'.xlsx');
    }

}
