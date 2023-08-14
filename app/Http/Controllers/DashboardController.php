<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Dashboard;
use App\Models\Announcement;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequisition;

use Auth;

class DashboardController extends Controller
{
    public function index($param =  null)
    {
        $announcement = DB::table('announcements')->latest()->first();

        if(isAdministrator()){
            $count      = Dashboard::getCount(date('Y'));
            $statistics = Dashboard::getStatistic(date('Y'));
            return view('admin.dashboard.index',compact('announcement','count','statistics'));
        }elseif(isPurchasing()){

            $countSupplier = DB::table('suppliers')->count();
            $countApproval = DB::table('po')->where('status',1)->where('po.position', Auth::user()->id)->count();

            $location      = Dashboard::getCountPOByLocation();

            $loc = [];

            foreach ($location as $key => $item) {
                $loc[$item->company][] = $item;
            }

            if(Auth::user()->data_access==1){
                $countPR  = DB::table('purchase_requisitions')->count();
                $countPO  = DB::table('po')->whereIn('status',[1,2,3,4,5])->count();
                $query = DB::table('po')
                ->select('po.*','users.name AS created','suppliers.name AS supplier')
                ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
                ->leftJoin('users', 'users.id', '=', 'po.created_by')
                ->where('po.status', 1)
                ->where('position', Auth::user()->id)
                ->orderBy('po.created_at', 'DESC');
                $po = $query->paginate(10);
                return view('admin.dashboard.purchasing_approval',compact('loc','countPR','countPO','countSupplier','countApproval','po'));

            }else{
                $countPR  = PurchaseRequisition::whereHas('PurchaseRequestItem', function($q){
                    $q->where('assigned_id', Auth::user()->id);
                })->count();

                $countPO  = DB::table('po')->where('created_by', Auth::user()->id)->whereIn('status',[1,2,3,4,5])->count();
                $pr = PurchaseRequisition::
                selectRaw('purchase_requisitions.*, 
                departments.name AS department, 
                purchases.type,
                projects.name AS project'
                )
                ->leftJoin('purchases', 'purchases.id', '=', 'purchase_requisitions.purchase_id')
                ->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
                ->leftJoin('projects', 'projects.id', '=', 'purchase_requisitions.project_id')
                ->whereHas('PurchaseRequestItem', function($q){
                    $q->where('pr_status', 1)
                    ->where('status', 4)
                    ->where('assigned_id', Auth::user()->id)
                    ->whereIn('po_status', [0,2]);
                })
                ->distinct('purchase_requisitions.id')
                ->orderBy('purchase_requisitions.id','DESC')
                ->paginate(10);

                return view('admin.dashboard.purchasing',compact('loc','countPR','countPO','countSupplier','countApproval','pr'));
            }
        }else{
            $dpm = PurchaseRequest::
            selectRaw('purchases.*,departments.name AS department,users.name AS created')
            ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
            ->leftJoin('users', 'users.id', '=', 'purchases.created_by')
            ->where('purchases.status', 1)
            ->whereHas('PurchaseRequestItem', function($q){
                $q->where('position', Auth::user()->id)
                ->where('pr_status', 0)
                ->where('status', 1);
            })
            ->orderBy('updated_at','DESC')
            ->get();
            return view('admin.dashboard.user',compact('announcement','dpm'));
        }
    }
}
