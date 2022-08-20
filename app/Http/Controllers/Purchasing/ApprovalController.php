<?php

namespace App\Http\Controllers\Purchasing;

use App\Models\Company;
use App\Models\ApprovalPurchasing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Auth;

class ApprovalController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:purchase_setting');
    }

    /**
     * Display a listing of Items.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      
        return view('purchase.master.approval.index');
    }

    public function datatables()
    {
        $result = DB::table('companies');

       return  DataTables::of($result)
        ->addColumn('action', function ($result) {
            $url_edit = "<a href='".route('purchasing.approval.config', ['id' => $result->id])."' title='".trans('app.edit_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-settings icon-lg'></span> </a>";  
            return
                '<div class="btn-group">'
                 .$url_edit.
                '</div>';
        }) 
        ->editColumn('updated_at', function ($result) {
            return $result->updated_at ? with(new Carbon($result->updated_at))->format('m/d/Y') : '';
        })
        ->rawColumns(['action', 'status'])
        ->make(true);

    }


    public function config($id)
    {
        $company  = Company::findOrFail($id);
        $approval = ApprovalPurchasing::select('approval_purchasings.*','users.name as name')
        ->leftJoin('users', 'users.id', '=', 'approval_purchasings.user_id')
        ->where('approval_purchasings.company_id', $id)
        ->orderBy('approval_purchasings.step','ASC')
        ->get();
        return view('purchase.master.approval.config', compact('company','approval'));
    }

    public function store(Request $request)
    {
        $delete = ApprovalPurchasing::where('company_id', $request->company_id)->delete();
        $dataApproval = [];
        $user = $request->get('user_id');
        for($i=0;$i < count($user);$i++) {
            $dataApproval[] = [
                'user_id'       => $request->get('user_id')[$i],
                'step'          => $request->get('step')[$i],
                'company_id'   => $request->company_id,
            ];
        }
        ApprovalPurchasing::insert($dataApproval);
        return redirect()->route('purchasing.approval')->with(['success' => 'Config was successful!']);
    }


}
