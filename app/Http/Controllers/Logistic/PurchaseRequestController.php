<?php

namespace App\Http\Controllers\Logistic;

use App\Exports\ApprovalHistoricalExport;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\PurchaseRequestNotes;
use App\Models\PurchaseRequestHistory;
use App\Models\MasterItem;
use App\Models\Workarea;
use App\Models\Company;
use App\Models\Project;
use App\Models\Department;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Traits\UploadTrait;
use Vinkla\Hashids\Facades\Hashids;
use App\Mail\SendMailable;
use App\Exports\DpmExport;
use App\Exports\DpmExportNew;
use OpenSpout\Common\Entity\Style\Style;
use PhpOffice\PhpSpreadsheet\Worksheet\ColumnDimension;
use Illuminate\Support\Facades\Redirect;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use Auth;
use Storage;
use PDF;

class PurchaseRequestController extends Controller
{
    use UploadTrait;

    /**
     * Display a listing of User.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }

        if(isAdministrator() || isAdmin() ){
            $company  = DB::table('companies')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $location = '';
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            if(isAdministratorCompany()){
                $location = DB::table('locations')->where('isDPM', true)->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            }else{
                $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            }
            $company  = DB::table('companies')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }
        $project = Project::whereNull('deleted_at')->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        return view('logistic.dpm.index',compact('location','department','company','project'));
    }

    public function datatables(Request $request)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }

        $data = $request->all();

        if(isAdministrator() || isAdmin() ) $result  = PurchaseRequest::getData($data);
        else $result = PurchaseRequest::getData($data, Auth::user()->id);

        return  DataTables::of($result)
        ->addColumn('action', function ($result) {

            $url_revision = "<a href='".route('purchase_request.edit', Hashids::encode($result->id))."' title='".trans('Edit')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil-alt icon-lg'> </a>";
            $url_edit = "<a href='".route('purchase_request.edit', Hashids::encode($result->id))."' title='".trans('Edit')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";
            $url_view = "<a href='".route('purchase_request.show', Hashids::encode($result->id))."' title='".trans('app.show_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-eye icon-lg'></span> </a>";
            $url_delete = "<form class='delete' action='".route('purchase_request.delete', ['id' => $result->id])."' method='POST'>
                                ".csrf_field()."
                                <button class='btn btn-outline text-danger' title='".trans('app.delete_title')."' data-toggle='tooltip'><i class='ti-trash icon-lg'></i></button>
                            </form>";
            $url_publish_approval = "<form class='publish_approval' action='".route('purchase_request.publish_approval', ['id' => Hashids::encode($result->id)])."' method='POST'>
                                ".csrf_field()."
                                <button class='btn btn-outline text-primary' title='Publish DPM' data-toggle='tooltip'><i class='ti-new-window icon-lg'></i></button>
                            </form>";
            $url_reject = '<button title="Reject DPM" class="btn btn-sm btn-reject-dpm text-danger" style="background-color: transparent;" data-toggle="modal" data-target="#modalAlasanReject" data-id="' .  Hashids::encode($result->id) . '"><i class="ti-power-off icon-lg"></i></button>';
                        
            if($result->status==0){
                return '<div class="btn-group">'.$url_edit .$url_view .$url_delete.'</div>';
            }elseif($result->status==11){
                return '<div class="btn-group">'.$url_edit.$url_view.$url_publish_approval.$url_reject.'</div>';
            }elseif($result->status==3){
                return '<div class="btn-group">'.$url_revision.$url_view.$url_reject.'</div>';
            }else{
                return '<div class="btn-group">'.$url_view.'</div>';
            }
        })
        ->editColumn('doc_no', function ($result) {
            if($result->status == 11) return '<span style="font-weight:bold;">'.$result->doc_no.'</span>';
            else return $result->doc_no;
        })
        ->editColumn('updated_at', function ($result) {
            return $result->updated_at ? with(new Carbon($result->updated_at))->format('d/m/Y H:i:s' ) : '';
        })
        ->editColumn('status', function ($result) {
            return getStatusDpm($result->status);
        })
        ->rawColumns(['action', 'status', 'doc_no'])
        ->make(true);

    }

    /**
     * Show the form for creating new User.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }

        if(isAdministrator() || isAdmin() ){
            $location    = DB::table('locations')
                ->selectRaw("CONCAT (locations.name,' - ', companies.alias) as name, locations.id")
                ->leftjoin('companies','companies.id','=','locations.company_id')
                ->where('isDPM', true)
                ->get()
                ->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $department  = DB::table('departments')
                ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                ->leftjoin('companies','companies.id','=','departments.company_id')
                ->where('status',1)
                ->get()
                ->pluck('name', 'id')->prepend('Silahkan pilih...', '');


        }else{
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            if(isAdministratorCompany()) $location   = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            else $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }

        $project  = DB::table('projects')->whereNull('deleted_at')->where('status',1)->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');

        return view('logistic.dpm.create', compact('department','location','project'));
    }

    public function create_item(Request $request)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }
        $flag = array(
            'normal' => 'Normal',
            'urgent'  => 'Urgent'
        );
        $location_id    = $request->get('location_id');
        $department_id  = $request->get('department_id');
        $project_id     = $request->get('project_id');
        $type    = $request->get('type');

        $location = Workarea::findOrFail($location_id);
        $department = Department::findOrFail($department_id);
        $project   = Project::findOrFail($project_id);

        if( $project->category == NULL) return redirect()->back()->withInput()->withErrors(['error' => 'Project belum disetting Kategori Produk']);
        $arr = array($location->company_id, $department->company_id);

        if (count(array_unique($arr)) === 1) {
            $category = implode(',',$project->category);
            $item = MasterItem::whereIn('id',$project->category)->get();
            $category_name = [];

            foreach ($item as $val){
                $category_name []= $val->name;
            }
            return view('logistic.dpm.item', compact('flag','location_id','department_id','project_id','type','category','category_name'));
        }else{
            return redirect()->back()->withInput()->withErrors(['error' => 'Perusahaan yang dipilih tidak sama']);
        }

    }


    /**
     * Store a newly created User in storage.
     *
     * @param  \App\Http\Requests\StoreUsersRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }

        $location  = Workarea::where("id", $request->get('location_id'))->first();

        if(isAdministrator() || isAdmin() ){
            $company   = Company::where('id', $location->company_id)->first()->alias;
        }else{
            $company   = Company::where('id', Auth::user()->company_id)->first()->alias;
        }
        $approval = getApprovalLogistic($location->id, 1);

        if($approval){
            if ($request->get('status')==1) {

                $increment = DB::table('purchases')
                ->whereYear("created_at", date('Y'))
                ->where('location_id',$request->get('location_id'))
                ->where('status','!=', 0)
                ->count();

                $num = sprintf("%'.05d", $increment + 1) ;
                $no_dpm = "DPM-".$company."-".$location->alias."-".date('my')."-".$num;

                // $data['status']    = 1;
                // $data['publish']   = date('Y-m-d H:i:s');
                $data['status']    = 11;
                $dataHistory['jenis']   = 'insert';

            }else{
                $no_dpm = "DPM-".$company."-".$location->alias."-".date('my')."-DRAFT";
                $data['status']    = 0;
                $dataHistory['jenis']  = 'DRAFT';
            }

            if ($request->hasFile('mr_file')) {
                $file = $request->file('mr_file');
                $name = 'DPM-'.time();
                $folder = '/uploads/dpm/'.date('Y').'/'.date('M').'/';
                $filePath = $folder . $name. '.' . $file->getClientOriginalExtension();
                $this->uploadOne($file, $folder, 'public', $name);
                $data['mr_file'] = $filePath;
            }

            $data['location_id'] = $request->get('location_id');
            $data['department_id'] = $request->get('department_id');
            $data['project_id'] = $request->get('project_id');
            $data['description'] = $request->get('description');
            $data['uuid']  = Str::uuid();
            $data['doc_no'] = $no_dpm;
            $data['created_by'] = Auth::user()->id;
            $data['type'] = $request->get('type');

            DB::beginTransaction();

            try {

                $purchase = PurchaseRequest::create($data);

                $dataPR = [];
                $itemList = $request->get('product_id');
                for($i=0;$i < count($itemList);$i++) {
                    $dataPR[] = [
                        'purchase_id'   => $purchase->id,
                        'product_id'    => $request->get('product_id')[$i],
                        'flag'          => $request->get('flag'),
                        'needed_on_date'=> $request->get('needed_on_date'),
                        'notes'         => $request->get('notes')[$i],
                        'qty'           => $request->get('qty')[$i],
                        'measure'       => $request->get('measure')[$i],
                        'position'      => $approval->user_id,
                        'status'        => $request->get('status'),
                        'step'          => 1
                    ];
                }

                $purchase_items = PurchaseRequestItem::insert($dataPR);


                $dataHistory['purchase_id'] = $purchase->id;
                $dataHistory['user_id']     =  Auth::user()->id;
                PurchaseRequestHistory::create($dataHistory);

                if ($request->get('status')==1) {

                    $content = "Terdapat pengajuan DPM dengan Nomor: ". $no_dpm. " yang menunggu approval anda. Mohon segara untuk melakukan approval dengan login kedalam aplikasi ERP Shipping.";
                    $msgData = array(
                        'title'         => 'Konfirmasi Approval DPM',
                        'content'       => $content,
                        'name'          => $approval->name,
                        'email'         => $approval->email,
                        'no_dpm'        => $no_dpm
                    );
                    // if(config('app.mail_status')=='on' && $approval->notification_email){
                    //     Mail::send('emails.notification', $msgData, function ($message) use($msgData) {
                    //         $message->to($msgData['email'], $msgData['name'])->subject('Pengajuan DPM dengan no: '.  $msgData['no_dpm']);
                    //     });
                    // }

                    $dataNotification['title']      = "Approval DPM";
                    $dataNotification['link']       = "/approval/purchase_set/".Hashids::encode($purchase->id);
                    $dataNotification['data_id']    = $purchase->id;
                    $dataNotification['content']    = "Terdapat pengajuan DPM dengan nomor: ". $no_dpm;
                    $dataNotification['user_id']    = $approval->user_id;
                    $notifications = Notification::create($dataNotification);
                }

                DB::commit();
                return redirect()->route('purchase_request.show',Hashids::encode($purchase->id))->with(['success' => 'Input Data Berhasil!']);

            } catch (\Exception $e) {

                DB::rollback();
                return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
            }

        }else{
            return redirect()->back()
            ->withInput($request->input())
            ->withErrors(['Approval Rule tidak ditemukan']);
        }

    }


    public function show($id)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }
        $id = Hashids::decode($id);
        $pr         = PurchaseRequest::getByID($id['0']);
        $pr_history = PurchaseRequestHistory::where('purchase_id',$pr->id)->where('jenis','hold')->latest()->first();
        $pr_items   = PurchaseRequest::getProductItem($id['0']);
        return view('logistic.dpm.show', compact('pr', 'pr_items','pr_history'));
    }

    /**
     * Show the form for editing User.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }

        $id = Hashids::decode($id);

        $type = array(
            "im" => "IM",
            "petty_cash" => "Petty Cash",
            "po" => "PO",
        );


        $flag = array(
            "normal" => "Normal",
            "urgent" => "Urgent",
        );

        if(isAdministrator() || isAdmin() ){
            $department  = DB::table('departments')
                        ->selectRaw("CONCAT (departments.name,' - ', companies.alias) as name, departments.id")
                        ->leftjoin('companies','companies.id','=','departments.company_id')
                        ->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->where('status',1)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }

        $pr = PurchaseRequest::getByID($id['0']);
        $project   = Project::findOrFail($pr->project_id);
        $category = implode(',',$project->category);

        $pr_items   = PurchaseRequest::getProductItem($id['0']);
        $pr_history = PurchaseRequestHistory::where('purchase_id',$pr->id)->where('jenis','hold')->latest()->first();
        if($pr->status == 11){
            return view('logistic.dpm.editnewdraft', compact('pr','pr_items','department','category','flag','project','pr_history','type'));
        }else{
            return view('logistic.dpm.edit', compact('pr','pr_items','department','category','flag','project','pr_history','type'));
        }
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
        if (! Gate::allows('dpm')) {
            return abort(401);
        }

        $pr = PurchaseRequest::findOrFail($id);
        $approval = getApprovalLogistic($request->get('location_id'), 1);

        if($approval){
            if ($request->get('status')==1 && $request->get('revision')== 0) {
                $increment = DB::table('purchases')
                ->whereYear("created_at", date('Y'))
                ->where('location_id',$request->get('location_id'))
                ->where('status','!=', 0)
                ->count();

                $location   = $request->get('location_alias');
                $company    = $request->get('company_alias');

                $num    = sprintf("%'.05d", $increment + 1) ;
                $doc_no = "DPM-".$company."-".$location."-".date('my')."-".$num;

                // $data['publish']   = date('Y-m-d H:i:s');
                $data['status']    = 11;
                $data['doc_no']    = $doc_no;
            }

            if ($request->hasFile('mr_file')) {
                $file = $request->file('mr_file');
                $name = 'DPM_'.time();
                $folder = '/uploads/dpm/'.date('Y').'/'.date('M').'/';
                $filePath = $folder . $name. '.' . $file->getClientOriginalExtension();
                $this->uploadOne($file, $folder, 'public', $name);
                $data['mr_file'] = $filePath;
            }

            $data['updated_by'] = Auth::user()->id;
            $data['type'] = $request->get('type');
            $data['department_id'] = $request->get('department_id');
            $data['description'] = $request->get('description');
            $data['status'] = $request->get('status');

            $pr->update($data);

            if($request->get('product_id_new')){
                $dataPR = [];
                $itemList = $request->get('product_id_new');

                for($i=0;$i < count($itemList);$i++) {
                    $dataPR[] = [
                        'purchase_id'   => $pr->id,
                        'product_id'    => $request->get('product_id_new')[$i],
                        'flag'          => $request->get('flag_new')[$i],
                        'needed_on_date'=> $request->get('needed_on_date_new')[$i],
                        'notes'         => $request->get('notes_new')[$i],
                        'qty'           => $request->get('qty_new')[$i],
                        'measure'       => $request->get('measure_new')[$i],
                        'position'      => $approval->user_id,
                        'status'        => $request->get('status'),
                        'step'          => 1
                    ];
                }

                $purchase_items = PurchaseRequestItem::insert($dataPR);
            }

            $dpm_ids = $product_id = $flag = $needed_on_date = $notes  = $measure  = $qty  = $position = $status = $step = [];

            $itemListOld = $request->get('product_id');

            for($i=0;$i < count($itemListOld);$i++) {
                $dpm_ids[]    = $request->get('dpm_item_id')[$i];
                $product_id[] = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN ". $request->get('product_id')[$i];
                $flag[]       = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN '". $request->get('flag')[$i]."'";
                $needed_on_date[] = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN DATE('". $request->get('needed_on_date')[$i]."')";
                $notes[]    = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN '".$request->get('notes')[$i]."'";
                $qty[]      = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN ". $request->get('qty')[$i];
                $measure[]  = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN '". $request->get('measure')[$i]."'";
                $position[] = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN ". $approval->user_id;
                $status[]   = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN ". $request->get('status');
                $step[]     = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN 1";

            }

            $dpm_ids        = implode(',', $dpm_ids);
            $product_id     = implode(' ', $product_id);
            $flag           = implode(' ', $flag);
            $needed_on_date = implode(' ', $needed_on_date);
            $notes    = implode(' ', $notes);
            $measure  = implode(' ', $measure);
            $qty      = implode(' ', $qty);
            $position = implode(' ', $position);
            $status   = implode(' ', $status);
            $step     = implode(' ', $step);

            \DB::update("UPDATE purchase_items SET
                product_id  = CASE {$product_id} END,
                flag  = CASE {$flag} END,
                needed_on_date = CASE {$needed_on_date} END,
                measure  = CASE {$measure} END,
                qty  = CASE {$qty} END,
                notes = CASE {$notes} END,
                position = CASE {$position} END,
                status = CASE {$status} END,
                step = CASE {$step} END
            WHERE id in ({$dpm_ids})");


            $dataHistory['purchase_id'] = $id;
            $dataHistory['user_id'] = Auth::user()->id;
            $dataHistory['jenis'] = 'update';

            $purchase = PurchaseRequestHistory::create($dataHistory);

            if ($request->get('status')==1 || $request->get('revision')==1 ) {
                $content = "Terdapat pengajuan DPM dengan Nomor: ". $pr->doc_no. " yang menunggu approval anda. Mohon segara untuk melakukan approval dengan login kedalam aplikasi ERP Shipping.";
                $msgData = array(
                    'title'         => 'Konfirmasi Approval DPM',
                    'content'       => $content,
                    'name'          => $approval->name,
                    'email'         => $approval->email,
                    'no_dpm'        => $pr->doc_no
                );
                // if (config('app.mail_status')=='on' && $approval->notification_email) {
                //     Mail::send('emails.notification', $msgData, function ($message) use ($msgData) {
                //         $message->to($msgData['email'], $msgData['name'])->subject('Pengajuan DPM dengan no: '.  $msgData['no_dpm']);
                //     });
                // }

                $dataNotification['title']      = "Approval DPM";
                $dataNotification['link']       = "/approval/purchase_set/".Hashids::encode($pr->id);
                $dataNotification['data_id']    = $pr->id;
                $dataNotification['content']    =  "Terdapat pengajuan DPM dengan nomor: ". $pr->doc_no;
                $dataNotification['user_id']    = $approval->user_id;
                Notification::create($dataNotification);
            }

            if ($request->get('revision')==1) {
                $notification = Notification::where(['user_id' => Auth::user()->id, 'data_id' => $pr->id, 'status' => 0])->first();
                if($notification){
                    $data['status'] = 1;
                    $notification->update($data);
                }
                return redirect()->route('purchase_revision.index', Hashids::encode($pr->id))->with(['success' => 'Revisi DPM Berhasil!']);
            }
            else  return redirect()->route('purchase_request.show', Hashids::encode($pr->id))->with(['success' => 'Edit Data Berhasil!']);

        }else{
            return redirect()->back()
            ->withInput($request->input())
            ->withErrors(['Approval Rule tidak ditemukan']);
        }


    }

    /**
     * Remove User from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function delete(Request $request)
    {

        if (! Gate::allows('dpm')) {
            return abort(401);
        }
        $pr  = PurchaseRequest::findOrFail($request->id);
        $pr->delete();

        return redirect()->route('purchase_request.index')->with(['success' => 'Delete Data Berhasil!']);

    }

    public function getPR($pid)
    {
        return DB::table('purchases')
        ->where('location_id', $pid)
        ->where('status', 4)
        ->pluck('pr_no', 'id');
    }

    public function getPrItemNotes($pid)
    {
        $notes = DB::table('purchase_notes')
        ->select('purchase_notes.*','users.name AS user')
        ->leftJoin('users', 'users.id', '=', 'purchase_notes.user_id')
        ->where('purchase_notes.pr_item_id', $pid)
        ->orderBy('purchase_notes.created_at','DESC')
        ->get();
        return view('logistic.dpm.notes',compact('notes'))->renderSections()['content'];
    }


    public function getPRItem($pid)
    {
        return DB::table('purchases')
        ->where('location_id', $pid)
        ->where('status', 4)
        ->pluck('pr_no', 'id');
    }

    public function search(Request $request)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }
        $data = $request->all();
        $query = "company_id=".$request->get('company_id')."&location_id=".$request->get('location_id')."&department_id=".$request->get('department_id')."&project_id=". $request->get('project_id')."&start_date=".$request->get('start_date')."&end_date=". $request->get('end_date');

        $search = "Cari Berdasarkan: ";
        if($request->input('company_id')) $search .= "<strong> Company: </strong>".getDataByID('companies',$request->input('company_id'))->name;
        if($request->input('location_id')) $search .= "<strong> Lokasi: </strong>".getDataByID('locations',$request->input('location_id'))->name;
        if($request->input('project_id'))  $search .= "<strong> Project: </strong>".getDataByID('projects',$request->input('project_id'))->name;
        if($request->input('department_id')) $search .= "<strong> Departemen/Kapal: </strong>".getDataByID('departments',$request->input('department_id'))->name;
        $search .= "<strong> Periode: </strong>".$request->input('start_date'). " - ". $request->input('end_date');

        if(isAdministrator()){
            $company  = DB::table('companies')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            $location = '';
            $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }else{
            if(isAdministratorCompany()){
                $location = DB::table('locations')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            }elseif(isAdministratorLocation()){
                $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            }else{
                $location = DB::table('locations')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                $department = DB::table('departments')->where('company_id', Auth::user()->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
            }
            $company  = DB::table('companies')->where('id', Auth::user()->location_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        }
        $project = Project::whereNull('deleted_at')->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
        return view('logistic.dpm.search', compact('data', 'search','department','company','project','query'));
    }

    public function print($id, $type)
    {

        $id = Hashids::decode($id);

        $pr         = PurchaseRequest::getByID($id['0']);
        $pr_items   = PurchaseRequest::getProductItem($id['0']);
        return view('logistic.dpm.print', compact('pr', 'pr_items'));
    }

    public function export(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new DpmExport($request->get('company_id'), $request->get('location_id'), $request->get('department_id'), $request->get('project_id'), $request->get('start_date'), $request->get('end_date')), 'Report-DPM-'.$date.'.xlsx');
    }

    public function export_new(Request $request){
        $data = $request->all();
        $query = DB::table('purchase_items')
            ->distinct('purchase_items.id')
            ->select('purchase_items.*', 
                'purchases.doc_no AS no_dpm',
                'purchases.created_at AS tgl_dpm',
                'purchases.publish AS tgl_publish_dpm',
                'purchase_requisitions.doc_no AS no_pr',
                'purchase_requisitions.created_at AS tgl_pr',
                'purchaser.name AS purchaser',
                'master_item_products.code AS product_code',
                'master_item_products.name AS product_name',
                'master_item_products.part_number AS product_part_number',
                'master_item_brands.name AS product_brand',
                'purchase_items.qty AS dpm_qty',
                'purchase_items.measure AS dpm_satuan',
                'purchase_items.notes AS dpm_notes',
                'purchase_items.flag AS dpm_flag',
                'po.price_term AS po_price_term',
                'po.price_term_location AS po_price_term_location',
                'purchase_items.needed_on_date AS dpm_needed',
                'purchase_items.last_approved_at AS last_approval',
                'departments.name AS department',
                'projects.name AS project',
                'purchase_items.reason AS alasan_reject_dpm',
                'rejected.name AS close_pr_by',
                'purchase_requisitions.notes AS alasan_close_pr',
                'users.name AS created_by',
                'locations.name AS location',
                'po.doc_no AS no_po',
                'po.type AS type_po',
                'po.created_at AS tgl_po',
                'po.approved AS last_approved_po',
                'po_items.qty AS qty_po',
                'suppliers.name AS supplier',
                'lpb.doc_no AS no_lpb',
                'lpb.publish AS publish_lpb',
                'lpb.created_at AS tgl_lpb',
                'lpb_items.qty AS qty_lpb',
                'spb.doc_no AS no_spb',
                'spb.publish AS publish_spb',
                'spb.created_at AS tgl_spb',
                'spb.type AS type_spb',
                'spb.is_pickup AS is_pickup_spb',
                'spb.jalur_pengiriman AS jalur_pengiriman_spb',
                'spb_kolis.qty AS qty_spb',
                'bpb.doc_no AS no_bpb',
                'bpb.publish AS publish_bpb',
                'bpb.created_at AS tgl_bpb',
                'bpb_items.qty AS qty_bpb',
                'bpb.received_by AS received_bpb',
                'purchase_items.status AS status',
                'purchase_items.pr_status AS pr_status',
                'purchase_items.po_status AS po_status',
                'purchase_items.qty_parsial AS qty_parsial',
                'po_items.lpb_status AS po_lpb_status',
                'po_items.qty_parsial AS po_qty_parsial',
                'po_items.price AS price_item_po',
                'lpb.spb_status AS spb_status',
                'spb.status AS bpb_status',
                'purchases.type AS typeDpm',
                'purchases.status AS statusDpm',
                'purchase_requisitions.status AS statusPr',
                'companies.name AS companyName',
                'areas.name AS areaName'           
            )
            ->leftJoin('po_items', 'po_items.pr_item_id', '=', 'purchase_items.id')
            ->leftJoin('po', 'po_items.po_id', '=', 'po.id')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('purchase_requisitions','purchase_requisitions.id', '=' ,'purchase_items.pr_id')
            ->leftJoin('users as purchaser', 'purchaser.id', '=', 'purchase_items.assigned_id')
            ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
            ->leftJoin('companies','companies.id','=','locations.company_id')
            ->leftJoin('areas','areas.id','=','locations.area_id')
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
            ->leftJoin('users', 'users.id', '=', 'purchases.created_by')
            ->leftJoin('users as approved', 'users.id', '=', 'purchase_items.last_approved')
            ->leftJoin('users as rejected', 'users.id', '=', 'purchase_requisitions.rejected_by')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->leftJoin('projects', 'projects.id', '=', 'purchases.project_id')
            ->leftJoin('lpb_items', 'lpb_items.pr_item_id', '=', 'purchase_items.id')
            ->leftJoin('lpb', 'lpb_items.lpb_id', '=', 'lpb.id')
            ->leftJoin('spb_kolis', 'spb_kolis.pr_item_id', '=', 'purchase_items.id')
            ->leftJoin('spb', 'spb_kolis.spb_id', '=', 'spb.id')
            ->leftJoin('bpb_items', 'bpb_items.pr_item_id', '=', 'purchase_items.id')
            ->leftJoin('bpb', 'bpb_items.bpb_id', '=', 'bpb.id')
            ->when(!empty($data['company_id']), function ($query) use ($data){
                return $query->where('locations.company_id', $data['company_id']);
            })
            ->when(!empty($data['location_id']), function ($query) use ($data) {
                return $query->where('purchases.location_id', $data['location_id']);
            })
            ->when(!empty($data['department_id']), function ($query) use ($data){
                return $query->where('purchases.department_id', $data['department_id']);
            })
            ->when(!empty($data['project_id']), function ($query) use ($data){
                return $query->where('purchases.project_id', $data['project_id']);
            })
            ->when(!empty($data['start_date']), function ($query) use ($data){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('purchases.created_at', [$start , $end]);
            })
            ->orderby('purchase_items.id', 'DESC')
            ->get();

        if ($query->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak terdapat data untuk di Export');
        }else{
            $header_style = (new Style())->setFontBold()->setBackgroundColor("F2F2F2");
            $rows_style = (new Style())
            ->setFontSize(10)
            ->setShouldWrapText(false);
            return (new FastExcel($query))->headerStyle($header_style)
            ->rowsStyle($rows_style)
            ->sheet('NOMOR DPM', function ($sheet) {
                $sheet->getDelegate()->getColumnDimension('A')->setWidth(500);
            })
            ->download('Report-DPM-'.date('d-m-Y').'.xlsx', function ($data) {
                return [
                    'AREA'              => $data->areaName,
                    'NOMOR DPM'         => $data->no_dpm,
                    'TGL PEMBUATAN DPM' => $data->tgl_dpm == NULL ? " " : "'".date('Y/m/d',strtotime($data->tgl_dpm)),
                    'TGL PUBLISH DPM'   => $data->tgl_publish_dpm == NULL ? " " : "'".date('Y/m/d',strtotime($data->tgl_publish_dpm)),
                    'NO PR'             => $data->no_pr,
                    'TGL TERBIT PR'     => $data->tgl_pr == NULL ? " " : "'".date('Y/m/d',strtotime($data->tgl_pr)),
                    'PURCHASER'         => $data->purchaser,
                    'KODE BARANG'       => $data->product_code,
                    'NAMA BARANG'       => $data->product_name,
                    'PN/SPEC'           => $data->product_part_number,
                    'MERK'              => $data->product_brand,
                    'DPM QTY'           => $data->dpm_qty ? (int) $data->dpm_qty : '',
                    'SATUAN'            => $data->dpm_satuan,
                    'CATATAN'           => strip_tags($data->dpm_notes),
                    'FLAG'              => $data->dpm_flag == 0 ? "Normal" : "Urgent",
                    'FRANCO'            => $data->po_price_term.' '.$data->po_price_term_location,
                    'TGL DIBUTUHKAN'    => $data->dpm_needed == NULL ? " " : "'".date('Y/m/d',strtotime($data->dpm_needed)),
                    'DEPARTMENT'        => $data->department,
                    'PROJECT'           => $data->project,
                    'STATUS'            => getStatusItemByQty($data->typeDpm, $data->status, $data->statusDpm, $data->pr_status, $data->po_status, $data->statusPr, getTypePoByPurchaseItem($data->id)->type ?? null, getQtyAllPoItemByPurchaseItem($data->id), getQtyAllLpbItemByPurchaseItem($data->id), getQtyAllSpbItemByPurchaseItem($data->id), getQtyAllBpbItemByPurchaseItem($data->id), $data->qty, (($data->qty - getQtyItemPoByPrItemId($data->id)) == $data->qty ? 0 : $data->qty - getQtyItemPoByPrItemId($data->id)) ?? 0,'raw'),
                    'CREATED BY'        => $data->created_by,
                    'LOKASI'            => $data->location,
                    'PO'                => $data->no_po,
                    'TANGGAL PUBLISH PO'=> $data->last_approved_po == NULL ? " " : "'".date('Y/m/d',strtotime($data->last_approved_po)),
                    'QTY PO'            => $data->qty_po ? (int) $data->qty_po : '',
                    'HARGA SATUAN'      => $data->price_item_po ? (float)$data->price_item_po : '',
                    'TOTAL HARGA ITEM'  => (float) ($data->price_item_po * $data->qty_po),
                    'SUPPLIER PO'       => $data->supplier,
                    'LPB'               => $data->no_lpb,
                    'TGL PUBLISH LPB'   => $data->publish_lpb == NULL ? " " : "'".date('Y/m/d',strtotime($data->publish_lpb)),
                    'QTY LPB'           => $data->qty_lpb ? (int) $data->qty_lpb : '',
                    'SPB'               => $data->no_spb,
                    'TGL PUBLISH SPB'   => $data->publish_spb == NULL ? " " : "'".date('Y/m/d',strtotime($data->publish_spb)),
                    'QTY SPB'           => $data->qty_spb ? (int) $data->qty_spb : '',
                    'BPB'               => $data->no_bpb,
                    'TGL PUBLISH BPB'   => $data->publish_bpb == NULL ? " " : "'".date('Y/m/d',strtotime($data->publish_bpb)),
                    'QTY BPB'           => $data->qty_bpb ? (int) $data->qty_bpb : '',
                    'END USER'          => $data->received_bpb,
                    'DURASI DPM-PR'     => $data->tgl_dpm && $data->tgl_pr
                        ? formatDurasiLengkap($data->tgl_dpm, $data->tgl_pr)
                        : ' -',
                    'DURASI PR-PO'      => $data->tgl_pr && $data->tgl_po
                        ? formatDurasiLengkap($data->tgl_pr, $data->tgl_po)
                        : ' -',
                    // 'DURASI PO-LPB'     => $data->type_po == 'lpb' ? ($data->tgl_po && $data->tgl_lpb
                    //     ? \Carbon\Carbon::parse($data->tgl_po)->diff($data->tgl_lpb)->format('%d Hari %H Jam %I Menit')
                    //     : ' -' ) : ($data->tgl_po && $data->tgl_lpb ? 'PO Lokal tidak ada penerimaan LPB' : ' -'),
                ];

                // return [
                //     'PR ITEM ID'            => $data->id,
                //     'COMPANY'               => $data->companyName,
                //     'AREA'                  => $data->areaName,
                //     'PIC'                   => $data->created_by,
                //     'NOMOR DPM'             => $data->no_dpm,
                //     'KODE BARANG'           => $data->product_code,
                //     'NAMA BARANG'           => $data->product_name,
                //     'PN/SPEC'               => $data->product_part_number,
                //     'MERK'                  => $data->product_brand,
                //     'PROJECT'               => $data->project,
                //     'DEPARTMENT/KAPAL'      => $data->department,
                //     'TGL PEMBUATAN DPM'     => $data->tgl_dpm == NULL ? " " : date('d/m/Y',strtotime($data->tgl_dpm)),
                //     'TGL TERBIT PR'         => $data->tgl_pr == NULL ? " " : date('d/m/Y',strtotime($data->tgl_pr)),
                //     'TANNGAL PEMBUATAN PO'  => $data->tgl_po == NULL ? " " : date('d/m/Y',strtotime($data->tgl_po)),
                //     'TGL PUBLISH LPB'       => $data->tgl_lpb == NULL ? " " : date('d/m/Y',strtotime($data->tgl_lpb)),
                //     'TGL PUBLISH SPB'       => $data->tgl_spb == NULL ? " " : date('d/m/Y',strtotime($data->tgl_spb)),
                //     'TGL PUBLISH BPB'       => $data->tgl_bpb == NULL ? " " : date('d/m/Y',strtotime($data->tgl_bpb)),
                //     'STATUS'                => getStatusItemByQty($data->typeDpm, $data->status, $data->statusDpm, $data->pr_status, $data->po_status, $data->statusPr, getTypePoByPurchaseItem($data->id)->type ?? null, getQtyAllPoItemByPurchaseItem($data->id), getQtyAllLpbItemByPurchaseItem($data->id), getQtyAllSpbItemByPurchaseItem($data->id), getQtyAllBpbItemByPurchaseItem($data->id), $data->qty, (($data->qty - getQtyItemPoByPrItemId($data->id)) == $data->qty ? 0 : $data->qty - getQtyItemPoByPrItemId($data->id)) ?? 0,'raw'),
                //     'TYPE SPB'              => $data->type_spb,
                //     'IS PICKUP'             => $data->jalur_pengiriman_spb
                // ];
            });
        }
    }

    // public function export_sla(Request $request){
    //     $data = $request->all();
    //     $query = DB::table('purchase_items')
    //         ->distinct('purchase_items.id')
    //         ->select('purchase_items.*',
    //             'purchases.doc_no AS no_dpm',
    //             'purchases.created_at AS tgl_dpm',
    //             'purchases.publish AS tgl_publish_dpm',
    //             'purchase_requisitions.doc_no AS no_pr',
    //             'purchase_requisitions.created_at AS tgl_pr',
    //             'master_item_products.code AS product_code',
    //             'master_item_products.name AS product_name',
    //             'master_item_products.part_number AS product_part_number',
    //             'master_item_brands.name AS product_brand',
    //             'purchase_items.qty AS dpm_qty',
    //             'purchase_items.measure AS dpm_satuan',
    //             'purchase_items.notes AS dpm_notes',
    //             'purchase_items.flag AS dpm_flag',
    //             'purchaser.name AS purchaser',
    //             'po.price_term AS po_price_term',
    //             'po.price_term_location AS po_price_term_location',
    //             'purchase_items.needed_on_date AS dpm_needed',
    //             'purchase_items.last_approved_at AS last_approval',
    //             'departments.name AS department',
    //             'projects.name AS project',
    //             'purchase_items.reason AS alasan_reject_dpm',
    //             'purchase_requisitions.notes AS alasan_close_pr',
    //             'po.doc_no AS no_po',
    //             'po.type AS type_po',
    //             'po.created_at AS tgl_po',
    //             'po.approved AS last_approved_po',
    //             'po_items.qty AS qty_po',
    //             'lpb.doc_no AS no_lpb',
    //             'lpb.publish AS publish_lpb',
    //             'lpb.created_at AS tgl_lpb',
    //             'lpb_items.qty AS qty_lpb',
    //             'spb.doc_no AS no_spb',
    //             'spb.publish AS publish_spb',
    //             'spb.created_at AS tgl_spb',
    //             'spb_kolis.qty AS qty_spb',
    //             'bpb.doc_no AS no_bpb',
    //             'bpb.publish AS publish_bpb',
    //             'bpb.created_at AS tgl_bpb',
    //             'bpb_items.qty AS qty_bpb',
    //             'bpb.received_by AS received_bpb',
    //             'purchase_items.status AS status',
    //             'purchase_items.pr_status AS pr_status',
    //             'purchase_items.po_status AS po_status',
    //             'purchase_items.qty_parsial AS qty_parsial',
    //             'po_items.lpb_status AS po_lpb_status',
    //             'po_items.qty_parsial AS po_qty_parsial',
    //             'po_items.price AS price_item_po',
    //             'lpb.spb_status AS spb_status',
    //             'spb.status AS bpb_status',
    //             'purchases.type AS typeDpm',
    //             'purchases.status AS statusDpm',
    //             'purchase_requisitions.status AS statusPr',
    //             'piclog.name AS pic_logistic',
    //             'areas.name AS areaaa',
    //             'locations.name AS locationnn',
    //             'companies.name AS companyyy'

    //         )
    //         ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
    //         ->leftJoin('users as purchaser', 'purchaser.id', '=', 'purchase_items.assigned_id')
    //         ->leftJoin('users as piclog', 'piclog.id', '=', 'purchases.created_by')
    //         ->leftJoin('projects', 'projects.id', '=', 'purchases.project_id')
    //         ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
    //         ->leftJoin('purchase_requisitions','purchase_requisitions.id', '=' ,'purchase_items.pr_id')
    //         ->leftJoin('po_items', 'po_items.pr_item_id', '=', 'purchase_items.id')
    //         ->leftJoin('po', 'po_items.po_id', '=', 'po.id')
    //         ->leftJoin('lpb_items', 'lpb_items.pr_item_id', '=', 'purchase_items.id')
    //         ->leftJoin('lpb', 'lpb_items.lpb_id', '=', 'lpb.id')
    //         ->leftJoin('spb_kolis', 'spb_kolis.pr_item_id', '=', 'purchase_items.id')
    //         ->leftJoin('spb', 'spb_kolis.spb_id', '=', 'spb.id')
    //         ->leftJoin('bpb_items', 'bpb_items.pr_item_id', '=', 'purchase_items.id')
    //         ->leftJoin('bpb', 'bpb_items.bpb_id', '=', 'bpb.id')
    //         ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
    //         ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
    //         ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
    //         ->leftJoin('areas', 'areas.id', '=', 'locations.area_id')
    //         ->leftJoin('companies','companies.id','=','locations.company_id')
    //         ->when(!empty($data['company_id']), function ($query) use ($data){
    //             return $query->where('locations.company_id', $data['company_id']);
    //         })
    //         ->when(!empty($data['location_id']), function ($query) use ($data) {
    //             return $query->where('purchases.location_id', $data['location_id']);
    //         })
    //         ->when(!empty($data['department_id']), function ($query) use ($data){
    //             return $query->where('purchases.department_id', $data['department_id']);
    //         })
    //         ->when(!empty($data['project_id']), function ($query) use ($data){
    //             return $query->where('purchases.project_id', $data['project_id']);
    //         })
    //         ->when(!empty($data['start_date']), function ($query) use ($data){
    //             $start = date("Y-m-d",strtotime($data['start_date']));
    //             $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
    //             return $query->whereBetween('purchases.created_at', [$start , $end]);
    //         })
    //         ->orderby('purchase_items.id', 'DESC')
    //         ->get();

    //     if ($query->isEmpty()) {
    //         return redirect()->back()->with('error', 'Tidak terdapat data untuk di Export');
    //     }else{
    //         return (new FastExcel($query))
    //         ->download('Report-SLA-'.date('d-m-Y').'.xlsx', function ($data) {
    //             return [
    //                 'COMPANY'           => $data->companyyy,
    //                 'PROJECT'           => $data->project,
    //                 'DEPARTMENT'        => $data->department,
    //                 'AREA'              => $data->areaaa,
    //                 'LOKASI'            => $data->locationnn,
    //                 'KODE BARANG'       => $data->product_code,
    //                 'NAMA BARANG'       => $data->product_name,
    //                 'PN/SPEC'           => $data->product_part_number,
    //                 'MERK'              => $data->product_brand,
    //                 'QTY PERMINTAAN'    => $data->dpm_qty ? (int) $data->dpm_qty : '',
    //                 'SATUAN'            => $data->dpm_satuan,
    //                 'STATUS'            => getStatusItemByQty($data->typeDpm, $data->status, $data->statusDpm, $data->pr_status, $data->po_status, $data->statusPr, getTypePoByPurchaseItem($data->id)->type ?? null, getQtyAllPoItemByPurchaseItem($data->id), getQtyAllLpbItemByPurchaseItem($data->id), getQtyAllSpbItemByPurchaseItem($data->id), getQtyAllBpbItemByPurchaseItem($data->id), $data->qty, (($data->qty - getQtyItemPoByPrItemId($data->id)) == $data->qty ? 0 : $data->qty - getQtyItemPoByPrItemId($data->id)) ?? 0,'raw'),
    //                 'NOMOR DPM'         => $data->no_dpm,
    //                 'TGL DPM'           => $data->tgl_dpm == NULL ? " " : date('Y/m/d',strtotime($data->tgl_dpm)),
    //                 'PIC LOGISTIC'      => $data->pic_logistic,
    //                 'NOMOR PR'          => $data->no_pr,
    //                 'TGL PR'            => $data->tgl_pr == NULL ? " " : date('Y/m/d',strtotime($data->tgl_pr)),
    //                 'PO'                => $data->no_po,
    //                 'TGL PO'            => $data->tgl_po == NULL ? " " : date('Y/m/d',strtotime($data->tgl_po)),
    //                 'TGL ISSUED'        => $data->last_approved_po == NULL ? " " : date('Y/m/d',strtotime($data->last_approved_po)),
    //                 'PURCHASER'         => $data->purchaser,
    //                 'LPB'               => $data->no_lpb,
    //                 'TGL LPB'           => $data->tgl_lpb == NULL ? " " : date('Y/m/d',strtotime($data->tgl_lpb)),
    //                 'SPB'               => $data->no_spb,
    //                 'TGL SPB'           => $data->tgl_spb == NULL ? " " : date('Y/m/d',strtotime($data->tgl_spb)),
    //                 'BPB'               => $data->no_bpb,
    //                 'TGL BPB'           => $data->tgl_bpb == NULL ? " " : date('Y/m/d',strtotime($data->tgl_bpb)),
    //                 'DURASI DPM-PR [HARI]' => $data->tgl_dpm && $data->tgl_pr
    //                     ? \Carbon\Carbon::parse($data->tgl_dpm)->diffInDays($data->tgl_pr)
    //                     : '',

    //                 'DURASI PR-ISSUED PO [HARI]' => $data->tgl_pr && $data->last_approved_po
    //                     ? \Carbon\Carbon::parse($data->tgl_pr)->diffInDays($data->last_approved_po)
    //                     : '',

    //                 'DURASI ISSUED PO-BPB [HARI]' => $data->last_approved_po && $data->tgl_bpb
    //                     ? \Carbon\Carbon::parse($data->last_approved_po)->diffInDays($data->tgl_bpb)
    //                     : '',

    //                 'DURASI DPM-BPB [HARI]' => $data->tgl_dpm && $data->tgl_bpb
    //                     ? \Carbon\Carbon::parse($data->tgl_dpm)->diffInDays($data->tgl_bpb)
    //                     : '',
    //             ];
    //         });
    //     }
    // }


    public function export_sla(Request $request){
        $data = $request->all();
        $query = DB::table('purchase_items')
            ->distinct('purchase_items.id')
            ->select('purchase_items.*',
                'purchase_requisitions.doc_no AS no_pr',
                'purchase_requisitions.created_at AS tgl_pr',
                'purchase_requisitions.type AS type_pr',
                'master_item_products.code AS product_code',
                'master_item_products.name AS product_name',
                'master_item_products.part_number AS product_part_number',
                'master_item_brands.name AS product_brand',
                'purchase_items.qty AS dpm_qty',
                'purchase_items.measure AS dpm_satuan',
                'purchaser.name AS purchaser',
                'departments.name AS department',
                'projects.name AS project',
                'po.doc_no AS no_po',
                'po.status AS statusPo',
                'po.created_at AS tgl_po',
                'po_items.qty AS qty_po',
                'purchase_items.status AS status',
                'purchase_items.pr_status AS pr_status',
                'purchase_items.po_status AS po_status',
                'purchase_items.qty_parsial AS qty_parsial',
                'purchases.type AS typeDpm',
                'purchase_requisitions.status AS statusPr',
                'locations.name AS locationnn',
                'companies.name AS companyyy',
                'po.approved AS last_approved_po'

            )
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->leftJoin('users as purchaser', 'purchaser.id', '=', 'purchase_items.assigned_id')
            ->leftJoin('projects', 'projects.id', '=', 'purchases.project_id')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->leftJoin('purchase_requisitions','purchase_requisitions.id', '=' ,'purchase_items.pr_id')
            ->leftJoin('po_items', 'po_items.pr_item_id', '=', 'purchase_items.id')
            ->leftJoin('po', 'po_items.po_id', '=', 'po.id')
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
            ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
            ->leftJoin('companies','companies.id','=','locations.company_id')
            ->when(!empty($data['company_id']), function ($query) use ($data){
                return $query->where('locations.company_id', $data['company_id']);
            })
            ->when(!empty($data['location_id']), function ($query) use ($data) {
                return $query->where('purchases.location_id', $data['location_id']);
            })
            ->when(!empty($data['department_id']), function ($query) use ($data){
                return $query->where('purchases.department_id', $data['department_id']);
            })
            ->when(!empty($data['project_id']), function ($query) use ($data){
                return $query->where('purchases.project_id', $data['project_id']);
            })
            ->when(!empty($data['start_date']), function ($query) use ($data){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('purchase_requisitions.created_at', [$start , $end]);
            })
            ->where('purchase_requisitions.type','=','po')
            ->orderby('purchase_items.id', 'DESC')
            ->get();

        if ($query->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak terdapat data untuk di Export');
        }else{
            return (new FastExcel($query))
            ->download('Report-SLA-'.date('d-m-Y').'.xlsx', function ($data) {
                return [
                    'IDMASTERITEMPR'    => $data->id,
                    'COMPANY'           => $data->companyyy,
                    'PROJECT'           => $data->project,
                    'DEPARTMENT'        => $data->department,
                    'KODE BARANG'       => $data->product_code,
                    'NAMA BARANG'       => $data->product_name,
                    'PN/SPEC'           => $data->product_part_number,
                    'MERK'              => $data->product_brand,
                    'QTY PR'            => $data->dpm_qty ? (int) $data->dpm_qty : '',
                    'QTY PO'            => $data->qty_po ? (int) $data->qty_po : '',
                    'SATUAN'            => $data->dpm_satuan,
                    'PURCHASER'         => $data->purchaser,
                    'NOMOR PR'          => $data->no_pr,
                    'NOMOR PO'          => $data->no_po,
                    'TGL PR'            => $data->tgl_pr == NULL ? " " : date('Y/m/d',strtotime($data->tgl_pr)),
                    'TGL PO'            => $data->tgl_po == NULL ? " " : date('Y/m/d',strtotime($data->tgl_po)),
                    'STATUS PR'         => getStatusPR($data->statusPr,'raw'),
                    'STATUS PO'         => $data->statusPo ? getStatusPO($data->statusPo,'raw') : "'-",
                    'STATUS ITEM PR'    => getStatusItemPR($data->pr_status, $data->po_status, $data->qty_parsial,$data->type_pr,'raw'),
                    'DURASI PR-PO CREATED [HARI]' => $data->tgl_pr && $data->tgl_po
                        ? \Carbon\Carbon::parse($data->tgl_pr)->diffInDays($data->tgl_po)
                        : '',
                    'DURASI PR-PO ISSUED [HARI]' => $data->tgl_pr && $data->last_approved_po
                        ? \Carbon\Carbon::parse($data->tgl_pr)->diffInDays($data->last_approved_po)
                        : '',
                    'DURASI PR-PO CREATED [Lengkap]' => $data->tgl_pr && $data->tgl_po
                            ? formatDurasiLengkap($data->tgl_pr,$data->tgl_po)
                            : '',
                    'DURASI PR-PO ISSUED [Lengkap]' => $data->tgl_pr && $data->last_approved_po
                            ? formatDurasiLengkap($data->tgl_pr,$data->last_approved_po)
                            : '',
                    'DURASI PENDING PR-SEKARANG [17 Juli 2025]' => $data->tgl_pr &&  !$data->tgl_po
                            ? formatDurasiLengkap($data->tgl_pr, now())
                            : ''
                ];
            });
        }
    }

    public function export_historical(Request $request)
    {
        $date = date('Y-m-d');
        return Excel::download(new ApprovalHistoricalExport($request->get('company_id'), $request->get('location_id'), $request->get('department_id'), $request->get('project_id'), $request->get('start_date'), $request->get('end_date')), 'Report-Historical-Approval-DPM-'.$date.'.xlsx');
    }

    public function getJs($id)
    {
        $id = $id;
        return view('logistic.dpm.js', compact('id'));
    }



    public function exportItem(Request $request)
    {

        $data = $request->all();

        $query = DB::table('purchases')
        ->select('purchases.*','users.name AS created','departments.name AS department')
        ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
        ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
        ->leftJoin('users', 'users.id', '=', 'purchases.created_by')
        ->when(!empty($data['doc_no']), function ($query) use ($data) {
            return $query->where('purchases.doc_no',$data['doc_no']);
        })->when(!empty($data['location_id']), function ($query) use ($data) {
            return $query->where('purchases.location_id',$data['location_id']);
        })->when(!empty($data['department_id']), function ($query) use ($data) {
            return $query->where('purchases.department_id',$data['department_id']);
        })->when(!empty($data['start_date']), function ($query) use ($data) {
            if($data['end_date']){
                $start = date("Y-m-d",strtotime($data['start_date']));
                $end   = date("Y-m-d",strtotime($data['end_date']."+1 day"));
                return $query->whereBetween('purchases.created_at', [$start , $end]);
            }else{
                return $query->where('purchases.created_at', $data['start_date']);
            }
        })

        ->get();
        if( $query->isEmpty() ){
            return redirect()->route('purchase_request.index')->with(['error' => 'Tidak terdapat data untuk di Export']);
        }else{
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="your_name.xls"');
            header('Cache-Control: max-age=0');
            return (new FastExcel($query))->download('REPORT-DPM-'.date('d-m-Y').'.xlsx', function ($data) {
                return [
                    'Nomor DPM'         => $data->doc_no,
                    'Department'        => $data->department,
                    'Dibuat'            => $data->created,
                    'Tanggal Input'     => dateTextMySQL2ID($data->created_at),
                    'Status'            => $data->location_id,
                ];
            });
        }


    }


    public function form(Request $request)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }

        if($request->get('inv_id')){

            $invID = explode(',',$request->get('inv_id'));

            $inventory = DB::table('inventories')
            ->select('inventories.*','locations.name AS locationName',
            'master_item_products.id AS productID','master_item_products.item_id AS itemID', 'master_items.name AS itemName',
            'master_item_products.name AS productName', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber', 'master_item_brands.name AS productBrand',
            'measures.name AS unit')
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'inventories.product_id')
            ->leftJoin('master_items', 'master_items.id', '=', 'master_item_products.item_id')
            ->leftJoin('locations', 'locations.id', '=', 'inventories.location_id')
            ->leftJoin('measures', 'measures.id', '=', 'master_item_products.measure_id')
            ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
            ->whereIn('inventories.id',$invID)
            ->get();



            $location = [];
            $items = [];
            foreach($inventory as $item){
               $status[]    = $item->status;
               $location[]  = $item->location_id;
               $items[]     = $item->itemID;
               $itemID     = $item->itemID;
               $itemName   = $item->itemName;
               $locationID  = $item->location_id;
               $locationName= $item->locationName;
            }

            if(count(array_unique($location)) === 1 ){
                if(count(array_unique($items)) === 1 ){
                    if (in_array(3, $status)){
                        return redirect()->back()
                        ->withErrors(['Terdapat Item yang sudah dilakukan Write Off (WO)']);
                    }else{

                        $flag = array(
                            "normal" => "Normal",
                            "urgent" => "Urgent",
                        );

                        $locationID = $locationID;
                        $locationName = $locationName;

                        $workarea = Workarea::findOrFail($locationID );

                        $project   = DB::table('projects')->where('company_id', $workarea->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                        $department = DB::table('departments')->where('company_id', $workarea->company_id)->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');
                        $item   = DB::table('master_items')->orderBy('name','ASC')->get()->pluck('name', 'id')->prepend('Silahkan pilih...', '');

                        return view('logistic.dpm.form', compact('department','item','flag','locationID','locationName', 'inventory','project','itemID','itemName'));

                    }

                }else{
                    return redirect()->back()
                    ->withErrors(['Terdapat Item Kategori yang berbeda pada Produk yang dipilih. DPM hanya bisa diajukan per Kategori']);
                }
            }else{
                return redirect()->back()
                ->withErrors(['Lokasi Stock Gudang berbeda pada Item yang dipilih']);
            }


        }else{
                return redirect()->back()
                ->withErrors(['Belum melakukan Checklist Item Inventory']);
        }
    }


    public function detail($id)
    {

        $pr = DB::table('purchases')
        ->select('purchases.*','users.name AS created','departments.name AS department','locations.name AS location',
            'companies.name AS company','companies.address AS companyAddress','companies.telp AS companyTelp','companies.fax AS companyFax'
        )
        ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
        ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->leftJoin('users', 'users.id', '=', 'purchases.created_by')
        ->where('purchases.uuid', $id)
        ->first();

        $pr_items   = PurchaseRequest::getProductItem($pr->id);

        return view('logistic.dpm.print', compact('pr', 'pr_items'));


    }


    public function remove_item(Request $request)
    {
        $pr = PurchaseRequestItem::findOrFail($request->get('dpm_id'));
        $pr->delete();
        return redirect()->back()->with(['success' => 'Delete Data Berhasil!']);
    }

    public function publish_approval($idr, Request $request)
    {
        $id = Hashids::decode($idr);
        if (! Gate::allows('dpm')) {
            return abort(401);
        }
        $pr  = PurchaseRequest::findOrFail($id['0']);

        $approval_ = getApprovalLogistic($pr->location_id, 1);

        // API WA APPROVAL
        $user_db_ = DB::table('users')->where('id',$approval_->user_id)->first();
        $pr_items_ = DB::table('purchase_items')
        ->select('purchase_items.*',
                'master_item_brands.name AS productBrand',
                'master_items.name AS item',
                'master_item_products.name as product',
                'master_item_products.name AS product',
                'master_item_products.code AS productCode',
                'master_item_products.part_number AS productPartNumber',
                'measures.name AS measure'
            )
            ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
            ->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
            ->leftJoin('master_items', 'master_items.id', '=', 'master_item_products.item_id')
            ->leftJoin('measures', 'master_item_products.measure_id', '=', 'measures.id')
            ->where('purchase_items.purchase_id','=',$pr->id)
            ->get();

            $body = "```Dear Pak ".getUserByID($user_db_->id).",```\n\n```Mohon Lakukan Approval DPM Berikut:```\n";
            $body .= "```".$pr->doc_no."```\n";
            $body .= "```Tipe : ".strtoupper($pr->type)."```\n\n";
            $body .= "```Daftar Item :```\n";

            foreach($pr_items_ as $a){
                $body .= "- ```".$a->product;
                $body .= " [".$a->qty;
                $body .= " ".$a->measure."]```\n";
            }
            $body .= "\n> ```Link Approval Via Web:``` _https://erp.haritashipping.com/approval/purchase_";
            $bodyS = $body;
            if($user_db_->is_whatsapp === true && $user_db_->telp != null && $pr->type != 'petty_cash'){
                sendWhatsapp($user_db_->telp, $bodyS);
            }

        $data['status']     = 1;
        $data['publish']    = date('Y-m-d H:i:s');
        $pr->update($data);

        return redirect()->route('purchase_request.index')->with(
            'success',
            'Publish Data <a href="' . route('logistic.monitoring.dpm.detail', ['id' => Hashids::encode($pr->id)]) . '" target="_blank" title="Show DPM">' . $pr->doc_no . '</a> Berhasil!'
        );
    }

    public function updatenewdraft(Request $request, $id)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }
        $pr = PurchaseRequest::findOrFail($id);
        $approval = getApprovalLogistic($request->get('location_id'), 1);

        if($approval){

            if ($request->hasFile('mr_file')) {
                $file = $request->file('mr_file');
                $name = 'DPM_'.time();
                $folder = '/uploads/dpm/'.date('Y').'/'.date('M').'/';
                $filePath = $folder . $name. '.' . $file->getClientOriginalExtension();
                $this->uploadOne($file, $folder, 'public', $name);
                $data['mr_file'] = $filePath;
            }

            $data['updated_by'] = Auth::user()->id;
            $data['type'] = $request->get('type');
            $data['department_id'] = $request->get('department_id');
            $data['description'] = $request->get('description');
            $data['status'] = $request->get('status');

            $pr->update($data);

            if($request->get('product_id_new')){
                $dataPR = [];
                $itemList = $request->get('product_id_new');

                for($i=0;$i < count($itemList);$i++) {
                    $dataPR[] = [
                        'purchase_id'   => $pr->id,
                        'product_id'    => $request->get('product_id_new')[$i],
                        'flag'          => $request->get('flag_new')[$i],
                        'needed_on_date'=> $request->get('needed_on_date_new')[$i],
                        'notes'         => $request->get('notes_new')[$i],
                        'qty'           => $request->get('qty_new')[$i],
                        'measure'       => $request->get('measure_new')[$i],
                        'position'      => $approval->user_id,
                        'status'        => 1,
                        'step'          => 1
                    ];
                }
                $purchase_items = PurchaseRequestItem::insert($dataPR);
            }

            $dpm_ids = $product_id = $flag = $needed_on_date = $notes  = $measure  = $qty  = $position = $status = $step = [];

            $itemListOld = $request->get('product_id');

            for($i=0;$i < count($itemListOld);$i++) {
                $dpm_ids[]    = $request->get('dpm_item_id')[$i];
                $product_id[] = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN ". $request->get('product_id')[$i];
                $flag[]       = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN '". $request->get('flag')[$i]."'";
                $needed_on_date[] = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN DATE('". $request->get('needed_on_date')[$i]."')";
                $notes[]    = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN '".$request->get('notes')[$i]."'";
                $qty[]      = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN ". $request->get('qty')[$i];
                $measure[]  = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN '". $request->get('measure')[$i]."'";
                $position[] = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN ". $approval->user_id;
                $status[]   = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN 1";
                $step[]     = "WHEN id = {$request->get('dpm_item_id')[$i]} THEN 1";

            }

            $dpm_ids        = implode(',', $dpm_ids);
            $product_id     = implode(' ', $product_id);
            $flag           = implode(' ', $flag);
            $needed_on_date = implode(' ', $needed_on_date);
            $notes    = implode(' ', $notes);
            $measure  = implode(' ', $measure);
            $qty      = implode(' ', $qty);
            $position = implode(' ', $position);
            $status   = implode(' ', $status);
            $step     = implode(' ', $step);

            \DB::update("UPDATE purchase_items SET
                product_id  = CASE {$product_id} END,
                flag  = CASE {$flag} END,
                needed_on_date = CASE {$needed_on_date} END,
                measure  = CASE {$measure} END,
                qty  = CASE {$qty} END,
                notes = CASE {$notes} END,
                position = CASE {$position} END,
                status = CASE {$status} END,
                step = CASE {$step} END
            WHERE id in ({$dpm_ids})");

            $dataHistory['purchase_id'] = $id;
            $dataHistory['user_id'] = Auth::user()->id;
            $dataHistory['jenis'] = 'update';
            $purchase = PurchaseRequestHistory::create($dataHistory);

            return redirect()->route('purchase_request.show', Hashids::encode($pr->id))->with(['success' => 'Edit Data Berhasil!']);
        }else{
            return redirect()->back()
            ->withInput($request->input())
            ->withErrors(['Approval Rule tidak ditemukan']);
        }
    }

    public function getDpmRejectById($id){
        $id_ = Hashids::decode($id);
        $result = DB::table('purchases')
        ->select('*')
        ->where('id','=',$id_)
        ->first();
        return response()->json($result);
    }

    public function reject(Request $request)
    {
        if (! Gate::allows('dpm')) {
            return abort(401);
        }
        $id = $request->get('dpm_id');
        $pr  = PurchaseRequest::findOrFail($id);
        $data['status'] = 2;
        $pr->update($data);
        $pr->PurchaseRequestItem()->update(['status' => 2 , 'reason' => $request->get('alasan_reject')?? ' -']);

        $item = DB::table('purchase_items')->where('purchase_id','=',$pr->id)->get();
        $dataPRNotes = [];
        foreach($item as $a){
            $dataPRNotes[] = [
                    'user_id'       => Auth::user()->id,
                    'notes'         => $request->get('alasan_reject'),
                    'pr_item_id'    => $a->id,
                    'created_at'    => date('Y-m-d H:i:s')
                ];
        }
        $purchase_notes = PurchaseRequestNotes::insert($dataPRNotes);

        return redirect()->route('purchase_request.index')->with(['success' => 'Reject '.$pr->doc_no.' Berhasil!']);
    }
}
