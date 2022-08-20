<?php

namespace App\Http\Controllers\Logistic;

use App\Models\Inventory;
use App\Models\InventoryWriteOff;
use App\Models\MasterItemProduct;
use App\Models\MasterItemCategory;
use App\Models\MasterItem;
use App\Models\Workarea;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Box\Spout\Writer\Style\StyleBuilder;
use Auth;

class WriteOffController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:writeoff');
    }

    /**
     * Display a listing of Items.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       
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
         
        return view('logistic.write_off.index',compact('location'));
    }

    public function datatables()
    {
       
        
        if(isAdministratorLocation()){
            $location = Auth::user()->location_id;
        }elseif(isEmployee()){
            $location = Auth::user()->location_id;
        } else{
            $location = 0;
        }

        $result  = DB::table('inventory_writeoffs')
        ->select('inventory_writeoffs.*', 'users.name AS created','inventories.code_rack','master_item_products.name AS productName', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber')
        ->leftJoin('inventories', 'inventories.id', '=', 'inventory_writeoffs.inventory_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'inventories.product_id')
        ->leftJoin('users', 'users.id', '=', 'inventory_writeoffs.created_by');

       return  DataTables::of($result)
        ->editColumn('created_at', function ($result) {
            return $result->created_at ? with(new Carbon($result->created_at))->format('d/m/Y') : '';
        })
        ->editColumn('productName', function ($result) {
            return $result->productName."<br> <small>Kode: ".$result->productCode."</small>";
        })
        ->rawColumns(['productName'])
        ->make(true);

    }


    public function search(Request $request)
    { 
       
        $data = $request->all();
        $search = "Cari Berdasarkan: ";
        
        if($request->input('doc_no')){
            $search .= "<strong> No. Adjusment: </strong> ".$request->input('doc_no');
            $doc_no = $request->input('doc_no');
        }else{
            $doc_no = "";
        }
        if($request->input('product_code')){
            $search .= "<strong> Kode Produk: </strong> ".$request->input('product_code');
            $product_code = $request->input('product_code');
        }else{
            $product_code = "";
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
        

        $query = DB::table('inventory_writeoffs')
        ->select('inventory_writeoffs.*','users.name AS created','inventories.code_rack','locations.name AS warehouse','master_item_products.name AS productName', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber')
        ->leftJoin('inventories', 'inventories.id', '=', 'inventory_writeoffs.inventory_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'inventories.product_id')
        ->leftJoin('locations', 'locations.id', '=', 'inventories.location_id')
        ->leftJoin('users', 'users.id', '=', 'inventory_writeoffs.created_by')
        ->when(!empty($data['doc_no']), function ($query) use ($data) {
            return $query->where('inventory_writeoffs.doc_no',$data['doc_no']);
        })->when(!empty($data['product_code']), function ($query) use ($data) {
            return $query->where('master_item_products.code','like', "%{$data['product_code']}%");
        })->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('inventories.location_id',$data['location_id']);
        })->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('inventory_writeoffs.created_at', [$start , $end]);
            }else{
                return $query->where('inventory_writeoffs.created_at', $data['start_date']);
            }
        })
        ->orderBy('inventory_writeoffs.created_at','DESC')
        ->paginate(25);

        $data = $query->appends(array(
            'doc_no'        => $doc_no,
            'product_code'  => $product_code,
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

        return view('logistic.write_off.search', compact('data','location', 'search'));
    }


    public function export(Request $request)
    {
        
        $data = $request->all();

        $query = DB::table('inventory_writeoffs')
        ->select('inventory_writeoffs.*','users.name AS created','inventories.code_rack','locations.name AS warehouse','master_item_products.name AS productName', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber',
        DB::raw('ROW_NUMBER () OVER (ORDER BY inventory_ttbs.id) as number'))
        ->leftJoin('inventories', 'inventories.id', '=', 'inventory_writeoffs.inventory_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'inventories.product_id')
        ->leftJoin('locations', 'locations.id', '=', 'inventories.location_id')
        ->leftJoin('users', 'users.id', '=', 'inventory_writeoffs.created_by')
        ->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('inventories.location_id',$data['location_id']);
        })
        ->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('inventory_writeoffs.created_at', [$start , $end]);
            }else{
                return $query->where('inventory_writeoffs.created_at', $data['start_date']);
            }

        })
        ->get();
        if( $query->isEmpty() ){
            return redirect()->route('logistic.writeoff.index')->with(['error' => 'Tidak terdapat data untuk di Export']);
        }else{

            $style = (new StyleBuilder())
            ->setFontBold()
            ->build();
            
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="your_name.xls"');
            header('Cache-Control: max-age=0');
            return (new FastExcel($query))->headerStyle($style)->download('inventory-writeoff-'.date('d-m-Y').'.xlsx', function ($inv) {
                return [
                    'No'            => $inv->number,
                    'Nomor Dokumen' => $inv->doc_no,
                    'Kode Produk'   => $inv->productCode,
                    'Nama Produk'   => $inv->productCode.'-'.$inv->productName,
                    'Part Number'   => $inv->productPartNumber,
                    'No.Rak'        => $inv->code_rack,
                    'Warehouse'     => $inv->warehouse,
                    'Alasan'        => $inv->reason,
                    'Input Oleh'    => $inv->created,
                ];
            });
        }
      

    }



}
