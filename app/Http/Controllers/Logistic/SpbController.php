<?php

namespace App\Http\Controllers\Logistic;

use App\Models\Lpb;
use App\Models\Spb;
use App\Models\SpbKoli;
use App\Models\SpbHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use App\Mail\SendMailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Vinkla\Hashids\Facades\Hashids;
use App\Models\Notification;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Carbon\Carbon;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Auth;
use PDF;

use Rap2hpoutre\FastExcel\FastExcel;
use Box\Spout\Writer\Style\StyleBuilder;

class SpbController extends Controller
{

    /**
     * Display a listing of User.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }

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

        return view('logistic.spb.index',compact('location'));
    }

    public function datatables()
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }

        if(isAdministratorCompany() || isLocationAdministrator()){
            $result = DB::table('spb')
            ->select('spb.*','users.name AS created')
            ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
            ->leftJoin('users', 'users.id', '=', 'spb.created_by')
            ->where('locations.company_id', Auth::user()->company_id)
            ->orderBy('spb.created_at', 'DESC');
        }elseif(isAdministratorLocation()){
            $result = DB::table('spb')
            ->select('spb.*','users.name AS created')
            ->leftJoin('users', 'users.id', '=', 'spb.created_by')
            ->where('spb.location_id', Auth::user()->location_id)
            ->orderBy('spb.updated_at', 'DESC');
        }
        else{
            $result = DB::table('spb')
            ->select('spb.*','users.name AS created')
            ->leftJoin('users', 'users.id', '=', 'spb.created_by')
            ->orderBy('spb.updated_at', 'DESC');
        }


       return  DataTables::of($result)
        ->addColumn('action', function ($result) {
            $url_revision = "<a href='".route('logistic.spb.revision', ['id' => Hashids::encode($result->id)])."' title='Revision' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil-alt icon-lg'></span> </a>";
            $url_edit = "<a href='".route('logistic.spb.edit', ['id' => Hashids::encode($result->id)])."' title='".trans('app.edit_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";
            $url_view = "<a href='".route('logistic.spb.show', ['id' => Hashids::encode($result->id)])."' title='".trans('app.show_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";
            $url_delete = "<form class='delete' action='".route('logistic.spb.delete', ['id' => $result->id])."' method='POST'>
                                ".csrf_field()."
                                <button class='btn btn-outline text-danger' title='".trans('app.delete_title')."' data-toggle='tooltip'><i class='ti-trash icon-lg'></i></button>
                            </form>";
            $url_rollback = "<form class='delete' action='".route('logistic.spb.delete', ['id' => $result->id])."' method='POST'>
                            ".csrf_field()."
                            <button class='btn btn-outline text-danger' title='Kembalikan ke LPB' data-toggle='tooltip'><i class='ti-back-left icon-lg'></i></button>
                        </form>";
            if($result->status==0){
                return '<div class="btn-group">'.$url_edit .$url_view .$url_delete.'</div>';
            }elseif($result->status==1){
                return '<div class="btn-group">'.$url_view .$url_rollback.$url_revision.'</div>';
            }else{
                return '<div class="btn-group">'.$url_view.'</div>';
            }
        })
        ->editColumn('status', function ($result) {
            return getStatusSPB($result->status);
        })
        ->editColumn('created_at', function ($result) {
            return $result->created_at  ? with(new Carbon($result->created_at ))->format('d/m/Y H:i:s' ) : '';
        })
        ->rawColumns(['action', 'status','payment_amount'])
        ->make(true);

    }

    public function list()
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }
        return view('logistic.spb.list');
    }

    public function listDatatables()
    {
        if(isAdministrator() || isAdmin()){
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

        if (isAdministratorCompany() || isLocationAdministrator() ||  isEmployeeAdministrator()) {
            $result = DB::table('lpb')
            ->select('lpb.*', 'po.doc_no AS po_no', 'departments.name AS department', 'purchase_requisitions.doc_no AS pr_no','purchase_requisitions.dpm_no AS dpm_no',
            'suppliers.name AS supplier'
            )
            ->leftJoin('po', 'po.id', '=', 'lpb.po_id')
            ->leftJoin('purchase_requisitions', 'po.purchase_id', '=', 'purchase_requisitions.id')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
            ->leftJoin('locations', 'locations.id', '=', 'purchase_requisitions.location_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
            ->where('locations.company_id', Auth::user()->company_id)
            ->where('lpb.status', 1)
            ->where('lpb.spb_status', 0)
            ->orderBy('lpb.created_at', 'DESC')
            ->get();
        }elseif(isAdministratorLocation()){
            $result = DB::table('lpb')
            ->select('lpb.*','po.doc_no AS po_no',
            'departments.name AS department',
            'purchase_requisitions.doc_no AS pr_no','purchase_requisitions.dpm_no AS dpm_no',
            'suppliers.name AS supplier'
            )
            ->leftJoin('po', 'po.id', '=', 'lpb.po_id')
            ->leftJoin('purchase_requisitions', 'po.purchase_id', '=', 'purchase_requisitions.id')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
            ->where('purchase_requisitions.location_id', Auth::user()->location_id)
            ->where('lpb.status', 1)
            ->where('lpb.spb_status', 0)
            ->orderBy('lpb.created_at', 'DESC')
            ->get();
        }
        else{
            $result = DB::table('lpb')
            ->select('lpb.*','po.doc_no AS po_no','departments.name AS department', 'purchase_requisitions.doc_no AS pr_no','purchase_requisitions.dpm_no AS dpm_no',
            'suppliers.name AS supplier'
            )
            ->leftJoin('po', 'po.id', '=', 'lpb.po_id')
            ->leftJoin('purchase_requisitions', 'po.purchase_id', '=', 'purchase_requisitions.id')
            ->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
            ->where('lpb.status', 1)
            ->where('lpb.spb_status', 0)
            ->orderBy('lpb.created_at', 'DESC')
            ->get();
        }

       return  DataTables::of($result)
        ->make(true);
    }

    /**
     * Show the form for creating new User.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {


        $lpb = DB::table('lpb')
        ->select('lpb.*', 'po.doc_no AS po_no',
        'locations.name AS location', 
        'locations.id AS locationID', 
        'locations.alias AS locationCode', 
        'companies.alias AS companyCode', 
        'companies.name AS companyName', 
        'companies.id AS companyID',
        'suppliers.id AS supplierID',
        'suppliers.name AS supplier',
        'supplier_contacts.name AS supplierPIC', 
        'supplier_contacts.name AS supplierPICID',
        'supplier_contacts.telp AS supplierTelp'
        )
        ->leftJoin('po', 'po.id', '=', 'lpb.po_id')
        ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
        ->leftJoin('supplier_contacts', 'supplier_contacts.id', '=', 'po.supplier_contact_id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('locations', 'purchase_requisitions.location_id', '=', 'locations.id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->whereIn('lpb.id', $request->lpb_id)
        ->orderBy('lpb.doc_no', 'ASC')
        ->get();

        $companyCode = [];
        foreach($lpb as $item){
            $companyCode []= $item->companyCode;
        }

        if(count(array_unique( $companyCode )) === 1){
            $lpb_id = implode(',',$request->lpb_id);
            $ekspedisi  = DB::table('expeditions')->pluck('name','id')->prepend('Pilih Ekspedisi', '');
            $operator   = DB::table('spb_operators')->pluck('name','id')->prepend('Choose something…', '');
            $type_spb = array('SPB Cargo','SPB Vendor','SPB Vendor-Cargo','SPB Hand Carry');
            $type     = [];

            foreach($type_spb as $val){
                $type[$val]= $val;
            }
            return view('logistic.spb.create', compact('lpb','ekspedisi','lpb_id','type','operator'));
        }
        else{
            return redirect()->back()->withErrors(['error' => 'Perusahaan yang dipilih berbeda']);
        }
    }


    public function add(Request $request)
    {
        $lpbID = $request->id;
        $lpb_array = explode(',',$request->lpb_id);
        
        $lpb_id = array_diff( $lpb_array , [$lpbID]);

        $lpb = DB::table('lpb')
        ->select('lpb.*', 'po.doc_no AS po_no','locations.name AS location', 'locations.id AS locationID', 'locations.alias AS locationCode', 'companies.alias AS companyCode', 'companies.name AS companyName', 'companies.id AS companyID',
        'suppliers.id AS supplierID','suppliers.name AS supplier', 'supplier_contacts.name AS supplierPIC', 'supplier_contacts.name AS supplierPICID','supplier_contacts.telp AS supplierTelp'
        )
        ->leftJoin('po', 'po.id', '=', 'lpb.po_id')
        ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
        ->leftJoin('supplier_contacts', 'supplier_contacts.id', '=', 'po.supplier_contact_id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('locations', 'purchase_requisitions.location_id', '=', 'locations.id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->whereIn('lpb.id', $lpb_id)
        ->orderBy('lpb.doc_no', 'ASC')
        ->get();

        $lpb_id = implode(',',$lpb_id);


        $ekspedisi  = DB::table('expeditions')->pluck('name','id')->prepend('Pilih Ekspedisi', '');
        $operator   = DB::table('spb_operators')->pluck('name','id')->prepend('Choose something…', '');

        $type_spb = array('SPB Cargo','SPB Vendor','SPB Vendor-Cargo','SPB Hand Carry');
        $type     = [];

        foreach($type_spb as $val){
            $type[$val]= $val;
        }

        return view('logistic.spb.create', compact('lpb','ekspedisi','lpb_id','type','operator'));
    }

    /**
     * Store a newly created User in storage.
     *
     * @param  \App\Http\Requests\StoreUsersRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }
        if ($request->get('status')==1) {
            $increment = DB::table('spb')
            ->whereYear("publish", date('Y'))
            ->where('location_id', $request->get('locationID'))
            ->where('status','!=', 0)
            ->count();

            $num = sprintf("%'.05d", $increment + 1) ;
            $no_spb = "SPB-". $request->get('companyCode')."-". $request->get('locationCode')."-".date('my')."-".$num;
            $data['status']    = 1;
            $data['publish']   = date('Y-m-d');

        }else{
            $no_spb = "SPB-". $request->get('companyCode')."-". $request->get('locationCode')."-".date('my')."-DRAFT";
            $data['status']        = 0;
            $dataHistory['jenis']  = 'draft';
        }

        $data['delivered_by']           = $request->get('delivered_by');
        $data['delivered_pic']          = $request->get('delivered_pic');
        $data['delivered_pic_telp']     = $request->get('delivered_pic_telp');
        $data['received_pic']           = $request->get('received_pic');
        $data['received_pic_telp']      = $request->get('received_pic_telp');
        $data['doc_no']                 = $no_spb;
        $data['notes']                  = $request->get('notes');
        $data['location_id']            = $request->get('locationID');
        $data['lpb_id']                 = $request->get('lpbID');
        $data['type']                   = $request->get('tipe');
        $data['operator']               = $request->get('operator_name');
        $data['operator_sign']          = $request->get('operator_sign');
        $data['checker']                = $request->get('checker_name');
        $data['checker_sign']           = $request->get('checker_sign');
        $data['created_by']             = Auth::user()->id;

        // DB::beginTransaction();

        // try {

            $spb = Spb::create($data);

            $product = $request->get('lpb_item_id');

            for($i=0;$i < count($product);$i++) {
                $lpb_item_id    = $request->get('lpb_item_id')[$i];
                $koli           = $request->get('no_koli_'.$lpb_item_id);
                $dataSPBKoli  = [];
                for ($r=0;$r < count($koli);$r++){
                    $dataSPBKoli [] = [
                        'spb_item_id'            => $request->get('lpb_item_id')[$i],
                        'no'                     => $request->get('no_koli_'.$lpb_item_id)[$r],
                        'qty'                    => $request->get('qty_koli_'.$lpb_item_id)[$r],
                        'spb_id'                 => $spb->id,
                        'lpb_id'                 => $request->get('lpb_spb_id')[$i],
                        'pr_item_id'             => $request->get('pr_item_id')[$i],
                        'annotation'             => $request->get('annotation')[$i],
                        'uuid'                   => Str::uuid()
                    ];
                }
                SpbKoli::insert($dataSPBKoli);
            }

            $lpb_id        = $request->get('lpbID');
            \DB::update("UPDATE lpb SET spb_status = 1 WHERE id IN ($lpb_id)");

            $dataHistory['spb_id'] = $spb->id;
            $dataHistory['user_id'] = Auth::user()->id;
            $history = SpbHistory::create($dataHistory);

            // DB::commit();

            if ($request->get('tipe') == 'SPB Vendor' || $request->get('tipe') == 'SPB Vendor-Cargo') {

                $supplier    = getSupplierByLPB($request->get('lpbID'));
                if($supplier->supplierEmail != NULL || $supplier->email != '' ){
                    if ($request->get('status')==1 && config('app.mail_status')=='on') {
                            $this->sendEmail($spb->id,$request->get('tipe'));
                    }
                    return redirect()->route('logistic.spb.show',['id' => Hashids::encode($spb->id)])->with(['success' => 'Input Data Berhasil!']);
                }else{
                    return redirect()->route('logistic.spb.show',['id' => Hashids::encode($spb->id)])->with(['success' => 'SPB Berhasil di input, namun email tidak berhasil dikirim ke vendor karena alamat email tidak valid!']);
                }
            }else{
                return redirect()->route('logistic.spb.show',['id' => Hashids::encode($spb->id)])->with(['success' => 'Input Data Berhasil!']);
            }

        // } catch (\Exception $e) {

        //     DB::rollback();
        //     return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        // }

    }

    public function sendEmail($id,$type){

        $spb         = Spb::getByID($id);
        $spb_items   = Spb::getProductItem($id);
        $supplier    = getSupplierByLPB($spb->lpb_id);

        $data['spb'] = $spb;
        $data['spb_items'] = $spb_items;
        $data['supplier']  = $supplier;

        $pdf = PDF::loadView('logistic.spb.pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        $msgData = array(
            'title'         => 'Informasi SPB',
            'no_spb'        => $spb->doc_no,
            'operatorName'  => $spb->operator,
            'vendorName'    => $supplier->name,
            'vendorPIC'     => $supplier->supplierPIC,
            'email'         => $supplier->supplierEmail,
            'companyName'   => $spb->companyName,
            'companyCode'   => $spb->companyCode,
            'locationName'  => $spb->locationName,
        );

        try {
            Mail::send('emails.spb', $msgData, function ($message) use ($msgData,$pdf) {
                $message->to($msgData['email'], $msgData['vendorName'])
                ->cc($msgData['email_cc'])
                ->subject('Informasi '.  $msgData['no_spb'])
                ->attachData($pdf->output(), $msgData['no_spb'].".pdf");
            });
        } catch (Exception $ex) {
            return "We've got errors!";
        }

    }




    public function show($id)
    {

        $id = Hashids::decode($id);

        $spb         = Spb::getByID($id['0']);
        $spb_items   = Spb::getProductItem($id['0']);
        $spb_history = Spb::getHistory($id['0']);
        $supplier  = getSupplierByLPB($spb->lpb_id);
        $location = explode('-',$spb->doc_no);
        return view('logistic.spb.show', compact('spb', 'spb_items','spb_history','supplier'));
    }

    /**
     * Show the form for editing User.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }

        $id = Hashids::decode($id);

        $spb        = Spb::getByID($id['0']);
        $ekspedisi = DB::table('expeditions')->pluck('name','id')->prepend('Pilih Ekspedisi', '');
        $lpbID = explode(',',$spb->lpb_id);

        $lpb = DB::table('lpb')
        ->select('lpb.*', 'po.doc_no AS po_no','locations.name AS location', 'locations.alias AS locationCode', 'companies.alias AS companyCode', 'companies.id AS companyID')
        ->leftJoin('po', 'po.id', '=', 'lpb.po_id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('locations', 'purchase_requisitions.location_id', '=', 'locations.id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->whereIn('lpb.id', $lpbID)
        ->get();
        $operator   = DB::table('spb_operators')->pluck('name','name')->prepend('Choose something…', '');

        $type_spb = array('SPB Cargo','SPB Vendor-Cargo','SPB Vendor');
        $type = [];

        foreach($type_spb as $val){
            $type[$val]= $val;
        }

        return view('logistic.spb.edit', compact('spb','lpb','ekspedisi','type','operator'));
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
        if (! Gate::allows('spb')) {
            return abort(401);
        }

        $spb = Spb::findOrFail($id);

        $data = $request->all();

        if ($request->get('status')==1) {

            $increment = DB::table('spb')
            ->whereYear("publish", date('Y'))
            ->where('location_id', $request->get('location_id'))
            ->where('status','!=', 0)
            ->count();
            $num = sprintf("%'.05d", $increment + 1) ;
            $doc_no     = explode('-',$spb->doc_no);
            $location   = $doc_no['2'];
            $company    = $doc_no['1'];
            $no_spb = "SPB-".$company."-".$location."-".date('my')."-".$num;
            $data['doc_no']    = $no_spb;
            $data['status']    = 1;
            $data['publish']   = date('Y-m-d');
        }else{
            $data['status']        = 0;
            $dataHistory['jenis']  = 'draft';
        }

        $data['delivered_by']           = $request->get('delivered_by');
        $data['delivered_pic']          = $request->get('delivered_pic');
        $data['delivered_pic_telp']     = $request->get('delivered_pic_telp');
        $data['received_pic']           = $request->get('received_pic');
        $data['received_pic_telp']      = $request->get('received_pic_telp');
        $data['notes']                  = $request->get('notes');
        $data['type']                   = $request->get('tipe');
        $data['operator']               = $request->get('operator');
        $data['operator_sign']          = $request->get('operator_sign');
        $data['checker']                = $request->get('checker');
        $data['checker_sign']           = $request->get('checker_sign');
        $data['updated_by']             = Auth::user()->id;

        $spb->update($data);

        $ids         = [];
        $annotation  = [];

        $product = $request->get('lpb_spb_id');
        for($i=0;$i < count($product);$i++) {

            $ids[]          = $request->get('lpb_item_id')[$i];
            $annotation[]   = "WHEN lpb_item_id = {$request->get('lpb_item_id')[$i]} THEN '".$request->get('annotation')[$i]."'";

            $lpb_item_id = $request->get('lpb_item_id')[$i];

            $koli = $request->get('id_koli_'.$lpb_item_id);
            $idKoli=[];
            $no    =[];
            $qty   =[];
            for($r=0;$r < count($koli);$r++){
                $idKoli[]   = $request->get('id_koli_'.$lpb_item_id)[$r];
                $no[]       = "WHEN id = {$request->get('id_koli_'.$lpb_item_id)[$r]} THEN ".$request->get('no_koli_'.$lpb_item_id)[$r];
                $qty[]      = "WHEN id = {$request->get('id_koli_'.$lpb_item_id)[$r]} THEN ".$request->get('qty_koli_'.$lpb_item_id)[$r];
            }
            $idKoli    = implode(',', $idKoli);
            $no  = implode(' ', $no);
            $qty = implode(' ', $qty);

            \DB::update("UPDATE spb_kolis SET no = CASE {$no} END, qty = CASE {$qty} END WHERE id in ({$idKoli})");

            $dataSPBKoli  = [];
            for($r=0;$r < count($koli);$r++){
                $dataSPBKoli [] = [
                    'spb_item_id'  => $lpb_item_id,
                    'no'           => $request->get('no_koli_'.$lpb_item_id)[$r],
                    'qty'          => $request->get('qty_koli_'.$lpb_item_id)[$r],
                    'status_insurance_cargo' => 0,
                    'status_insurance_unit'  => 0,
                    'qty_parsial'            => 0,
                    'bpb_status'             => 0,
                    'spb_id'                 => $spb->id,
                    'lpb_id'                 => $request->get('lpb_id')[$i],
                    'annotation'             => $request->get('annotation')[$i],
                ];
            }
            // SpbKoli::insert($dataSPBKoli);
        }

        $ids           = implode(',', $ids);

        $dataHistory['spb_id']   = $spb->id;
        $dataHistory['user_id']  = Auth::user()->id;
        $spb_history = SpbHistory::create($dataHistory);
        return redirect()->route('logistic.spb.show',['id' => Hashids::encode($spb->id)])->with(['success' => 'Edit Data Berhasil!']);

    }


    public function publish(Request $request, $id)
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }

        $spb = Spb::findOrFail($id);

        $data = $request->all();

        $increment = DB::table('spb')
        ->whereDate("publish", Carbon::today()->toDateString())
        ->where('location_id', $request->get('location_id'))
        ->where('status','!=', 0)
        ->get();
        $num = sprintf("%'.05d", count($increment) + 1) ;

        $doc_no     = explode('-',$spb->doc_no);
        $location   = $doc_no['2'];
        $company    = $doc_no['1'];
        $no_spb = "SPB-".$company."-".$location."-".date('dmy')."-".$num;
        $data['doc_no']    = $no_spb;
        $data['status']    = 1;
        $data['publish']   = date('Y-m-d');
        $data['updated_by']  = Auth::user()->id;

        $spb->update($data);

        $dataHistory['spb_id']   = $spb->id;
        $dataHistory['user_id'] = Auth::user()->id;
        $spb_history = SpbHistory::create($dataHistory);

        if ($request->get('tipe') == 'SPB Vendor' || $request->get('tipe') == 'SPB Vendor-Cargo') {

            $supplier    = getSupplierByLPB($spb->lpb_id);

            if($supplier->email != NULL || $supplier->email != '' ){
                if (config('app.mail_status')=='on') {
                     $this->sendEmail($spb->id,$request->get('tipe'));
                }
                return redirect()->route('logistic.spb.show',['id' => Hashids::encode($spb->id)])->with(['success' => 'Input Data Berhasil!']);
            }else{
                return redirect()->route('logistic.spb.show',['id' => Hashids::encode($spb->id)])->with(['success' => 'SPB Berhasil di input, namun email tidak berhasil dikirim ke vendor karena alamat email tidak valid!']);
            }
        }else{
            return redirect()->route('logistic.spb.show',['id' => Hashids::encode($spb->id)])->with(['success' => 'Input Data Berhasil!']);
        }

    }


    public function revision($id)
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }

        $id = Hashids::decode($id);

        $spb        = Spb::getByID($id['0']);
        $ekspedisi = DB::table('expeditions')->pluck('name','id')->prepend('Pilih Ekspedisi', '');
        $lpbID = explode(',',$spb->lpb_id);

        $lpb = DB::table('lpb')
        ->select('lpb.*', 'po.doc_no AS po_no','locations.name AS location', 'locations.alias AS locationCode', 'companies.alias AS companyCode', 'companies.id AS companyID')
        ->leftJoin('po', 'po.id', '=', 'lpb.po_id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('locations', 'purchase_requisitions.location_id', '=', 'locations.id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->whereIn('lpb.id', $lpbID)
        ->get();

        $type_spb = array('SPB Cargo','SPB Vendor-Cargo','SPB Vendor','SPB Hand Carry');
        $type = [];

        foreach($type_spb as $val){
            $type[$val]= $val;
        }
        $operator   = DB::table('spb_operators')->pluck('name','name')->prepend('Choose something…', '');

        return view('logistic.spb.revision', compact('spb','lpb','ekspedisi','type','operator'));
    }

    public function revision_update(Request $request, $id)
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }

        $spb = Spb::findOrFail($id);

        $data['delivered_by']           = $request->get('delivered_by');
        $data['delivered_pic']          = $request->get('delivered_pic');
        $data['delivered_pic_telp']     = $request->get('delivered_pic_telp');
        $data['received_pic']           = $request->get('received_pic');
        $data['received_pic_telp']      = $request->get('received_pic_telp');
        $data['notes']                  = $request->get('notes');
        $data['type']                   = $request->get('tipe');
        $data['operator']               = $request->get('operator');
        $data['operator_sign']          = $request->get('operator_sign');
        $data['checker']                = $request->get('checker');
        $data['checker_sign']           = $request->get('checker_sign');
        $data['updated_by']             = Auth::user()->id;

        $spb->update($data);

        $ids         = [];
        $annotation  = [];

        $product = $request->get('lpb_spb_id');
        for($i=0;$i < count($product);$i++) {

            $ids[]          = $request->get('lpb_item_id')[$i];
            $annotation[]   = "WHEN lpb_item_id = {$request->get('lpb_item_id')[$i]} THEN '".$request->get('annotation')[$i]."'";

            $lpb_item_id = $request->get('lpb_item_id')[$i];

            $koli = $request->get('id_koli_'.$lpb_item_id);

            $idKoli=[];
            $no    =[];
            $qty   =[];
            for($r=0;$r < count($koli);$r++){
                $idKoli[]   = $request->get('id_koli_'.$lpb_item_id)[$r];
                $no[]       = "WHEN id = {$request->get('id_koli_'.$lpb_item_id)[$r]} THEN ".$request->get('no_koli_'.$lpb_item_id)[$r];
                $qty[]      = "WHEN id = {$request->get('id_koli_'.$lpb_item_id)[$r]} THEN ".$request->get('qty_koli_'.$lpb_item_id)[$r];
            }
            $idKoli    = implode(',', $idKoli);
            $no  = implode(' ', $no);
            $qty = implode(' ', $qty);

            \DB::update("UPDATE spb_kolis SET no = CASE {$no} END, qty = CASE {$qty} END WHERE id in ({$idKoli})");

            // $dataSPBKoli  = [];
            // for($r=0;$r < count($koli);$r++){
            //     $dataSPBKoli [] = [
            //         'spb_item_id'  => $lpb_item_id,
            //         'no'           => $request->get('no_koli_'.$lpb_item_id)[$r],
            //         'qty'          => $request->get('qty_koli_'.$lpb_item_id)[$r],
            //         'status_insurance_cargo' => 0,
            //         'status_insurance_unit'  => 0,
            //         'qty_parsial'            => 0,
            //         'bpb_status'             => 0,
            //         'spb_id'                 => $spb->id,
            //         'lpb_id'                 => $request->get('lpb_id')[$i],
            //         'annotation'             => $request->get('annotation')[$i],
            //     ];
            // }
            // SpbKoli::insert($dataSPBKoli);
        }


        $dataHistory['spb_id']   = $spb->id;
        $dataHistory['user_id']  = Auth::user()->id;
        SpbHistory::create($dataHistory);

        return redirect()->route('logistic.spb.show',['id' => Hashids::encode($spb->id)])->with(['success' => 'Edit Data Berhasil!']);

    }

    public function delete(Request $request)
    {

        if (! Gate::allows('spb')) {
            return abort(401);
        }
        $spb      = Spb::findOrFail($request->id);
        $lpb      = explode(',',$spb->lpb_id);


        for($i=0;$i < count($lpb);$i++) {
            $ids[]    = $lpb[$i];
            $cases[]  = "WHEN id = {$lpb[$i]} THEN 0";
        }
        $ids        = implode(',', $ids);
        $cases      = implode(' ', $cases);

        \DB::update("UPDATE lpb SET spb_status = CASE {$cases} END WHERE id in ({$ids})");
        $spb->delete();

        return redirect()->route('logistic.spb.index')->with(['success' => 'Delete Data Berhasil!']);

    }


    public function search(Request $request)
    {
        if (! Gate::allows('spb')) {
            return abort(401);
        }
        $data = $request->all();
        $search = "Cari Berdasarkan: ";

        if($request->input('type')){
            $search .= "<strong> Tipe: </strong>".$request->input('type');
            $type = $request->input('type');
        }else{
            $type = "";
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


        $query = DB::table('spb')
        ->select('spb.*','users.name AS created')
        ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
        ->leftJoin('users', 'users.id', '=', 'spb.created_by')
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('spb.location_id',$data['location_id']);
        })
        ->when(!empty($data['type']), function ($query) use ($data) {
            return $query->where('spb.type',$data['type']);
        })
        ->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('spb.created_at', [$start , $end]);
            }else{
                return $query->where('spb.created_at', $data['start_date']);
            }
        })
        ->orderBy('spb.created_at','DESC')
        ->paginate(25);

        $spb = $query->appends(array(
            'type'          => $type,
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

        return view('logistic.spb.search', compact('spb','location', 'search'));
    }


    public function print($id, $type)
    {

        $id = Hashids::decode($id);

        $spb         = Spb::getByID($id['0']);
        $spb_items   = Spb::getProductItem($id['0']);
        $supplier    = getSupplierByLPB($id['0']);

        $supplier = getSupplierByLPB($spb->lpb_id);
        $location = explode('-',$spb->doc_no);

        $data['spb'] = $spb;
        $data['spb_items'] = $spb_items;
        $data['supplier'] =  $supplier;
      
        $pdf = PDF::loadView('logistic.spb.pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download($spb->doc_no.'.pdf');

    }



    public function export(Request $request)
    {

        $data = $request->all();

        $query = DB::table('spb_kolis')
	    ->select('spb_kolis.id AS idKoli', 'spb_kolis.no AS noKoli', 'spb_kolis.qty AS qtyKoli', 'spb_kolis.annotation',
        'suppliers.name AS supplier',
        'po.doc_no AS noPO',
        'purchase_requisitions.dpm_no AS noDPM',
        'lpb.doc_no AS noLPB',
        'lpb_items.qty AS qty',
        'po_items.price as price',
        'master_item_products.name AS product', 'master_item_products.id AS productID',
        'departments.name AS department', 'po_items.specification',
        'suppliers.id AS supplierID',
        'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber',
        'master_item_brands.name AS productBrand',  'po_items.measure', 'spb.*', 'users.name AS created', 'expeditions.name AS expedition')
        ->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
        ->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
        ->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
        ->leftJoin('lpb', 'lpb_items.lpb_id', '=', 'lpb.id')
        ->leftJoin('po', 'po_items.po_id', '=', 'po.id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
        ->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
        ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
        ->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
        ->leftJoin('spb', 'spb.id', '=', 'spb_kolis.spb_id')
 	    ->leftJoin('users', 'users.id', '=', 'spb.created_by')
 	    ->leftJoin('expeditions', 'expeditions.id', '=', 'spb.delivered_by')
	  
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('spb.location_id',$data['location_id']);
        })
        ->when(!empty($data['type']), function ($query) use ($data) {
            return $query->where('spb.type',$data['type']);
        })
        ->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('spb.created_at', [$start , $end]);
            }else{
                return $query->where('spb.created_at', $data['start_date']);
            }
        })
        ->orderBy('spb.doc_no','ASC')
        ->orderBy(DB::raw('LENGTH(spb_kolis.no::text), spb_kolis.no'))
	    ->get();
        if( $query->isEmpty() ){
            return redirect()->route('logistic.spb.index')->with(['error' => 'Tidak terdapat data untuk di Export']);
        }else{

            $style = (new StyleBuilder())
            ->setFontBold()
            ->build();

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="your_name.xls"');
            header('Cache-Control: max-age=0');
            return (new FastExcel($query))->headerStyle($style)->download('REPORT-SPB-'.date('d-m-Y').'.xlsx', function ($data) {
                return [
                    'Nomor DPM'         => $data->noDPM,
                    'Nomor PO'          => $data->noPO,
		            'Nomor LPB'	        => $data->noLPB,
                    'Nomor SPB'         => $data->doc_no,
                    'Jenis SPB'         => $data->type,
                    'Nama Ekspedisi'    => $data->expedition,
                    'Supplier'          => $data->supplier,
                    'Dibuat'            => $data->created,
                    'Tanggal Input'     => dateTextMySQL2ID($data->created_at),
		            'Kode Barang'       => $data->productCode,
	                'Nama Barang'       => $data->product,
                    'Spesifikasi'       => $data->specification,
                    'Merek'             => $data->productBrand,
                    'Quantity'          => $data->qty,
                    'Satuan'            => $data->measure,
                    'No Koli'     	    => $data->noKoli,
                    'Kapal/Departemen'  => $data->department,
                    'Catatan' 	    => $data->annotation
                ];
            });
        }

    }



    public function getSpb(Request $request)
    {
        if ($request->has('q')) {
            $data = Spb::search($request->q)
                ->where('status',2)
                ->get();
            $result = array();
            foreach ($data as $val) {
                $result[] = array('id' => $val->id, 'doc_no' =>$val->doc_no);
            }
            return response()->json($result);
        }
    }

    public function getSpbBpb(Request $request)
    {
        if ($request->has('q')) {
            $data = Spb::search($request->q)
                ->where('status',1)
                ->get();
            $result = array();
            foreach ($data as $val) {
                $result[] = array('id' => $val->id, 'doc_no' =>$val->doc_no);
            }
            return response()->json($result);
        }
    }


    public function getJs($id,$qty,$i)
    {
        $id  = $id;
        $i  = $i;
        $qty = $qty;
        return view('logistic.spb.js', compact('id','qty','i'));

    }

    public function popup($id)
    {
        $id = Hashids::decode($id);

        $spb = Spb::getByID($id['0']);
        $ids = explode(',',$spb->lpb_id);
        $lpb = getLPBbySPBID ($ids);
        return view('logistic.spb.popup', compact('lpb','spb'))->renderSections()['content'];

    }


}
