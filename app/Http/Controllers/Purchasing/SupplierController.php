<?php

namespace App\Http\Controllers\Purchasing;

use App\Models\Supplier;
use App\Models\SupplierContact;
use App\Models\PaymentTerm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\SupplierExport;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SupplierImport;

use Auth;
use File;

class SupplierController extends Controller
{
    /**
     * Display a listing of Items.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! Gate::allows('supplier')) {
            return abort(401);
        }
        return view('purchase.supplier.index');
    }

    public function datatables()
    {
        if (! Gate::allows('supplier')) {
            return abort(401);
        }
        $result = DB::table('suppliers')
        ->select('suppliers.*')
        ->whereIn('status',[0,1])
        ->orderBy('name','ASC');
        

       return  DataTables::of($result)
        ->addColumn('action', function ($result) {
            $url_edit = "<a href='".route('purchasing.suppliers.edit', ['id' => Hashids::encode($result->id)])."' title='".trans('app.edit_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";  
            $url_delete = "<form class='delete' action='".route('purchasing.suppliers.delete', ['id' => $result->id])."' method='POST'>
                                 ".csrf_field()."
                                <button class='btn btn-outline text-danger' title='".trans('app.delete_title')."' data-toggle='tooltip'><i class='ti-trash icon-lg'></i></button>
                            </form>";
            $url_block = "<a data-id='$result->id' data-toggle='modal' data-target='#modalBlock' title='Blacklist Supplier' class='btn btn-outline'><span class='ti-power-off icon-lg'></span> </a>";  

            return
                '<div class="btn-group">'
                    .$url_edit. $url_block .$url_delete.
                '</div>';
        }) 
        ->editColumn('status', function ($result){
            if($result->is_ppn==1){
                $ppn = "<span class='badge badge-info'>PPN</span>";
            }else{
                $ppn =  "<span class='badge badge-info'>Non PPN</span>";
            }
            if($result->status==1){
                $status =  "<span class='badge badge-success'>Aktif</span>";
            }else{
                $status =  "<span class='badge badge-danger'>Non Aktif</span>";
            }
            return $ppn." ".$status;
        })
        ->addColumn('block', function ($result){
            if($result->is_block==1){
                return "<span class='badge badge-danger'>Blacklist</span> <br><small>".$result->block_reason."</small>" ;
            }else{
                return "-";
            }
        })
        ->editColumn('updated_at', function ($result) {
            return $result->updated_at ? with(new Carbon($result->updated_at))->format('m/d/Y') : '';
        })
        ->rawColumns(['action', 'status','block'])
        ->make(true);

    }

    /**
     * Show the form for creating new Items.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Gate::allows('supplier')) {
            return abort(401);
        }
        $category  = DB::table('master_items')->get()->pluck('name', 'id')->prepend('Choose something…', '');
        $payment_term   = DB::table('payment_terms')->get()->pluck('name', 'id')->prepend('Choose something…', '');

        return view('purchase.supplier.create', compact('category','payment_term'));
    }

    /**
     * Store a newly created Items in storage.
     *
     * @param  \App\Http\Requests\StoreItemssRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (! Gate::allows('supplier')) {
            return abort(401);
        }

        $data = $request->all();
        if($request->get('status')){
            $data['status'] = 1;
        }else{
            $data['status'] = 0;
        }
        if($request->get('is_ppn')){
            $data['is_ppn'] = 1;
        }else{
            $data['is_ppn'] = 0;
        }
        $data['created_by'] = Auth::user()->id;
        $supplier =  Supplier::create($data);

        if($request->get('picName')){
            $picName = $request->get('picName');
            $pic = [];
            for($i=0;$i < count($picName);$i++) {
                $pic[] = [
                    'supplier_id'   => $supplier->id,
                    'title'         =>  $request->get('pic_Title')[$i],
                    'name'          =>  $request->get('picName')[$i],
                    'telp'          =>  $request->get('picTelp')[$i],
                    'email'         =>  $request->get('picEmail')[$i],
                ];
            }
            SupplierContact::insert($pic);
        }

        return redirect()->route('purchasing.suppliers.index')->with(['success' => 'Add was successful!']);
    }


    /**
     * Show the form for editing Items.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (! Gate::allows('supplier')) {
            return abort(401);
        }
        $category   = DB::table('master_items')->get()->pluck('name', 'id');
        $payment_term   = DB::table('payment_terms')->get()->pluck('name', 'id')->prepend('Choose something…', '');
       
        $id = Hashids::decode($id);

        $supplier = Supplier::findOrFail($id['0']);
        $pic = SupplierContact::where('supplier_id', $id['0'])->get();
       
        $title = array('Bapak','Ibu','Bapak/Ibu','Sir','Madam','Sir/Madam');
        $picTitle = [];
        foreach($title as $val){
            $picTitle[$val]= $val;
        }
        return view('purchase.supplier.edit', compact('category','supplier','payment_term','pic','picTitle'));
    }

    /**
     * Update Items in storage.
     *
     * @param  \App\Http\Requests\  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (! Gate::allows('supplier')) {
            return abort(401);
        }
        $data = $request->all();
        if($request->get('status')){
            $data['status'] = 1;
        }else{
            $data['status'] = 0;
        }
        if($request->get('is_ppn')){
            $data['is_ppn'] = 1;
        }else{
            $data['is_ppn'] = 0;
        }
        $data['updated_by'] = Auth::user()->id;
        $supplier =  Supplier::findOrFail($id);
        $supplier->update($data);

        if($request->get('picID')){
            $picID = $request->get('picID');
            $pic = [];
            for($i=0;$i < count($picID);$i++) {
                $ids[]      = $request->get('picID')[$i];
                $name[]     = "WHEN id = {$request->get('picID')[$i]} THEN '".$request->get('picName')[$i]."'";
                $telp[]     = "WHEN id = {$request->get('picID')[$i]} THEN '".$request->get('picTelp')[$i]."'";
                $email[]    = "WHEN id = {$request->get('picID')[$i]} THEN '".$request->get('picEmail')[$i]."'";
                $title[]    = "WHEN id = {$request->get('picID')[$i]} THEN '".$request->get('picTitle')[$i]."'";
            }

            $ids    = implode(',', $ids);
            $name   = implode(' ', $name);
            $telp   = implode(' ', $telp);
            $email  = implode(' ', $email);
            $title  = implode(' ', $title);

            \DB::update("UPDATE supplier_contacts SET name = CASE {$name} END, title = CASE {$title} END, telp = CASE {$telp} END, email = CASE {$email} END WHERE id in ({$ids})");
        }

        if($request->get('pic_Name')){
            $picName = $request->get('pic_Name');
            $pic = [];
            for($i=0;$i < count($picName);$i++) {
                $pic[] = [
                    'supplier_id'   =>  $supplier->id,
                    'title'         =>  $request->get('pic_Title')[$i],
                    'name'          =>  $request->get('pic_Name')[$i],
                    'telp'          =>  $request->get('pic_Telp')[$i],
                    'email'         =>  $request->get('pic_Email')[$i],
                ];
            }
            SupplierContact::insert($pic);
        }

        return redirect()->route('purchasing.suppliers.index')->with(['success' => 'Edit was successful!']);
        
    }

    public function blacklist(Request $request)
    {

        if (! Gate::allows('supplier')) {
            return abort(401);
        }
        
        $data = $request->all();
        $data['is_block'] = 1;
        $data['updated_by'] = Auth::user()->id;
        $items  = Supplier::findOrFail($request->id);
        $items->update($data);
      
        return redirect()->route('purchasing.suppliers.index')->with(['success' => 'Delete was successful!']);

    }


    public function delete(Request $request)
    {

        if (! Gate::allows('supplier')) {
            return abort(401);
        }

        $items  = Supplier::findOrFail($request->id);
        $data['status'] = 3;
        $items->update($data);
      
        return redirect()->route('purchasing.suppliers.index')->with(['success' => 'Delete was successful!']);

    }

    public function remove_pic(Request $request)
    {

        if (! Gate::allows('supplier')) {
            return abort(401);
        }

        $po = DB::table('po')->where('supplier_contact_id',$request->get('id'))->get()->count();

        if ($po > 0) {
            return redirect()->back()
            ->withErrors(['PIC telah digunakan dalam pembuatan PO sebelumnya (PIC GAGAL DIHAPUS)']);
        }else{
            $supplier = SupplierContact::where('id',$request->get('id'));
            $supplier->delete();
            return redirect()->back()->with(['success' => 'Delete Data Berhasil!']);
        }
    }


    public function pic($id)
    {
        if (! Gate::allows('supplier')) {
            return abort(401);
        }
        
        $id = Hashids::decode($id);
        $pic = DB::table('supplier_contacts')
        ->where('supplier_contacts.supplier_id', $id['0'])
        ->get();

        $supplier = Supplier::findOrFail($id['0']);

        return view('purchase.supplier.pic', compact('pic','supplier'));
    }


    public function getCategory($id)
    {   
        $result = DB::table('supplier_categories')
        ->select('master_items.name as category')
        ->leftJoin('master_items', 'master_items.id', '=', 'supplier_categories.category_id')
        ->where('supplier_categories.supplier_id',$id)
        ->get();
        return $result;
    }


    public function getSupplier($pid,$category)
    {
        return Supplier::where('city_id', $pid)
        ->where('category_id', $category)
        ->where('is_block', 0)
        ->pluck('name', 'id');
    }

    public function loadData(Request $request)
    {
        if ($request->has('q')) {
            $data = DB::table('suppliers')
            ->select('suppliers.*')
            ->where('name', 'ilike','%'.$request->q.'%')
            ->where('status',1)
            ->get();
          
            $result = array();    
            foreach ($data as $val) {
                $result[] = array('id' => $val->id, 'name' => $val->name,'is_ppn' => $val->is_ppn,'is_payment' => $val->payment_term);
            }
            return response()->json($result);
        }
    }


    public function getPaymentTerm()
    {
        return PaymentTerm::where('status', 1)->pluck('name', 'id');
    }

    public function getSupplierContactDetail($id)
    {
        $result = SupplierContact::where('id', $id)->first();
        return response()->json($result);
    }

    public function getSupplierContact($supplier_id)
    {
        return SupplierContact::where('supplier_id', $supplier_id)->pluck('name', 'id');
    }
    
    public function export(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new SupplierExport(), 'Report-SupplierData-'.$date.'.xlsx');
    }


    public function import(Request $request){

        if($request->isMethod('get')){
            return view('purchase.supplier.import');
        }else{

            $this->validate($request, array(
                'file'      => 'required'
            ));

            if($request->hasFile('file')){
                $extension = File::extension($request->file->getClientOriginalName());
                if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {

                    $file   = $request->file('file');
                    $userID = Auth::user()->id;

                    try {
                        Excel::import(new SupplierImport(), $file);
                    } catch (\Exception $e) {
                        return redirect()->back()
                        ->withInput($request->input())
                        ->withErrors($e->getMessage());
                    }
                    return redirect()->route('purchasing.suppliers.index')->with(['success' => 'Success inserting the data..']);

                } else {
                    return redirect()->route('purchasing.suppliers.index')->with(['error' =>' File is a '.$extension.' file.!! Please upload a valid xls/csv file..!!']);
                }
            }
        }
    }


}


