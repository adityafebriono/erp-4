<?php

namespace App\Http\Controllers\Logistic;

use App\Models\Inventory;
use App\Models\MasterItem;
use App\Models\Workarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Box\Spout\Writer\Style\StyleBuilder;
use App\Traits\UploadTrait;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Storage;
use PDF;
use Auth;

class StockOpnameController extends Controller
{
    
    
    /**
     * Display a listing of Items.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function index(Request $request)
    {
        if (! Gate::allows('stock_opname')) {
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

        $master_item       = MasterItem::selectRaw("CONCAT (name,'  (', code,')') as level2,id")
        ->orderBy('level2','ASC')->get()->pluck('level2', 'id')->prepend('Choose something…', '');

        return view('logistic.stock_opname.index',compact('location','master_item'));
    }

    public function datatables(Request $request)
    {
        if (! Gate::allows('stock_opname')) {
            return abort(401);
        }

        $result  = DB::table('inventory_stock_opname')
        ->select('inventory_stock_opname.*',
        'inventories.code_rack',
        'master_item_products.name AS productName', 
        'master_item_products.code AS productCode', 
        'master_item_products.part_number AS productPartNumber',
        'locations.name AS location','measures.name AS unit',
        'users.name AS created')
        ->leftJoin('inventories', 'inventories.id', '=', 'inventory_stock_opname.inventory_id')
        ->leftJoin('locations', 'locations.id', '=', 'inventories.location_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'inventories.product_id')
        ->leftJoin('measures', 'measures.id', '=', 'master_item_products.measure_id')
        ->leftJoin('users', 'users.id', '=', 'inventory_stock_opname.created_by')
        ->where('inventory_stock_opname.created_at', '>', (new \Carbon\Carbon)->submonths(3) );

        if (isAdministratorCompany()) {
            $location = 0;
            $result->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
            ->where('locations.company_id', Auth::user()->company_id);
        }elseif(isAdministratorLocation()){
            $location = Auth::user()->location_id;
            $result->where('inventories.location_id',$location );
        }elseif(isEmployee()){
            $location = Auth::user()->location_id;
            $result->where('inventories.location_id',$location );
        } else{
            $location = 0;
            $result->where('inventories.location_id', '!=', 0);
        }

       return  DataTables::of($result)
        ->editColumn('productname', function ($result) {
            return $result->productName."<br><small>". $result->productPartNumber."</small>";
        })
        ->rawColumns(['productname'])
        ->make(true);

    }


    public function export(Request $request)
    { 

        if($request->get('item_id')){
            $item_id= $request->get('item_id');
            $item_name = MasterItem::findOrFail($item_id)->name;
        }else{
            $item_id = null;
            $item_name = 'ALL';
        }

        $loc        = $request->get('location_id');
        $loc_name   = Workarea::findOrFail($loc)->name;
        $start_date = $request->get('start_date');
        $end_date   = $request->get('end_date');
    
        $query = Inventory::getStokOpname($start_date,$end_date,$loc,$item_id);

        $styleArrayTabel = array(
        'alignment' => array(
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

        $styleArrayBorder = [
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => array('rgb' => '000000')
                ],
            ],
        ];
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
        $sheet->getPageSetup()->setScale(80);
        
        $sheet->getPageMargins()->setTop(0.24);
        $sheet->getPageMargins()->setRight(0.2);
        $sheet->getPageMargins()->setLeft(0.2);
        $sheet->getPageMargins()->setBottom(0.24);

        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(11);
        $sheet->getColumnDimension('D')->setWidth(40);
        $sheet->getColumnDimension('E')->setWidth(13);
        $sheet->getColumnDimension('F')->setWidth(13);
        $sheet->getColumnDimension('G')->setWidth(13);
        $sheet->getColumnDimension('H')->setWidth(13);
        $sheet->getColumnDimension('I')->setWidth(13);
        $sheet->getColumnDimension('J')->setAutoSize(true);
        $sheet->getColumnDimension('K')->setAutoSize(true);

        $sheet->mergeCells('A2:M2');
        $sheet->setCellValue('A2', 'STOCK OPNAME');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setUnderline(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->mergeCells('A3:M3');
        $sheet->setCellValue('A3', 'Dari Tanggal: '.date('d M Y', strtotime($start_date)).' s/d '.date('d M Y', strtotime($end_date)));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->mergeCells('A4:M4');
        $sheet->setCellValue('A4', 'Lokasi: '. $loc_name.' Kategori: '.  $item_name );
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A6:N6')->getFont()->setBold(true);

        $sheet->setCellValue('A6', 'TANGGAL');
        $sheet->setCellValue('B6', 'LOKASI RAK');
        $sheet->setCellValue('C6', 'KODE');
        $sheet->setCellValue('D6', 'NAMA BARANG / DESKRIPSI');
        $sheet->setCellValue('E6', 'MERK');
        $sheet->setCellValue('F6', 'STN');
        $sheet->setCellValue('G6', 'ACTUAL STOCK');
        $sheet->setCellValue('H6', 'GOOD STOCK');
        $sheet->setCellValue('I6', 'BAD STOK');
        $sheet->setCellValue('J6', 'CATATAN');
        $sheet->setCellValue('K6', 'DIINPUT OLEH');

        $rows = 7;

        foreach ($query as $item){

            $partnumber = '';
            if($item->productpartnumber !=''){
                $partnumber =' PN: '. $item->productpartnumber;
            }
           
            $sheet->setCellValue('A' . $rows, date('d/m/Y',strtotime( $item->created_at)));
            $sheet->setCellValue('B' . $rows, $item->code_rack);
            $sheet->setCellValue('C' . $rows, $item->productcode);
            $sheet->setCellValue('D' . $rows, $item->productname.$partnumber);
            $sheet->setCellValue('E' . $rows, $item->unit);
            $sheet->setCellValue('F' . $rows, $item->productbrand);
            $sheet->setCellValue('G' . $rows, $item->actual_stock);
            $sheet->setCellValue('H' . $rows, $item->good_stock);
            $sheet->setCellValue('I' . $rows, $item->bad_stock);
            $sheet->setCellValue('J' . $rows, $item->notes);
            $sheet->setCellValue('K' . $rows, $item->creator);
            $rows_item = $rows + 1;
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Stock Opname -'.date('d M Y', strtotime($start_date)).' s/d '.date('d M Y', strtotime($end_date)).'.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save("php://output");
        die();
    }

    
}
